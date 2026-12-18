<?php

// Generated from front-api.yaml, admin-api.yaml and partners-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated;

/**
 * The models several Kreezalid APIs have in common, as PHPStan types: the decoded JSON of a response, as it comes. Import one where you use it:
 *
 * `@phpstan-import-type AttributeValueError from \Kreezalid\Generated\SharedModels`
 *
 * @phpstan-type AttributeValueError array{
 *     code?: 'unknown_option'|'option_not_added'|'_required',
 *     attribute?: string,
 *     value?: string|null,
 *     message?: string,
 *     closest?: string|null,
 * }
 * @phpstan-type Group array{
 *     object?: string,
 *     id?: int,
 *     name?: string,
 *     alias?: string,
 * }
 * @phpstan-type ListingTag array{
 *     id?: int,
 *     term?: string,
 *     slug?: string|null,
 *     online?: bool,
 * }
 * @phpstan-type Pagination array{
 *     totalResultsCount?: int,
 *     currentPage?: int,
 *     nextPage?: bool,
 *     prevPage?: bool,
 *     resultOnPageCount?: int,
 *     pageCount?: int,
 * }
 */
final class SharedModels
{
    private function __construct()
    {
    }
}
