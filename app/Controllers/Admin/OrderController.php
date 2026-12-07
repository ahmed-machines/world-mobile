<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $status = trim((string) $request->query('status', ''));
        $orders = (new Order())->allForAdmin($status);

        $this->view('admin/orders/index', [
            'pageTitle'  => __('admin_menu_orders') . ' | ' . __('admin_title'),
            'activeMenu' => 'orders',
            'orders'     => $orders,
            'status'     => $status,
        ], 'admin');
    }

    public function show(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $order = (new Order())->findWithItems($id);
        if (!$order) {
            Session::flash('error', __('no_orders_yet'));
            $this->redirect('/admin/orders');
            return;
        }

        $this->view('admin/orders/show', [
            'pageTitle'  => __('order_details_title', ['num' => $order['order_number']]),
            'activeMenu' => 'orders',
            'order'      => $order,
        ], 'admin');
    }

    public function updateStatus(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $status = (string) $request->input('status', '');

        if ((new Order())->updateStatus($id, $status)) {
            Session::flash('success', __('msg_order_status_updated'));
        } else {
            Session::flash('error', __('msg_order_status_failed'));
        }
        $this->redirect('/admin/orders/' . $id);
    }
}
