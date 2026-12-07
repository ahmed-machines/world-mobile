<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Models\ContactMessage;

class MessageController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $this->view('admin/messages/index', [
            'pageTitle'  => __('admin_menu_messages') . ' | ' . __('admin_title'),
            'activeMenu' => 'messages',
            'messages'   => (new ContactMessage())->allNewest(),
        ], 'admin');
    }

    public function markRead(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        (new ContactMessage())->markRead($id);
        Session::flash('success', __('msg_msg_read'));
        $this->redirect('/admin/messages');
    }

    public function destroy(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        (new ContactMessage())->delete($id);
        Session::flash('success', __('msg_msg_deleted'));
        $this->redirect('/admin/messages');
    }
}
