<?php

declare(strict_types=1);

namespace App\Core;

class CSRF
{
    public static function token(): string
    {
        $token = Session::get('_csrf_token');
        if (!is_string($token) || strlen($token) < 32) {
            $token = bin2hex(random_bytes(32));
            Session::set('_csrf_token', $token);
        }
        return $token;
    }

    public static function verify(?string $submitted): bool
    {
        $stored = Session::get('_csrf_token');
        if (!is_string($stored) || !is_string($submitted) || $submitted === '') {
            return false;
        }
        return hash_equals($stored, $submitted);
    }
}
