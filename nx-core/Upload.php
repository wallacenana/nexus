<?php

namespace Nexus\Core;

class Upload
{
    /**
     * @return array{path:string,relative_path:string,url:string,filename:string,mime:string,size:int}
     */
    public static function storeUploadedFile(array $file, ?string $prefix = null): array
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('Upload invalido.');
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        if ($tmpName === '' || !is_uploaded_file($tmpName)) {
            throw new \RuntimeException('Arquivo temporario indisponivel.');
        }

        $originalName = trim((string) ($file['name'] ?? 'arquivo'));
        $mime = trim((string) ($file['type'] ?? 'application/octet-stream'));
        $size = max(0, (int) ($file['size'] ?? 0));

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if ($extension === '') {
            $extension = self::extensionFromMime($mime);
        }

        $prefix = trim((string) $prefix);
        $prefix = $prefix !== '' ? preg_replace('/[^a-z0-9_-]+/i', '-', $prefix) ?? 'upload' : 'upload';
        $prefix = trim(strtolower($prefix), '-');
        if ($prefix === '') {
            $prefix = 'upload';
        }

        $date = date('Ymd-His');
        $random = bin2hex(random_bytes(4));
        $filename = $prefix . '-' . $date . '-' . $random . ($extension !== '' ? '.' . $extension : '');

        $directory = self::monthDir();
        $relativePath = trim(self::monthUrlPath(), '/') . '/' . $filename;
        $path = rtrim($directory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($tmpName, $path)) {
            throw new \RuntimeException('Nao foi possivel salvar o arquivo.');
        }

        return [
            'path' => $path,
            'relative_path' => $relativePath,
            'url' => site_path('/' . str_replace(DIRECTORY_SEPARATOR, '/', $relativePath)),
            'filename' => $filename,
            'mime' => $mime,
            'size' => $size,
        ];
    }

    public static function monthDir(?string $timestamp = null): string
    {
        $date = $timestamp ? strtotime($timestamp) : time();
        $relative = date(setting('uploads.month_format', 'Y/m'), $date);
        $folder = base_path(setting('uploads.base_dir', 'nx-user/uploads') . '/' . $relative);

        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        return $folder;
    }

    public static function monthUrlPath(?string $timestamp = null): string
    {
        $date = $timestamp ? strtotime($timestamp) : time();

        return trim(setting('uploads.base_dir', 'nx-user/uploads') . '/' . date(setting('uploads.month_format', 'Y/m'), $date), '/');
    }

    private static function extensionFromMime(string $mime): string
    {
        $mime = strtolower(trim($mime));

        return match ($mime) {
            'image/jpeg', 'image/jpg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
            'image/svg+xml' => 'svg',
            'image/avif' => 'avif',
            default => 'bin',
        };
    }
}
