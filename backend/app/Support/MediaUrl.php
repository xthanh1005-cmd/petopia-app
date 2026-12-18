<?php

namespace App\Support;

class MediaUrl
{
    private const LOCAL_HOSTS = [
        'localhost',
        '127.0.0.1',
        '10.0.2.2',
        '0.0.0.0',
    ];

    private static function isLocalOrLanHost(string $host): bool
    {
        $host = strtolower(trim($host));
        if (in_array($host, self::LOCAL_HOSTS, true)) {
            return true;
        }

        if (preg_match('/^10\.\d{1,3}\.\d{1,3}\.\d{1,3}$/', $host)) {
            return true;
        }

        if (preg_match('/^192\.168\.\d{1,3}\.\d{1,3}$/', $host)) {
            return true;
        }

        if (preg_match('/^172\.(1[6-9]|2\d|3[01])\.\d{1,3}\.\d{1,3}$/', $host)) {
            return true;
        }

        return false;
    }

    /**
     * Resolve a stored relative path or local upload URL to an HTTP URL matching the current request host.
     */
    public static function toUrl(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return $value;
        }

        if (str_starts_with($trimmed, '/uploads/')) {
            return asset(ltrim($trimmed, '/'));
        }

        if (str_starts_with($trimmed, 'uploads/')) {
            return asset($trimmed);
        }

        if (preg_match('#^https?://#i', $trimmed)) {
            $parsed = parse_url($trimmed);
            $host = strtolower($parsed['host'] ?? '');
            $path = $parsed['path'] ?? '';

            if (self::isLocalOrLanHost($host) && preg_match('#(/uploads/.+)$#', $path, $matches)) {
                return asset(ltrim($matches[1], '/'));
            }
        }

        return $trimmed;
    }

    /**
     * Normalize a local upload URL or relative path into canonical `/uploads/...` for database storage.
     */
    public static function toStoragePath(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, '/uploads/')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, 'uploads/')) {
            return '/' . $trimmed;
        }

        if (preg_match('#^https?://#i', $trimmed)) {
            $parsed = parse_url($trimmed);
            $host = strtolower($parsed['host'] ?? '');
            $path = $parsed['path'] ?? '';

            if (self::isLocalOrLanHost($host) && preg_match('#(/uploads/.+)$#', $path, $matches)) {
                return $matches[1];
            }
        }

        return $trimmed;
    }

    /**
     * Resolve an array of stored image paths/URLs into request-aware URLs.
     *
     * @param  array<int, mixed>|null  $values
     * @return array<int, string>|null
     */
    public static function toArrayUrls(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        return array_values(array_filter(
            array_map(fn ($item) => is_string($item) ? self::toUrl($item) : null, $values),
            fn ($item) => is_string($item) && $item !== ''
        ));
    }

    /**
     * Normalize an array of image paths/URLs for canonical storage.
     *
     * @param  array<int, mixed>|null  $values
     * @return array<int, string>|null
     */
    public static function toStoragePaths(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        return array_values(array_filter(
            array_map(fn ($item) => is_string($item) ? self::toStoragePath($item) : null, $values),
            fn ($item) => is_string($item) && $item !== ''
        ));
    }
}
