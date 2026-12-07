<?php

declare(strict_types=1);

use App\Controllers\AccountController;
use App\Controllers\Admin\BrandController as AdminBrandController;
use App\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Controllers\Admin\MessageController as AdminMessageController;
use App\Controllers\Admin\OrderController as AdminOrderController;
use App\Controllers\Admin\ProductController as AdminProductController;
use App\Controllers\Admin\UserController as AdminUserController;
use App\Controllers\AuthController;
use App\Controllers\CartController;
use App\Controllers\CheckoutController;
use App\Controllers\HomeController;
use App\Controllers\LangController;
use App\Controllers\PageController;
use App\Controllers\ProductController;
use App\Core\Router;

return static function (Router $router): void {
    // Language Switcher
    $router->get('/lang/{code}', [LangController::class, 'switch']);

    // Storefront
    $router->get('/', [HomeController::class, 'index']);
    $router->get('/shop', [ProductController::class, 'index']);
    $router->get('/product/{slug}', [ProductController::class, 'show']);
    $router->post('/product/{id}/review', [ProductController::class, 'addReview'], ['auth']);
    $router->get('/compare', [ProductController::class, 'compare']);
    $router->post('/compare/toggle', [ProductController::class, 'toggleCompare']);

    // Cart & Checkout
    $router->get('/cart', [CartController::class, 'index']);
    $router->post('/cart/add', [CartController::class, 'add']);
    $router->post('/cart/update', [CartController::class, 'update']);
    $router->post('/cart/remove', [CartController::class, 'remove']);
    $router->post('/cart/clear', [CartController::class, 'clear']);

    $router->get('/checkout', [CheckoutController::class, 'show']);
    $router->post('/checkout', [CheckoutController::class, 'process']);
    $router->get('/order-success/{orderNumber}', [CheckoutController::class, 'success']);

    // Auth
    $router->get('/login', [AuthController::class, 'showLogin'], ['guest']);
    $router->post('/login', [AuthController::class, 'login'], ['guest']);
    $router->get('/register', [AuthController::class, 'showRegister'], ['guest']);
    $router->post('/register', [AuthController::class, 'register'], ['guest']);
    $router->post('/logout', [AuthController::class, 'logout'], ['auth']);

    // Customer Account
    $router->get('/account', [AccountController::class, 'profile'], ['auth']);
    $router->post('/account/profile', [AccountController::class, 'updateProfile'], ['auth']);
    $router->post('/account/password', [AccountController::class, 'updatePassword'], ['auth']);
    $router->get('/account/orders', [AccountController::class, 'orders'], ['auth']);
    $router->get('/account/orders/{orderNumber}', [AccountController::class, 'orderDetail'], ['auth']);

    // Info Pages
    $router->get('/about', [PageController::class, 'about']);
    $router->get('/contact', [PageController::class, 'contact']);
    $router->post('/contact', [PageController::class, 'sendContact']);

    // Admin Dashboard
    $router->get('/admin', [AdminDashboardController::class, 'index'], ['admin']);
    $router->get('/admin/products', [AdminProductController::class, 'index'], ['admin']);
    $router->get('/admin/products/create', [AdminProductController::class, 'create'], ['admin']);
    $router->post('/admin/products', [AdminProductController::class, 'store'], ['admin']);
    $router->get('/admin/products/{id}/edit', [AdminProductController::class, 'edit'], ['admin']);
    $router->post('/admin/products/{id}/update', [AdminProductController::class, 'update'], ['admin']);
    $router->post('/admin/products/{id}/delete', [AdminProductController::class, 'destroy'], ['admin']);

    $router->get('/admin/brands', [AdminBrandController::class, 'index'], ['admin']);
    $router->post('/admin/brands', [AdminBrandController::class, 'store'], ['admin']);
    $router->post('/admin/brands/{id}/delete', [AdminBrandController::class, 'destroy'], ['admin']);

    $router->get('/admin/orders', [AdminOrderController::class, 'index'], ['admin']);
    $router->get('/admin/orders/{id}', [AdminOrderController::class, 'show'], ['admin']);
    $router->post('/admin/orders/{id}/status', [AdminOrderController::class, 'updateStatus'], ['admin']);

    $router->get('/admin/users', [AdminUserController::class, 'index'], ['admin']);
    $router->post('/admin/users/{id}/toggle', [AdminUserController::class, 'toggle'], ['admin']);

    $router->get('/admin/messages', [AdminMessageController::class, 'index'], ['admin']);
    $router->post('/admin/messages/{id}/read', [AdminMessageController::class, 'markRead'], ['admin']);
    $router->post('/admin/messages/{id}/delete', [AdminMessageController::class, 'destroy'], ['admin']);
};
