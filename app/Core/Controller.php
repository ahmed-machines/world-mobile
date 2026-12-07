<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\Brand;

abstract class Controller
{
    protected function view(string $template, array $data = [], string $layout = 'main'): void
    {
        $cart = Session::get('cart', []);
        $cartCount = 0;
        foreach ($cart as $qty) {
            $cartCount += (int) $qty;
        }

        $compareIds = Session::get('compare', []);
        $sharedBrands = [];
        try {
            $sharedBrands = (new Brand())->allActive();
        } catch (\Throwable) {
            $sharedBrands = [];
        }

        $errors = Session::getErrors();
        $authUser = Auth::user();
        $appConfig = config('app');

        extract($data, EXTR_SKIP);

        ob_start();
        require BASE_PATH . '/app/Views/' . $template . '.php';
        $content = ob_get_clean();

        if ($layout !== '') {
            require BASE_PATH . '/app/Views/layouts/' . $layout . '.php';
        } else {
            echo $content;
        }

        Session::clearOld();
    }

    protected function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
    }

    protected function back(string $fallback = '/'): void
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? '';
        if ($ref !== '') {
            header('Location: ' . $ref);
            return;
        }
        $this->redirect($fallback);
    }
}
