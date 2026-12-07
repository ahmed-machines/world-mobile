<?php

declare(strict_types=1);

namespace App\Core;

use finfo;
use RuntimeException;

class Uploader
{
    private const ALLOWED_MIME = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    private const MAX_BYTES = 2 * 1024 * 1024; // 2 MB

    public static function uploadProductImage(?array $file, string $prefix = 'phone'): ?string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            throw new RuntimeException(__('up_err'));
        }

        if (($file['size'] ?? 0) > self::MAX_BYTES) {
            throw new RuntimeException(__('up_size'));
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            throw new RuntimeException(__('up_invalid'));
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($tmpPath);
        if (!isset(self::ALLOWED_MIME[$mime])) {
            throw new RuntimeException(__('up_mime'));
        }

        $ext = self::ALLOWED_MIME[$mime];
        $safePrefix = slugify($prefix);
        $filename = sprintf('%s-%s.%s', $safePrefix, bin2hex(random_bytes(5)), $ext);

        $targetDir = BASE_PATH . '/public/uploads/products';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $destination = $targetDir . '/' . $filename;
        if (!move_uploaded_file($tmpPath, $destination)) {
            throw new RuntimeException(__('up_save'));
        }

        return 'uploads/products/' . $filename;
    }
}
