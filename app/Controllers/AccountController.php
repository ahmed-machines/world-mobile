<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Order;
use App\Models\User;

class AccountController extends Controller
{
    public function profile(Request $request, array $params = []): void
    {
        $user = Auth::user();
        $orders = (new Order())->forUser((int) $user['id']);

        $this->view('account/profile', [
            'pageTitle' => __('nav_account') . ' | ' . __('brand_name'),
            'user'      => $user,
            'orders'    => $orders,
        ]);
    }

    public function updateProfile(Request $request, array $params = []): void
    {
        $data = $request->all();
        $validator = new Validator();
        $valid = $validator->validate($data, [
            'full_name' => 'required|min:3|max:120',
            'phone'     => 'max:30',
        ], [
            'full_name' => __('full_name'),
            'phone'     => __('phone'),
        ]);

        if (!$valid) {
            Session::flashErrors($validator->errors());
            Session::flash('error', __('msg_form_errors'));
            $this->redirect('/account');
            return;
        }

        (new User())->updateProfile((int) Auth::id(), $data);
        Session::flash('success', __('msg_profile_updated'));
        $this->redirect('/account');
    }

    public function updatePassword(Request $request, array $params = []): void
    {
        $data = $request->all();
        $validator = new Validator();
        $valid = $validator->validate($data, [
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ], [
            'current_password' => __('current_password'),
            'password'         => __('new_password'),
        ]);

        if (!$valid) {
            Session::flashErrors($validator->errors());
            Session::flash('error', __('msg_password_mismatch'));
            $this->redirect('/account');
            return;
        }

        $userModel = new User();
        $fullUser = $userModel->find((int) Auth::id());
        if (!$fullUser || !password_verify($data['current_password'], $fullUser['password_hash'])) {
            Session::flash('error', __('msg_current_password_wrong'));
            $this->redirect('/account');
            return;
        }

        $userModel->updatePassword((int) Auth::id(), $data['password']);
        Session::flash('success', __('msg_password_updated'));
        $this->redirect('/account');
    }

    public function orders(Request $request, array $params = []): void
    {
        $orders = (new Order())->forUser((int) Auth::id());
        $this->view('account/orders', [
            'pageTitle' => __('my_orders_title') . ' | ' . __('brand_name'),
            'orders'    => $orders,
        ]);
    }

    public function orderDetail(Request $request, array $params = []): void
    {
        $orderNumber = $params['orderNumber'] ?? '';
        $order = (new Order())->findByNumber($orderNumber);

        if (!$order || ((int) $order['user_id'] !== Auth::id() && !Auth::isAdmin())) {
            http_response_code(404);
            require BASE_PATH . '/app/Views/errors/404.php';
            return;
        }

        $this->view('account/order_detail', [
            'pageTitle' => __('invoice_title', ['num' => $order['order_number']]),
            'order'     => $order,
        ]);
    }
}
