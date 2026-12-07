<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $orderModel = new Order();
        $productModel = new Product();
        $userModel = new User();
        $msgModel = new ContactMessage();

        $orderStats = $orderModel->dashboardStats();

        $this->view('admin/dashboard', [
            'pageTitle'    => __('admin_title'),
            'activeMenu'   => 'dashboard',
            'stats'        => [
                'revenue'         => $orderStats['revenue'],
                'total_orders'    => $orderStats['total_orders'],
                'pending_orders'  => $orderStats['pending_orders'],
                'products_count'  => $productModel->countAll(),
                'users_count'     => $userModel->countAll(),
                'unread_messages' => $msgModel->countUnread(),
            ],
            'recentOrders' => $orderStats['recent_orders'],
            'byBrand'      => $orderStats['by_brand'],
            'lowStock'     => $productModel->lowStock(6),
        ], 'admin');
    }
}
