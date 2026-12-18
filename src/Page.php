<?php

declare(strict_types=1);

namespace Kreezalid;

/**
 * One page of a list, as the API sends it.
 *
 * @template-covariant T
 * @template-covariant P
 */
final class Page
{
    /**
     * @param list<T> $data
     * @param P $pagination The API's paging information, unchanged.
     * @param bool $hasMore Whether another page follows: ask for it with `page` set to the next number.
     */
    public function __construct(
        public readonly array $data,
        public readonly mixed $pagination,
        public readonly bool $hasMore,
    ) {
    }
}
