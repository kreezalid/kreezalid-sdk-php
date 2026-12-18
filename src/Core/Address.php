<?php

declare(strict_types=1);

namespace Kreezalid\Core;

/**
 * @internal
 */
final class Address
{
    private function __construct()
    {
    }

    /**
     * The address of one API on a marketplace: its own address, or its custom domain,
     * followed by the API's base path. An address that already ends with it is kept.
     */
    public static function of(string $baseUrl, string $basePath): string
    {
        $base = rtrim(trim($baseUrl), '/');
        if (preg_match('#^https?://[^/]+#i', $base) !== 1) {
            throw new \InvalidArgumentException("baseUrl must be an http or https address, such as https://acme.mykreezalid.com; got \"{$baseUrl}\".");
        }

        return str_ends_with($base, $basePath) ? $base : $base . $basePath;
    }
}
