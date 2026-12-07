<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Brand;
use App\Models\Product;
use App\Models\Review;

class HomeController extends Controller
{
    public function index(Request $request, array $params = []): void
    {
        $productModel = new Product();
        $brandModel = new Brand();
        $reviewModel = new Review();

        $this->view('home/index', [
            'pageTitle'  => __('site_title'),
            'brands'     => $brandModel->allActive(),
            'featured'   => $productModel->featured(6),
            'latest'     => $productModel->latest(6),
            'highlights' => $reviewModel->latestHighlights(3),
        ]);
    }
}
