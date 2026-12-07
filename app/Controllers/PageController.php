<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Models\ContactMessage;

class PageController extends Controller
{
    public function about(Request $request, array $params = []): void
    {
        $this->view('pages/about', [
            'pageTitle' => __('nav_about') . ' | ' . __('brand_name'),
        ]);
    }

    public function contact(Request $request, array $params = []): void
    {
        $this->view('pages/contact', [
            'pageTitle' => __('nav_contact') . ' | ' . __('brand_name'),
        ]);
    }

    public function sendContact(Request $request, array $params = []): void
    {
        $data = $request->all();
        $validator = new Validator();
        $valid = $validator->validate($data, [
            'name'    => 'required|min:2|max:120',
            'email'   => 'required|email|max:160',
            'subject' => 'required|min:3|max:180',
            'message' => 'required|min:10|max:2000',
        ], [
            'name'    => __('full_name'),
            'email'   => __('email'),
            'subject' => __('subject'),
            'message' => __('message_label'),
        ]);

        if (!$valid) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', __('msg_contact_invalid'));
            $this->redirect('/contact');
            return;
        }

        (new ContactMessage())->create($data);
        Session::flash('success', __('msg_contact_sent'));
        $this->redirect('/contact');
    }
}
