<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Order;

class CheckoutController extends Controller
{
    public function show(Request $request, array $params = []): void
    {
        $cart = CartController::resolvedCart();
        if (empty($cart['items'])) {
            Session::flash('error', __('msg_cart_empty_checkout'));
            $this->redirect('/shop');
            return;
        }

        $this->view('cart/checkout', [
            'pageTitle' => __('checkout_title') . ' | ' . __('brand_name'),
            'cart'      => $cart,
            'user'      => Auth::user(),
        ]);
    }

    public function process(Request $request, array $params = []): void
    {
        $cart = CartController::resolvedCart();
        if (empty($cart['items'])) {
            Session::flash('error', __('msg_cart_empty_checkout'));
            $this->redirect('/shop');
            return;
        }

        $data = $request->all();
        $validator = new Validator();
        $valid = $validator->validate($data, [
            'customer_name'    => 'required|min:3|max:120',
            'customer_email'   => 'required|email|max:160',
            'customer_phone'   => 'required|min:7|max:30',
            'shipping_city'    => 'required|min:2|max:80',
            'shipping_address' => 'required|min:5|max:255',
            'payment_method'   => 'required|in:cash_on_delivery,bank_transfer,card',
        ], [
            'customer_name'    => __('full_name'),
            'customer_email'   => __('email'),
            'customer_phone'   => __('phone'),
            'shipping_city'    => __('city'),
            'shipping_address' => __('address'),
            'payment_method'   => __('payment_method'),
        ]);

        if (!$valid) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', __('msg_checkout_errors'));
            $this->redirect('/checkout');
            return;
        }

        try {
            $order = (new Order())->createWithItems([
                'user_id'          => Auth::id(),
                'customer_name'    => $data['customer_name'],
                'customer_email'   => $data['customer_email'],
                'customer_phone'   => $data['customer_phone'],
                'shipping_city'    => $data['shipping_city'],
                'shipping_address' => $data['shipping_address'],
                'payment_method'   => $data['payment_method'],
                'notes'            => $data['notes'] ?? null,
            ], $cart['items']);

            Session::remove('cart');
            Session::set('last_order_number', $order['order_number']);
            Session::flash('success', __('msg_order_placed'));
            $this->redirect('/order-success/' . $order['order_number']);
        } catch (\Throwable $e) {
            Session::flashOld($data);
            Session::flash('error', $e->getMessage());
            $this->redirect('/checkout');
        }
    }

    public function success(Request $request, array $params = []): void
    {
        $orderNumber = $params['orderNumber'] ?? '';
        $order = (new Order())->findByNumber($orderNumber);

        if (!$order) {
            http_response_code(404);
            require BASE_PATH . '/app/Views/errors/404.php';
            return;
        }

        $isOwner = Auth::check() && (int) $order['user_id'] === Auth::id();
        $isSessionOrder = Session::get('last_order_number') === $orderNumber;
        if (!$isOwner && !$isSessionOrder && !Auth::isAdmin()) {
            http_response_code(403);
            require BASE_PATH . '/app/Views/errors/403.php';
            return;
        }

        $this->view('cart/success', [
            'pageTitle' => __('order_number_label') . ' #' . $order['order_number'],
            'order'     => $order,
        ]);
    }
}
