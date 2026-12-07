<?php

declare(strict_types=1);

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('lang')) {
    function lang(): string
    {
        return \App\Core\Lang::current();
    }
}

if (!function_exists('is_rtl')) {
    function is_rtl(): bool
    {
        return \App\Core\Lang::isRtl();
    }
}

if (!function_exists('lang_dir')) {
    function lang_dir(): string
    {
        return \App\Core\Lang::dir();
    }
}

if (!function_exists('__')) {
    function __(string $key, array $replace = []): string
    {
        return \App\Core\Lang::get($key, $replace);
    }
}

if (!function_exists('brand_name')) {
    function brand_name(array $row): string
    {
        if (is_rtl() && !empty($row['name_ar'])) {
            return (string) $row['name_ar'];
        }
        return (string) ($row['name'] ?? $row['brand_name'] ?? $row['brand_name_ar'] ?? '');
    }
}

if (!function_exists('product_brand_label')) {
    function product_brand_label(array $product): string
    {
        if (is_rtl() && !empty($product['brand_name_ar'])) {
            return (string) $product['brand_name_ar'];
        }
        return (string) ($product['brand_name'] ?? $product['brand_name_ar'] ?? '');
    }
}

if (!function_exists('product_short_desc')) {
    function product_short_desc(array $product): string
    {
        if (!is_rtl() && !empty($product['short_desc_en'])) {
            return (string) $product['short_desc_en'];
        }
        return (string) ($product['short_desc'] ?? $product['short_desc_en'] ?? '');
    }
}

if (!function_exists('product_desc')) {
    function product_desc(array $product): string
    {
        if (!is_rtl() && !empty($product['description_en'])) {
            return (string) $product['description_en'];
        }
        return (string) ($product['description'] ?? $product['description_en'] ?? '');
    }
}

if (!function_exists('base_url')) {
    function base_url(): string
    {
        static $base = null;
        if ($base !== null) {
            return $base;
        }
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $dir = str_replace('\\', '/', dirname($scriptName));
        $dir = rtrim($dir, '/');
        $base = ($dir === '' || $dir === '.') ? '' : $dir;
        return $base;
    }
}

if (!function_exists('url')) {
    function url(string $path = '/'): string
    {
        $path = '/' . ltrim($path, '/');
        if ($path === '/') {
            return base_url() === '' ? '/' : base_url() . '/';
        }
        return base_url() . $path;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return base_url() . '/' . ltrim($path, '/');
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return \App\Core\CSRF::token();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): string
    {
        return e(\App\Core\Session::getOld($key, $default));
    }
}

if (!function_exists('flash')) {
    function flash(string $key): ?string
    {
        return \App\Core\Session::getFlash($key);
    }
}

if (!function_exists('format_price')) {
    function format_price(float|int|string $amount): string
    {
        return '$' . number_format((float) $amount, 0, '.', ',');
    }
}

if (!function_exists('slugify')) {
    function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
        $text = trim($text, '-');
        return $text !== '' ? $text : 'item-' . time();
    }
}

if (!function_exists('config')) {
    function config(string $file, ?string $key = null, mixed $default = null): mixed
    {
        static $cache = [];
        if (!isset($cache[$file])) {
            $path = BASE_PATH . '/config/' . $file . '.php';
            $cache[$file] = file_exists($path) ? require $path : [];
        }
        if ($key === null) {
            return $cache[$file];
        }
        return $cache[$file][$key] ?? $default;
    }
}

if (!function_exists('order_status_label')) {
    function order_status_label(string $status): array
    {
        return match ($status) {
            'pending'   => ['text' => __('status_pending'), 'class' => 'badge-warning'],
            'confirmed' => ['text' => __('status_confirmed'), 'class' => 'badge-info'],
            'shipped'   => ['text' => __('status_shipped'), 'class' => 'badge-primary'],
            'delivered' => ['text' => __('status_delivered'), 'class' => 'badge-success'],
            'cancelled' => ['text' => __('status_cancelled'), 'class' => 'badge-danger'],
            default     => ['text' => $status, 'class' => 'badge-secondary'],
        };
    }
}

if (!function_exists('payment_method_label')) {
    function payment_method_label(string $method): string
    {
        return match ($method) {
            'cash_on_delivery' => __('pm_cod'),
            'bank_transfer'    => __('pm_bank'),
            'card'             => __('pm_card'),
            default            => $method,
        };
    }
}
