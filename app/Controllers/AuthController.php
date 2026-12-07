<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(Request $request, array $params = []): void
    {
        $this->view('auth/login', [
            'pageTitle' => __('login_title') . ' | ' . __('brand_name'),
        ]);
    }

    public function login(Request $request, array $params = []): void
    {
        $data = $request->all();
        $validator = new Validator();
        $valid = $validator->validate($data, [
            'email'    => 'required|email',
            'password' => 'required|min:4',
        ], [
            'email'    => __('email'),
            'password' => __('password'),
        ]);

        if (!$valid) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', __('msg_login_invalid_input'));
            $this->redirect('/login');
            return;
        }

        if (!Auth::attempt($data['email'], $data['password'])) {
            Session::flashOld($data);
            Session::flash('error', __('msg_login_failed'));
            $this->redirect('/login');
            return;
        }

        Session::flash('success', __('msg_welcome_back', ['name' => Auth::user()['full_name']]));
        $intended = Session::get('intended_url');
        Session::remove('intended_url');

        if ($intended) {
            $this->redirect($intended);
            return;
        }
        $this->redirect(Auth::isAdmin() ? '/admin' : '/');
    }

    public function showRegister(Request $request, array $params = []): void
    {
        $this->view('auth/register', [
            'pageTitle' => __('register_title') . ' | ' . __('brand_name'),
        ]);
    }

    public function register(Request $request, array $params = []): void
    {
        $data = $request->all();
        $validator = new Validator();
        $valid = $validator->validate($data, [
            'full_name' => 'required|min:3|max:120',
            'email'     => 'required|email|max:160',
            'phone'     => 'max:30',
            'password'  => 'required|min:6|confirmed',
        ], [
            'full_name' => __('full_name'),
            'email'     => __('email'),
            'phone'     => __('phone'),
            'password'  => __('password'),
        ]);

        $userModel = new User();
        if ($valid && $userModel->findByEmail($data['email'])) {
            Session::flashErrors(['email' => __('msg_email_taken')]);
            Session::flashOld($data);
            Session::flash('error', __('msg_email_taken'));
            $this->redirect('/register');
            return;
        }

        if (!$valid) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', __('msg_form_errors'));
            $this->redirect('/register');
            return;
        }

        $userId = $userModel->create([
            'full_name' => $data['full_name'],
            'email'     => $data['email'],
            'phone'     => $data['phone'] ?? null,
            'password'  => $data['password'],
            'role'      => 'customer',
        ]);

        Auth::loginById($userId);
        Session::flash('success', __('msg_registered'));
        $this->redirect('/');
    }

    public function logout(Request $request, array $params = []): void
    {
        Auth::logout();
        Session::flash('success', __('msg_logged_out'));
        $this->redirect('/');
    }
}
