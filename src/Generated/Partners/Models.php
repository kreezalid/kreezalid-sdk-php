<?php

// Generated from partners-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Partners;

/**
 * The models of the Partners API, as PHPStan types: the decoded JSON of a response, as it comes. Import one where you use it:
 *
 * `@phpstan-import-type AddOn from \Kreezalid\Generated\Partners\Models`
 *
 * @phpstan-import-type AttributeValueError from \Kreezalid\Generated\SharedModels as SharedAttributeValueError
 * @phpstan-import-type Group from \Kreezalid\Generated\SharedModels as SharedGroup
 * @phpstan-import-type ListingTag from \Kreezalid\Generated\SharedModels as SharedListingTag
 * @phpstan-import-type Pagination from \Kreezalid\Generated\SharedModels as SharedPagination
 *
 * @phpstan-type AddOn array{
 *     id?: int,
 *     object?: string,
 *     listing_id?: int,
 *     title?: string,
 *     description?: string,
 *     price?: int|float|null,
 * }
 * @phpstan-type AttributeValueError SharedAttributeValueError
 * @phpstan-type Category array{
 *     id?: int,
 *     object?: string,
 *     title?: string,
 *     url?: string,
 * }
 * @phpstan-type ErrorResponse array{
 *     code?: int,
 *     status?: string,
 *     message?: string,
 *     url?: string,
 *     error?: string,
 * }
 * @phpstan-type Group SharedGroup
 * @phpstan-type Listing array{
 *     id?: int,
 *     object?: string,
 *     admin_status?: 'waiting'|'approved'|'rejected'|'blocked',
 *     attributes?: array<string, mixed>,
 *     category?: Category,
 *     category_id?: int,
 *     city?: string|null,
 *     country?: string|null,
 *     cover?: string|null,
 *     currency?: string,
 *     date_online?: string,
 *     description?: string|null,
 *     external_id?: string|null,
 *     lat?: int|float|null,
 *     lng?: int|float|null,
 *     location?: string|null,
 *     min_qty?: int|float|null,
 *     medias?: string,
 *     order_type_id?: int,
 *     price?: int|float|null,
 *     price_unit?: int|null,
 *     price_with_currency?: string,
 *     quantity?: int|null,
 *     quantity_selector?: string|null,
 *     requires_shipping?: bool,
 *     shipping_methods?: list<array{
 *         id?: int,
 *         carrier_alias?: string,
 *         price?: int|float,
 *         sort_priority?: int|float,
 *         step_price?: int|float,
 *         title?: string,
 *     }>,
 *     slug?: string|null,
 *     state?: string|null,
 *     status?: 'draft'|'published'|'archived',
 *     store_id?: int|null,
 *     store_external_id?: string|null,
 *     supplier?: User,
 *     supplier_id?: int,
 *     tags?: list<ListingTag|int|string>,
 *     title: string,
 *     url?: string,
 *     variants?: Variant,
 *     visibility?: 'both'|'catalog'|'search'|'none',
 *     weight?: int|float,
 * }
 * @phpstan-type ListingCreateResult array{
 *     id?: int|null,
 *     success?: bool,
 *     message?: string|null,
 *     errors?: list<AttributeValueError>,
 * }
 * @phpstan-type ListingTag SharedListingTag
 * @phpstan-type Metafield array{
 *     namespace?: string,
 *     title?: string,
 *     value?: string,
 *     value_type?: string,
 * }
 * @phpstan-type Order array{
 *     id?: int,
 *     object?: string,
 *     number?: string,
 *     order_number?: string,
 *     amount?: int|float,
 *     currency?: string,
 *     amount_with_currency?: int|float,
 *     status?: string,
 *     refusal_reason?: string,
 *     supplier?: User,
 *     customer?: User,
 *     checkout_message?: string,
 *     customer_url?: string,
 *     supplier_url?: string,
 *     checkout_at?: string,
 *     acceptance_deadline?: int,
 *     fulfillment_status?: 'started'|'scheduled'|'prepared'|'shipped'|'in_transit'|'available'|'delivered'|'executed'|'canceled'|'error',
 *     shippings?: Shippings,
 *     shipping_fees_destination?: 'platform'|'supplier',
 *     payout?: Payout,
 *     smart_fees?: list<SmartFees>,
 *     order_items?: list<OrderItem>,
 * }
 * @phpstan-type OrderItem array{
 *     object?: string,
 *     id?: int,
 *     add_ons?: list<mixed>,
 *     amount?: int|float,
 *     configurable_options?: list<mixed>,
 *     currency?: string,
 *     downloadable_assets?: list<mixed>,
 *     listing?: Listing,
 *     listing_id?: int,
 *     listing_image?: string,
 *     listing_sku?: string,
 *     listing_title?: string,
 *     listing_unit_price?: int|float,
 *     custom_unit_price?: int|float,
 *     listing_weight?: int|float,
 *     qty?: int|float,
 *     token?: string,
 *     properties?: list<mixed>,
 * }
 * @phpstan-type Pagination SharedPagination
 * @phpstan-type Payout array{
 *     status?: string,
 *     amount?: int|float,
 *     currency_code?: string,
 *     requested_at?: string,
 *     completed_at?: string|null,
 *     arrival_date?: string|null,
 * }
 * @phpstan-type ShippingRates array{
 *     id?: int,
 *     price?: int|float,
 *     step_price?: int|float,
 *     always_selected?: bool,
 *     title?: string,
 *     tracking_number?: string|null,
 *     tracking_url?: string|null,
 * }
 * @phpstan-type Shippings array{
 *     id?: int,
 *     amount?: int|float,
 *     carrier?: string,
 *     title?: string,
 *     tracking_number?: string,
 *     tracking_url?: string,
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
 * @phpstan-type SmartFees array{
 *     fee_target?: string,
 *     rule_title?: string,
 *     fee_amount?: int|float,
 * }
 * @phpstan-type Store array{
 *     id?: int,
 *     object?: string,
 *     external_id?: string|null,
 *     name: string,
 *     line1?: string|null,
 *     line2?: string|null,
 *     zipcode?: string|null,
 *     city?: string|null,
 *     state?: string|null,
 *     district?: string|null,
 *     country?: string|null,
 *     formatted?: string|null,
 *     lat?: string|null,
 *     lng?: string|null,
 *     full_address?: string,
 *     phone?: array{
 *         country_iso: string,
 *         phone_number: string,
 *         e164?: string,
 *         formatted?: string,
 *     }|null,
 *     is_active?: bool,
 *     is_default?: bool,
 *     is_pickup_point?: bool,
 *     pickup_instructions?: string|null,
 *     display_in_locator?: bool,
 *     opening_hours?: list<StoreOpeningHour>,
 *     pickup_hours?: list<StoreOpeningHour>,
 *     created?: string,
 *     modified?: string,
 * }
 * @phpstan-type StoreOpeningHour array{
 *     day: int,
 *     start_time: string,
 *     end_time: string,
 *     timezone?: string|null,
 * }
 * @phpstan-type StoreWriteResult array{
 *     id?: int|null,
 *     created?: bool,
 *     success?: bool,
 *     message?: string,
 *     content?: Store|list<mixed>,
 * }
 * @phpstan-type User array{
 *     id?: int,
 *     object?: string,
 *     account_type?: 'individual'|'company'|'non-profit',
 *     external_id?: string|null,
 *     address_city?: string,
 *     address_country?: string,
 *     address_line1?: string|null,
 *     address_line2?: string|null,
 *     address_state?: string|null,
 *     address_zipcode?: string|null,
 *     attributes?: list<mixed>|null,
 *     avatar?: string|null,
 *     business_name?: string|null,
 *     can_post_listing?: bool,
 *     created?: string,
 *     email: string,
 *     first_name?: string|null,
 *     group?: list<Group>,
 *     last_name?: string,
 *     locale?: string|null,
 *     note?: int,
 *     phone_country_number?: string|null,
 *     phone_number?: string|null,
 *     profile_url?: string,
 *     public_name?: string,
 *     status?: 'enabled'|'disabled',
 *     store_id?: int|null,
 *     review_count?: int,
 *     timezone?: string,
 *     username?: string|null,
 * }
 * @phpstan-type Variant array{
 *     id?: int,
 *     object?: string,
 *     external_id?: string|null,
 *     listing_id?: int,
 *     price?: int|float|null,
 *     price_unit?: int|float|null,
 *     quantity?: int|float|null,
 *     sort_priority?: int|float|null,
 *     sku?: string|null,
 *     title: string,
 *     weight?: int|float,
 * }
 */
final class Models
{
    private function __construct()
    {
    }
}
