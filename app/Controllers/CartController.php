<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Product;

class CartController extends Controller
{
    public static function resolvedCart(): array
    {
        $rawCart = Session::get('cart', []);
        if (empty($rawCart)) {
            return ['items' => [], 'subtotal' => 0.0, 'count' => 0];
        }

        $products = (new Product())->findManyByIds(array_keys($rawCart));
        $indexed = [];
        foreach ($products as $p) {
            $indexed[(int) $p['id']] = $p;
        }

        $items = [];
        $subtotal = 0.0;
        $count = 0;

        foreach ($rawCart as $pid => $qty) {
            $pid = (int) $pid;
            $qty = max(1, (int) $qty);
            if (!isset($indexed[$pid]) || !(int) $indexed[$pid]['is_active']) {
                continue;
            }
            $product = $indexed[$pid];
            if ((int) $product['stock'] <= 0) {
                continue;
            }
            $qty = min($qty, (int) $product['stock']);
            $lineTotal = (float) $product['price'] * $qty;
            $subtotal += $lineTotal;
            $count += $qty;

            $items[] = [
                'id'         => $pid,
                'name'       => $product['name'],
                'slug'       => $product['slug'],
                'brand'      => product_brand_label($product),
                'price'      => (float) $product['price'],
                'stock'      => (int) $product['stock'],
                'image_path' => $product['image_path'],
                'quantity'   => $qty,
                'line_total' => $lineTotal,
            ];
        }

        return ['items' => $items, 'subtotal' => $subtotal, 'count' => $count];
    }

    public function index(Request $request, array $params = []): void
    {
        $cartData = self::resolvedCart();
        $this->view('cart/index', [
            'pageTitle' => __('cart_title') . ' | ' . __('brand_name'),
            'cart'      => $cartData,
        ]);
    }

    public function add(Request $request, array $params = []): void
    {
        $productId = (int) $request->input('product_id', 0);
        $qty = max(1, (int) $request->input('quantity', 1));

        $product = (new Product())->find($productId);
        if (!$product || !(int) $product['is_active']) {
            if ($request->isAjax()) {
                $this->json(['ok' => false, 'message' => __('msg_product_unavailable')], 404);
                return;
            }
            Session::flash('error', __('msg_product_unavailable'));
            $this->back('/shop');
            return;
        }

        if ((int) $product['stock'] <= 0) {
            if ($request->isAjax()) {
                $this->json(['ok' => false, 'message' => __('msg_out_of_stock')], 422);
                return;
            }
            Session::flash('error', __('msg_out_of_stock'));
            $this->back('/shop');
            return;
        }

        $cart = Session::get('cart', []);
        $newQty = min((int) $product['stock'], ((int) ($cart[$productId] ?? 0)) + $qty);
        $cart[$productId] = $newQty;
        Session::set('cart', $cart);

        $resolved = self::resolvedCart();

        if ($request->isAjax()) {
            $this->json([
                'ok'        => true,
                'cartCount' => $resolved['count'],
                'message'   => __('msg_cart_added', ['name' => $product['name']]),
            ]);
            return;
        }

        Session::flash('success', __('msg_cart_added', ['name' => $product['name']]));
        $this->back('/cart');
    }

    public function update(Request $request, array $params = []): void
    {
        $productId = (int) $request->input('product_id', 0);
        $qty = (int) $request->input('quantity', 1);

        $cart = Session::get('cart', []);
        if ($qty <= 0) {
            unset($cart[$productId]);
        } else {
            $product = (new Product())->find($productId);
            if ($product) {
                $cart[$productId] = min((int) $product['stock'], $qty);
            }
        }
        Session::set('cart', $cart);

        Session::flash('success', __('msg_cart_updated'));
        $this->redirect('/cart');
    }

    public function remove(Request $request, array $params = []): void
    {
        $productId = (int) $request->input('product_id', 0);
        $cart = Session::get('cart', []);
        unset($cart[$productId]);
        Session::set('cart', $cart);

        Session::flash('success', __('msg_cart_removed'));
        $this->redirect('/cart');
    }

    public function clear(Request $request, array $params = []): void
    {
        Session::remove('cart');
        Session::flash('success', __('msg_cart_cleared'));
        $this->redirect('/cart');
    }
}
