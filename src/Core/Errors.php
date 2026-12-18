<?php

declare(strict_types=1);

namespace Kreezalid\Core;

use Kreezalid\Exception\ApiException;
use Kreezalid\Exception\AuthenticationException;
use Kreezalid\Exception\ForbiddenException;
use Kreezalid\Exception\KreezalidException;
use Kreezalid\Exception\NotFoundException;
use Kreezalid\Exception\RateLimitException;
use Kreezalid\Exception\ValidationException;

/**
 * @internal
 */
final class Errors
{
    private const CODES = [
        400 => 'bad_request',
        401 => 'invalid_token',
        403 => 'forbidden',
        404 => 'not_found',
        405 => 'method_not_allowed',
        409 => 'conflict',
        413 => 'payload_too_large',
        422 => 'validation_failed',
        429 => 'rate_limited',
        500 => 'server_error',
        501 => 'not_implemented',
        502 => 'bad_gateway',
        503 => 'service_unavailable',
        504 => 'gateway_timeout',
    ];

    private function __construct()
    {
    }

    /**
     * The exception for a failed response. The Front API names its error in `error`; the
     * Admin and Partners APIs only repeat the status, so the code is derived from it there.
     *
     * @param array<string, list<string>> $headers
     */
    public static function fromResponse(int $status, array $headers, mixed $body, ?int $retryAfter): KreezalidException
    {
        $fields = is_array($body) ? $body : [];
        $error = $fields['error'] ?? null;
        $code = is_string($error) && $error !== '' ? $error : (self::CODES[$status] ?? "http_{$status}");
        $written = $fields['message'] ?? null;
        if (is_string($written) && $written !== '') {
            $message = $written;
        } elseif (is_string($body) && trim($body) !== '' && strlen($body) <= 200) {
            $message = trim($body);
        } else {
            $message = "The API answered {$status}.";
        }

        return match ($status) {
            401 => new AuthenticationException($status, $code, $message, $body, $headers),
            403 => new ForbiddenException($status, $code, $message, $body, $headers),
            404 => new NotFoundException($status, $code, $message, $body, $headers),
            422 => new ValidationException($status, $code, $message, $body, $headers),
            429 => new RateLimitException($status, $code, $message, $body, $headers, $retryAfter),
            default => new ApiException($status, $code, $message, $body, $headers),
        };
    }
}
