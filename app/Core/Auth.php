<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

class Auth
{
    private static ?array $cachedUser = null;

    public static function user(): ?array
    {
        if (self::$cachedUser !== null) {
            return self::$cachedUser;
        }
        $userId = Session::get('user_id');
        if (!$userId) {
            return null;
        }
        $user = (new User())->find((int) $userId);
        if (!$user || !(int) $user['is_active']) {
            self::logout();
            return null;
        }
        unset($user['password_hash']);
        self::$cachedUser = $user;
        return $user;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int) $user['id'] : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        $user = self::user();
        return $user !== null && $user['role'] === 'admin';
    }

    public static function loginById(int $userId): void
    {
        session_regenerate_id(true);
        Session::set('user_id', $userId);
        self::$cachedUser = null;
    }

    public static function attempt(string $email, string $password): bool
    {
        $user = (new User())->findByEmail($email);
        if (!$user || !(int) $user['is_active']) {
            return false;
        }
        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }
        self::loginById((int) $user['id']);
        return true;
    }

    public static function logout(): void
    {
        self::$cachedUser = null;
        Session::remove('user_id');
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }
}
