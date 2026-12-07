<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Review;

class ProductController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $filters = [
            'q'         => trim((string) $request->query('q', '')),
            'brand'     => trim((string) $request->query('brand', '')),
            'min_price' => trim((string) $request->query('min_price', '')),
            'max_price' => trim((string) $request->query('max_price', '')),
            'offers'    => $request->query('offers', ''),
            'in_stock'  => $request->query('in_stock', ''),
            'sort'      => (string) $request->query('sort', 'newest'),
        ];
        $page = max(1, (int) $request->query('page', 1));

        $productModel = new Product();
        $brandModel = new Brand();
        $result = $productModel->paginate($filters, $page, (int) config('app', 'per_page', 9));

        $this->view('products/index', [
            'pageTitle' => __('shop_title') . ' | ' . __('brand_name'),
            'filters'   => $filters,
            'brands'    => $brandModel->allActive(),
            'result'    => $result,
        ]);
    }

    public function show(Request $request, array $params = []): void
    {
        $slug = $params['slug'] ?? '';
        $productModel = new Product();
        $product = $productModel->findBySlug($slug);

        if (!$product || !(int) $product['is_active']) {
            http_response_code(404);
            require BASE_PATH . '/app/Views/errors/404.php';
            return;
        }

        $reviewModel = new Review();
        $reviews = $reviewModel->forProduct((int) $product['id']);
        $related = $productModel->related((int) $product['brand_id'], (int) $product['id'], 4);

        $avgRating = 0.0;
        if (!empty($reviews)) {
            $avgRating = array_sum(array_column($reviews, 'rating')) / count($reviews);
        }

        $this->view('products/show', [
            'pageTitle' => $product['name'] . ' | ' . __('brand_name'),
            'product'   => $product,
            'reviews'   => $reviews,
            'avgRating' => $avgRating,
            'related'   => $related,
        ]);
    }

    public function addReview(Request $request, array $params = []): void
    {
        $productId = (int) ($params['id'] ?? 0);
        $product = (new Product())->find($productId);
        if (!$product) {
            $this->redirect('/shop');
            return;
        }

        $data = $request->all();
        $validator = new Validator();
        $valid = $validator->validate($data, [
            'rating'  => 'required|int_min:1',
            'comment' => 'required|min:5|max:800',
        ], [
            'rating'  => __('rating_label'),
            'comment' => __('your_review'),
        ]);

        if (!$valid) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', __('msg_review_invalid'));
            $this->redirect('/product/' . $product['slug']);
            return;
        }

        (new Review())->create(
            $productId,
            (int) Auth::id(),
            (int) $data['rating'],
            $data['comment']
        );

        Session::flash('success', __('msg_review_added'));
        $this->redirect('/product/' . $product['slug']);
    }

    public function compare(Request $request, array $params = []): void
    {
        $compareIds = Session::get('compare', []);
        $products = (new Product())->findManyByIds($compareIds);

        $this->view('products/compare', [
            'pageTitle' => __('compare_title') . ' | ' . __('brand_name'),
            'products'  => $products,
        ]);
    }

    public function toggleCompare(Request $request, array $params = []): void
    {
        $productId = (int) $request->input('product_id', 0);
        $product = (new Product())->find($productId);
        if (!$product) {
            if ($request->isAjax()) {
                $this->json(['ok' => false, 'message' => __('msg_product_not_found')], 404);
                return;
            }
            $this->back('/shop');
            return;
        }

        $compare = Session::get('compare', []);
        $compare = array_values(array_map('intval', $compare));

        if (in_array($productId, $compare, true)) {
            $compare = array_values(array_filter($compare, fn($id) => $id !== $productId));
            $message = __('msg_compare_removed');
            $inCompare = false;
        } else {
            if (count($compare) >= 3) {
                if ($request->isAjax()) {
                    $this->json(['ok' => false, 'message' => __('msg_compare_max'), 'count' => count($compare)], 422);
                    return;
                }
                Session::flash('error', __('msg_compare_max'));
                $this->back('/compare');
                return;
            }
            $compare[] = $productId;
            $message = __('msg_compare_added');
            $inCompare = true;
        }

        Session::set('compare', $compare);

        if ($request->isAjax()) {
            $this->json([
                'ok'        => true,
                'inCompare' => $inCompare,
                'count'     => count($compare),
                'message'   => $message,
            ]);
            return;
        }

        Session::flash('success', $message);
        $this->back('/compare');
    }
}
