<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Session;
use App\Core\Uploader;
use App\Core\Validator;
use App\Models\Brand;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $q = trim((string) $request->query('q', ''));
        $products = (new Product())->allForAdmin($q);

        $this->view('admin/products/index', [
            'pageTitle'  => __('admin_menu_products') . ' | ' . __('admin_title'),
            'activeMenu' => 'products',
            'products'   => $products,
            'q'          => $q,
        ], 'admin');
    }

    public function create(Request $request, array $params = []): void
    {
        $this->view('admin/products/form', [
            'pageTitle'  => __('add_phone_title'),
            'activeMenu' => 'products',
            'brands'     => (new Brand())->allWithCounts(),
            'product'    => null,
        ], 'admin');
    }

    public function store(Request $request, array $params = []): void
    {
        $data = $request->all();
        $validator = new Validator();
        $valid = $validator->validate($data, [
            'brand_id'      => 'required|positive',
            'name'          => 'required|min:2|max:160',
            'short_desc_en' => 'required|min:5|max:255',
            'price'         => 'required|positive',
            'stock'         => 'required|int_min:0',
            'ram'           => 'required|max:40',
            'storage'       => 'required|max:40',
            'screen'        => 'required|max:100',
            'camera'        => 'required|max:100',
            'battery'       => 'required|max:60',
            'processor'     => 'required|max:100',
        ], [
            'brand_id'      => __('spec_brand'),
            'name'          => __('phone_name'),
            'short_desc_en' => __('short_desc_en'),
            'price'         => __('price_usd'),
            'stock'         => __('stock_qty'),
            'ram'           => __('spec_ram'),
            'storage'       => __('spec_storage'),
            'screen'        => __('spec_screen'),
            'camera'        => __('spec_camera'),
            'battery'       => __('spec_battery'),
            'processor'     => __('spec_processor'),
        ]);

        if (!$valid) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', __('msg_form_errors'));
            $this->redirect('/admin/products/create');
            return;
        }

        try {
            $imagePath = Uploader::uploadProductImage($request->file('image'), $data['name']);
            if ($imagePath === null) {
                $imagePath = 'uploads/products/samsung-galaxy-s24-ultra.png';
            }
            $data['image_path'] = $imagePath;
            if (empty($data['short_desc'])) {
                $data['short_desc'] = $data['short_desc_en'];
            }
            (new Product())->create($data);
            Session::flash('success', __('msg_phone_added'));
            $this->redirect('/admin/products');
        } catch (\Throwable $e) {
            Session::flashOld($data);
            Session::flash('error', $e->getMessage());
            $this->redirect('/admin/products/create');
        }
    }

    public function edit(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $product = (new Product())->find($id);
        if (!$product) {
            Session::flash('error', __('msg_product_not_found'));
            $this->redirect('/admin/products');
            return;
        }

        $this->view('admin/products/form', [
            'pageTitle'  => __('edit_btn') . ': ' . $product['name'],
            'activeMenu' => 'products',
            'brands'     => (new Brand())->allWithCounts(),
            'product'    => $product,
        ], 'admin');
    }

    public function update(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        $productModel = new Product();
        $existing = $productModel->find($id);
        if (!$existing) {
            Session::flash('error', __('msg_product_not_found'));
            $this->redirect('/admin/products');
            return;
        }

        $data = $request->all();
        $validator = new Validator();
        $valid = $validator->validate($data, [
            'brand_id'      => 'required|positive',
            'name'          => 'required|min:2|max:160',
            'short_desc_en' => 'required|min:5|max:255',
            'price'         => 'required|positive',
            'stock'         => 'required|int_min:0',
            'ram'           => 'required|max:40',
            'storage'       => 'required|max:40',
            'screen'        => 'required|max:100',
            'camera'        => 'required|max:100',
            'battery'       => 'required|max:60',
            'processor'     => 'required|max:100',
        ]);

        if (!$valid) {
            Session::flashErrors($validator->errors());
            Session::flashOld($data);
            Session::flash('error', __('msg_form_errors'));
            $this->redirect('/admin/products/' . $id . '/edit');
            return;
        }

        try {
            $newImage = Uploader::uploadProductImage($request->file('image'), $data['name']);
            $data['image_path'] = $newImage ?? $existing['image_path'];
            $data['is_active'] = isset($data['is_active']) ? 1 : 0;
            if (empty($data['short_desc'])) {
                $data['short_desc'] = $data['short_desc_en'];
            }
            $productModel->update($id, $data);
            Session::flash('success', __('msg_phone_updated'));
            $this->redirect('/admin/products');
        } catch (\Throwable $e) {
            Session::flashOld($data);
            Session::flash('error', $e->getMessage());
            $this->redirect('/admin/products/' . $id . '/edit');
        }
    }

    public function destroy(Request $request, array $params = []): void
    {
        $id = (int) ($params['id'] ?? 0);
        try {
            (new Product())->delete($id);
            Session::flash('success', __('msg_phone_deleted'));
        } catch (\Throwable) {
            Session::flash('error', __('msg_phone_delete_blocked'));
        }
        $this->redirect('/admin/products');
    }
}
