<?php

declare(strict_types=1);

namespace Kreezalid\Core;

use Kreezalid\Exception\KreezalidException;
use Kreezalid\Exception\NotFoundException;
use Kreezalid\Page;

/**
 * What the generated operations need to read what comes back.
 *
 * @internal
 *
 * @phpstan-type RequestOptions array{headers?: array<string, string>}
 */
final class Operation
{
    private function __construct()
    {
    }

    public static function segment(int|string $value): string
    {
        return rawurlencode((string) $value);
    }

    /**
     * The resource the API wrapped under its name (`{"listing": {...}}`). A body without
     * it breaks the API's contract: better an exception here than null typed as a listing.
     */
    public static function field(mixed $body, string $name): mixed
    {
        if (!is_array($body) || !array_key_exists($name, $body)) {
            throw self::unexpected("The response has no `{$name}` field.", $body);
        }

        return $body[$name];
    }

    /**
     * @return Page<mixed, mixed>
     */
    public static function page(mixed $body, string $name): Page
    {
        $data = self::field($body, $name);
        if (!is_array($data) || !array_is_list($data)) {
            throw self::unexpected("The response's `{$name}` field is not a list.", $body);
        }
        $pagination = is_array($body) ? ($body['pagination'] ?? []) : [];
        $hasMore = is_array($pagination) && ($pagination['nextPage'] ?? null) === true;

        return new Page($data, $pagination, $hasMore);
    }

    /**
     * Every item of a list, page after page from the first, one request per page, sent
     * when the caller reaches it.
     *
     * An item already handed over is not handed over again: the lists are sorted, most
     * often newest first, so an item added while they are read pushes the others down and
     * the next page starts with the last item of the previous one. An item removed
     * meanwhile does the opposite, and the one that moves up onto the page already read is
     * missed: no reading by pages can avoid that.
     *
     * @template T
     *
     * @param \Closure(int): Page<T, mixed> $load
     *
     * @return \Generator<int, T, mixed, void>
     */
    public static function iterate(\Closure $load): \Generator
    {
        $seen = [];
        $number = 1;
        while (true) {
            try {
                $current = $load($number);
            } catch (NotFoundException $exception) {
                // Items removed meanwhile can leave fewer pages than the previous one announced.
                if ($number > 1) {
                    return;
                }
                throw $exception;
            }
            $served = is_array($current->pagination) ? ($current->pagination['currentPage'] ?? null) : null;
            if (is_int($served) && $served !== $number) {
                // An API that ignores `page` would hand over its first page forever.
                throw self::unexpected("Page {$number} was asked for and page {$served} came back.", $current->pagination);
            }
            foreach ($current->data as $item) {
                $key = self::identity($item);
                if ($key !== null) {
                    if (isset($seen[$key])) {
                        continue;
                    }
                    $seen[$key] = true;
                }
                yield $item;
            }
            if (!$current->hasMore || $current->data === []) {
                return;
            }
            ++$number;
        }
    }

    /** The `id` of an item, typed so that `5` and `"5"` stay two items. */
    private static function identity(mixed $item): ?string
    {
        $identifier = is_array($item) ? ($item['id'] ?? null) : null;
        if (is_int($identifier)) {
            return "i{$identifier}";
        }

        return is_string($identifier) ? "s{$identifier}" : null;
    }

    private static function unexpected(string $message, mixed $body): KreezalidException
    {
        return new KreezalidException(200, 'unexpected_response', $message, $body);
    }
}
