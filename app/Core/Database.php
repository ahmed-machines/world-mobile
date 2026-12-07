<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;
    private static string $activeDriver = 'mysql';

    public static function connection(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $cfg = config('database');
        $driver = strtolower((string) ($cfg['driver'] ?? 'mysql'));

        if ($driver === 'sqlite') {
            return self::connectSqlite($cfg['sqlite_path']);
        }

        try {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $cfg['host'],
                $cfg['port'],
                $cfg['database'],
                $cfg['charset']
            );
            self::$instance = new PDO($dsn, $cfg['username'], $cfg['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            self::$activeDriver = 'mysql';
            return self::$instance;
        } catch (PDOException $e) {
            if (str_contains($e->getMessage(), 'Unknown database')) {
                self::provisionMysql($cfg);
                return self::connection();
            }
            // Zero-config fallback to SQLite when .env is absent and MySQL isn't running
            if (!is_file(BASE_PATH . '/.env')) {
                return self::connectSqlite($cfg['sqlite_path']);
            }
            throw $e;
        }
    }

    public static function driver(): string
    {
        return self::$activeDriver;
    }

    private static function connectSqlite(string $path): PDO
    {
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $isNew = !is_file($path) || filesize($path) === 0;
        $pdo = new PDO('sqlite:' . $path, null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        $pdo->exec('PRAGMA foreign_keys = ON;');
        if ($isNew) {
            $schema = file_get_contents(BASE_PATH . '/database/sqlite_schema.sql');
            if ($schema !== false) {
                $pdo->exec($schema);
            }
            $seed = self::convertSeedToSqlite((string) file_get_contents(BASE_PATH . '/database/seed.sql'));
            if ($seed !== '') {
                $pdo->exec($seed);
            }
        }
        self::$instance = $pdo;
        self::$activeDriver = 'sqlite';
        return $pdo;
    }

    private static function provisionMysql(array $cfg): void
    {
        $dsn = sprintf('mysql:host=%s;port=%s;charset=%s', $cfg['host'], $cfg['port'], $cfg['charset']);
        $pdo = new PDO($dsn, $cfg['username'], $cfg['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $schema = file_get_contents(BASE_PATH . '/database/schema.sql');
        $seed = file_get_contents(BASE_PATH . '/database/seed.sql');
        if ($schema !== false) {
            $pdo->exec($schema);
        }
        if ($seed !== false) {
            $pdo->exec($seed);
        }
    }

    private static function convertSeedToSqlite(string $sql): string
    {
        $sql = preg_replace('/^\s*USE\s+`?world_mobile`?;\s*$/mi', '', $sql) ?? $sql;
        $sql = str_replace('`', '"', $sql);
        return trim($sql);
    }
}
