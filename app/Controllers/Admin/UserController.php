<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\User;

class UserController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $this->view('admin/users/index', [
            'pageTitle'  => __('admin_menu_users') . ' | ' . __('admin_title'),
            'activeMenu' => 'users',
            'users'      => (new User())->allWithStats(),
        ], 'admin');
    }

    public function toggle(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        if ($id === Auth::id()) {
            Session::flash('error', __('msg_cannot_disable_self'));
            $this->redirect('/admin/users');
            return;
        }
        (new User())->toggleActive($id);
        Session::flash('success', __('msg_user_updated'));
        $this->redirect('/admin/users');
    }
}
