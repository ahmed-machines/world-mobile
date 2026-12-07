<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Brand;

class BrandController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $this->view('admin/brands/index', [
            'pageTitle'  => __('admin_menu_brands') . ' | ' . __('admin_title'),
            'activeMenu' => 'brands',
            'brands'     => (new Brand())->allWithCounts(),
        ], 'admin');
    }

    public function store(Request $request, array $params = []): void
    {
        $data = $request->all();
        $validator = new Validator();
        $valid = $validator->validate($data, [
            'name'    => 'required|min:2|max:80',
            'name_ar' => 'required|min:2|max:80',
        ], [
            'name'    => __('name_en'),
            'name_ar' => __('name_ar'),
        ]);

        if (!$valid) {
            Session::flashErrors($validator->errors());
            Session::flash('error', __('msg_brand_invalid'));
            $this->redirect('/admin/brands');
            return;
        }

        $data['slug'] = slugify($data['name']);
        $brandModel = new Brand();
        if ($brandModel->findBySlug($data['slug'])) {
            Session::flash('error', __('msg_brand_exists'));
            $this->redirect('/admin/brands');
            return;
        }

        $brandModel->create($data);
        Session::flash('success', __('msg_brand_added'));
        $this->redirect('/admin/brands');
    }

    public function destroy(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        try {
            (new Brand())->delete($id);
            Session::flash('success', __('msg_brand_deleted'));
        } catch (\Throwable) {
            Session::flash('error', __('msg_brand_delete_blocked'));
        }
        $this->redirect('/admin/brands');
    }
}
