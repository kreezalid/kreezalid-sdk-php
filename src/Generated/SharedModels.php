<?php

// Generated from front-api.yaml, admin-api.yaml and partners-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated;

/**
 * The models several Kreezalid APIs have in common, as PHPStan types: the decoded JSON of a response, as it comes. Import one where you use it:
 *
 * `@phpstan-import-type AddOn from \Kreezalid\Generated\SharedModels`
 *
 * @phpstan-type AddOn array{
 *     id?: int,
 *     object?: string,
 *     listing_id?: int,
 *     title?: string,
 *     description?: string|null,
 *     price?: string|null,
 * }
 * @phpstan-type AddOnInput array{
 *     id?: int,
 *     object?: string,
 *     listing_id?: int,
 *     title?: string,
 *     description?: string|null,
 *     price?: string|int|float|null,
 * }
 * @phpstan-type AttributeValueError array{
 *     code?: 'unknown_option'|'option_not_added'|'_required',
 *     attribute?: string,
 *     value?: string|null,
 *     message?: string,
 *     closest?: string|null,
 * }
 * @phpstan-type Group array{
 *     object?: string,
 *     id?: int|null,
 *     name?: string|null,
 *     alias?: string|null,
 * }
 * @phpstan-type ListingTag array{
 *     id?: int,
 *     term?: string,
 *     slug?: string|null,
 *     online?: bool,
 * }
 * @phpstan-type OrderAddOn array{
 *     object?: 'AddOn'|'AdminAddOn',
 *     title?: string|null,
 *     qty?: string,
 *     unit_price?: string,
 *     amount?: int|float,
 *     currency?: string|null,
 * }
 * @phpstan-type Pagination array{
 *     totalResultsCount?: int,
 *     currentPage?: int,
 *     nextPage?: bool,
 *     prevPage?: bool,
 *     resultOnPageCount?: int,
 *     pageCount?: int,
 * }
 * @phpstan-type Payout array{
 *     status?: 'not_available'|'success',
 *     amount?: string|null,
 *     amount_with_currency?: string,
 *     requested_at?: int|null,
 *     completed_at?: int|null,
 *     arrival_date?: int|null,
 * }
 * @phpstan-type ShippingRates array{
 *     id?: int,
 *     object?: string,
 *     title?: string|null,
 *     description?: string|null,
 *     details_in_cart?: string|null,
 *     price?: string|null,
 *     step_price?: string|null,
 *     always_selected?: bool|null,
 *     is_online?: bool|null,
 *     pickup_delivery?: bool|null,
 *     shipping_fees_paid_out_to_supplier?: bool|null,
 *     apply_to_all_countries?: bool|null,
 *     restricted_countries?: list<string>|null,
 *     carrier_alias?: string|null,
 *     tracking_number_pattern?: string|null,
 *     tracking_url?: string|null,
 *     sort_priority?: int|null,
 *     external_id?: string|null,
 * }
 * @phpstan-type Shippings array{
 *     id?: int|null,
 *     amount?: string|null,
 *     carrier?: string|null,
 *     title?: string|null,
 *     tracking_number?: string|null,
 *     tracking_url?: string|null,
 *     pickup_details?: string|null,
 *     pickup_id?: string|null,
 *     address?: array{
 *         id?: int,
 *         object?: string,
 *         city?: string,
 *         country?: string,
 *         mobile?: string,
 *         name?: string,
 *         phone?: string,
 *         postcode?: string,
 *         state?: string,
 *         street?: string,
 *         street_option?: string,
 *     },
 * }
 * @phpstan-type User array{
 *     id?: int,
 *     object?: string,
 *     external_id?: string|null,
 *     account_type?: 'individual'|'company'|'non_profit'|'soletrader'|null,
 *     address_city?: string|null,
 *     address_country?: string|null,
 *     address_line1?: string|null,
 *     address_line2?: string|null,
 *     address_state?: string|null,
 *     address_zipcode?: string|null,
 *     attributes?: array<string, mixed>|null,
 *     avatar?: string|null,
 *     birthday?: string|null,
 *     business_name?: string|null,
 *     can_post_listing?: bool|null,
 *     is_onboarding?: bool|null,
 *     company?: array{
 *         object?: string,
 *         address_line1?: string|null,
 *         address_line2?: string|null,
 *         address_city?: string|null,
 *         address_country?: string|null,
 *         address_state?: string|null,
 *         address_zipcode?: string|null,
 *         name?: string|null,
 *         number?: string|null,
 *         website_url?: string|null,
 *     },
 *     created_at?: string|null,
 *     email?: string,
 *     first_name?: string|null,
 *     group?: Group,
 *     group_id?: int|null,
 *     key?: string|null,
 *     lang?: string|null,
 *     last_name?: string|null,
 *     listing_count?: int|null,
 *     listing_count_any_status?: int,
 *     locale?: string|null,
 *     metafields?: array<string, array<string, mixed>>|null,
 *     nationality?: string|null,
 *     average_rating?: int|float|null,
 *     phone_country_code?: string|null,
 *     phone_number?: string|null,
 *     profile_url?: string|null,
 *     public_name?: string,
 *     status?: 'enabled'|'disabled'|'unknown',
 *     identity_status?: 'not_completed'|'completed'|null,
 *     review_count?: int|null,
 *     timezone?: string|null,
 *     username?: string|null,
 * }
 * @phpstan-type Variant array{
 *     id?: int,
 *     object?: string,
 *     external_id?: string|null,
 *     listing_id?: int,
 *     price?: string|null,
 *     price_unit?: int|null,
 *     quantity?: string|null,
 *     sort_priority?: int|float|null,
 *     sku?: string|null,
 *     title: string,
 *     weight?: string|null,
 *     cover_id?: int|null,
 *     barcode?: string|null,
 *     inventory_policy?: 'deny'|'continue',
 *     options?: list<string>,
 *     option_value_ids?: list<int>,
 *     available?: bool,
 * }
 * @phpstan-type VariantInput array{
 *     id?: int,
 *     object?: string,
 *     external_id?: string|null,
 *     listing_id?: int,
 *     price?: string|int|float|null,
 *     price_unit?: int|null,
 *     quantity?: string|int|float|null,
 *     sort_priority?: int|float|null,
 *     sku?: string|null,
 *     title: string,
 *     weight?: string|int|float|null,
 *     cover_id?: int|null,
 *     barcode?: string|null,
 *     inventory_policy?: 'deny'|'continue',
 *     options?: list<string>,
 *     option_value_ids?: list<int>,
 *     available?: bool,
 * }
 */
final class SharedModels
{
    private function __construct()
    {
    }
}
