<?php

declare(strict_types=1);

namespace App\Core;

class Lang
{
    private static ?string $current = null;
    private static array $messages = [];

    public static function init(?string $queryLang = null): void
    {
        $supported = config('app', 'supported_langs', ['en', 'ar']);
        $default = config('app', 'default_lang', 'en');

        if ($queryLang !== null && in_array($queryLang, $supported, true)) {
            self::set($queryLang);
            return;
        }

        $sessLang = Session::get('lang');
        if (is_string($sessLang) && in_array($sessLang, $supported, true)) {
            self::$current = $sessLang;
            return;
        }

        $cookieLang = $_COOKIE['wm_lang'] ?? null;
        if (is_string($cookieLang) && in_array($cookieLang, $supported, true)) {
            self::$current = $cookieLang;
            Session::set('lang', $cookieLang);
            return;
        }

        self::$current = $default;
    }

    public static function set(string $code): void
    {
        $supported = config('app', 'supported_langs', ['en', 'ar']);
        if (!in_array($code, $supported, true)) {
            $code = config('app', 'default_lang', 'en');
        }
        self::$current = $code;
        Session::set('lang', $code);
        if (!headers_sent()) {
            setcookie('wm_lang', $code, [
                'expires'  => time() + 86400 * 30,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
    }

    public static function current(): string
    {
        if (self::$current === null) {
            self::init();
        }
        return self::$current ?? 'en';
    }

    public static function isRtl(): bool
    {
        return self::current() === 'ar';
    }

    public static function dir(): string
    {
        return self::isRtl() ? 'rtl' : 'ltr';
    }

    public static function get(string $key, array $replace = []): string
    {
        $lang = self::current();
        if (!isset(self::$messages[$lang])) {
            $file = BASE_PATH . '/resources/lang/' . $lang . '.php';
            self::$messages[$lang] = is_file($file) ? require $file : [];
        }
        if (!isset(self::$messages['en'])) {
            $enFile = BASE_PATH . '/resources/lang/en.php';
            self::$messages['en'] = is_file($enFile) ? require $enFile : [];
        }

        $text = self::$messages[$lang][$key] ?? self::$messages['en'][$key] ?? $key;
        foreach ($replace as $k => $v) {
            $text = str_replace(':' . $k, (string) $v, $text);
        }
        return $text;
    }
}
