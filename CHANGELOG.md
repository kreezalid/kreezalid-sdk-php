# Changelog

## 0.7.0 — 2026-12-23

Updated descriptions for 2 operations and 1 type.

Nothing to change in existing code.

The Partners API's `orders->update()` only takes an accepted order to `shipped`, with its tracking and your own references: any other `status`, and an order item's `status`, answer 403. Accept, decline or cancel an order in the seller's space on the marketplace. An order's `hand_delivery_code` is always `null` there, and `listings->create()` and `listings->update()` ignore the attributes the marketplace keeps for itself.

## 0.6.0 — 2026-12-22

Breaking changes:

- `Listing` (Front API): `price` of the items of `add_ons` changed from number to string.
- `Listing` (Front API): `lat` changed from number or null to string or null.
- `Listing` (Front API): `lng` changed from number or null to string or null.
- `Listing` (Front API): `price` changed from number or null to string or null.
- `Listing` (Front API): `price` of the items of `shipping_methods` changed from number to string.
- `Listing` (Front API): `step_price` of the items of `shipping_methods` changed from number to string.
- `Listing` (Front API): `lat` of `_geoloc` changed from number or null to string or null.
- `Listing` (Front API): `lng` of `_geoloc` changed from number or null to string or null.
- `ListingVariant` (Front API): `price` changed from number or null to string or null.
- `ListingVariant` (Front API): `quantity` changed from integer or null to string or null.
- `ListingVariant` (Front API): `weight` changed from number or null to string or null.
- `OrderTransaction` (Front API): `psp_id` changed from string or null to integer or null.
- `User` (Front API): `can_post_listing` now nullable.

New in `Category` (Front API): the field `is_featured`, the field `metafields` and the field `configurable_attributes`. New in `ListingVariant` (Front API): the field `barcode`, the field `inventory_policy`, the field `options`, the field `option_value_ids` and the field `available`. New in `WishlistItem` (Front API): the field `id` of `image_cover` of `listing`, the field `src` of `image_cover` of `listing`, the field `id` of `category` of `listing` and the field `url` of `category` of `listing`.

Updated descriptions for 1 operation and 3 types.

Front API listings are typed as the API sends them: a listing's `price`, `lat` and `lng` (and those of `_geoloc`), the `price` and `step_price` of its `shipping_methods`, the `price` of its `add_ons`, and the `price`, `quantity` and `weight` of its `variants` (`ListingVariant`) are strings (`'64.50'`), no longer numbers, as in the Admin API. Compute them with BCMath, or cast them with `(float)`. A listing's `price_from`, computed, stays a number. A member's `can_post_listing` may be `null` when their group does not say. A payment's `psp_id` (`OrderTransaction`) is the payment provider's numeric id, no longer typed as a string. New fields: a variant's `barcode`, `inventory_policy`, `options`, `option_value_ids` and `available`; a category's `is_featured`, `metafields` and `configurable_attributes`, sent on a few marketplaces only; the `id` and `url` of a wishlist listing's `category`, and the `id` and `src` of its `image_cover`. `auth->me()` gives the member with the same fields whether the session was opened by the API or by the marketplace's site, and `carts->list()` leaves out a cart that has no key yet.

## 0.5.0 — 2026-12-21

Breaking changes:

- `OrderItem` (Front API): `base_amount` changed from number or null to string or null.
- `OrderItem` (Front API): `qty` of the items of `variants` changed from number to string.
- `OrderItem` (Front API): `unit_weight` of the items of `variants` changed from number or null to string or null.
- `OrderItem` (Front API): `total_weight` of the items of `variants` changed from number or null to string or null.
- `OrderItem` (Front API): `unit_price` of the items of `variants` changed from number to string.
- `OrderItem` (Front API): `amount` of the items of `variants` changed from number to string.
- `OrderItemAddOn` (Front API): `qty` changed from number to string.
- `OrderItemAddOn` (Front API): `unit_price` changed from number to string.

`OrderAddOn` (Admin API): `title` never null any more. `OrderAddOn` (Admin API): `currency` never null any more. `OrderAddOn` (Partners API): `title` never null any more. `OrderAddOn` (Partners API): `currency` never null any more. `OrderItem` (Admin API): `base_amount` changed from string or number or null to string or null. `OrderItem` (Admin API): `id` of the items of `variants` never null any more. `OrderItem` (Admin API): `title` of the items of `variants` never null any more. `OrderItem` (Admin API): `qty` of the items of `variants` never null any more. `OrderItem` (Admin API): `unit_price` of the items of `variants` never null any more. `OrderItem` (Admin API): `amount` of the items of `variants` never null any more. `OrderItem` (Admin API): `currency` of the items of `variants` never null any more. `OrderItem` (Partners API): `base_amount` changed from string or number or null to string or null. `OrderItem` (Partners API): `id` of the items of `variants` never null any more. `OrderItem` (Partners API): `title` of the items of `variants` never null any more. `OrderItem` (Partners API): `qty` of the items of `variants` never null any more. `OrderItem` (Partners API): `unit_price` of the items of `variants` never null any more. `OrderItem` (Partners API): `amount` of the items of `variants` never null any more. `OrderItem` (Partners API): `currency` of the items of `variants` never null any more.

Updated descriptions for 3 types.

Front API order lines are typed as the API sends them: the `qty`, `unit_weight`, `total_weight`, `unit_price` and `amount` of an item's `variants`, and the `qty` and `unit_price` of its `add_ons` and `admin_add_ons` (`OrderItemAddOn`), are strings (`'24.95'`), no longer numbers, as in the Admin and Partners APIs. Compute them with BCMath, or cast them with `(float)`. An add-on's `amount`, computed, stays a number. An order line's `base_amount` is always a string with two decimals in the three APIs: it was a float when a coupon applied.

## 0.4.0 — 2026-12-21

Breaking changes:

- `admin.listings.listAttributes()`: `alias` of the items of `options` of the items of the result now nullable.
- `admin.listings.listOrderTypes()`: `url_token` of the items of the result now nullable.
- `AddOn` (Admin API): `description` now nullable.
- `AddOn` (Partners API): `description` now nullable.
- `AddOnInput` (Admin API): `description` now nullable.
- `Payout` (Partners API): the field `currency_code` removed.
- `Payout` (Partners API): `status` now one of not_available, success.
- `Payout` (Partners API): `requested_at` changed from string to integer or null.
- `Payout` (Partners API): `completed_at` changed from string or null to integer or null.
- `Payout` (Partners API): `arrival_date` changed from string or null to integer or null.
- `ShippingRates` (Partners API): the field `tracking_number` removed.
- `ShippingRates` (Partners API): `title` now nullable.
- `ShippingRates` (Partners API): `price` now nullable.
- `ShippingRates` (Partners API): `step_price` now nullable.
- `ShippingRates` (Partners API): `always_selected` now nullable.
- `Shippings` (Admin API): `id` now nullable.
- `Shippings` (Admin API): `amount` now nullable.
- `Shippings` (Admin API): `carrier` now nullable.
- `Shippings` (Admin API): `title` now nullable.
- `Shippings` (Admin API): `tracking_number` now nullable.
- `Shippings` (Partners API): `id` now nullable.
- `Shippings` (Partners API): `amount` now nullable.
- `Shippings` (Partners API): `carrier` now nullable.
- `Shippings` (Partners API): `title` now nullable.
- `Shippings` (Partners API): `tracking_number` now nullable.
- `Shippings` (Partners API): `tracking_url` now nullable.
- `User` (Admin API): `can_post_listing` now nullable.
- `User` (Admin API): `is_onboarding` now nullable.
- `User` (Admin API): `created_at` now nullable.
- `User` (Admin API): `group_id` now nullable.
- `User` (Admin API): `metafields` changed from a list of Metafield or null to object or null.
- `User` (Partners API): the field `created` removed.
- `User` (Partners API): the field `note` removed.
- `User` (Partners API): the field `phone_country_number` removed.
- `User` (Partners API): the field `store_id` removed.
- `User` (Partners API): `account_type` now nullable.
- `User` (Partners API): `account_type` no longer `non-profit`.
- `User` (Partners API): `address_city` now nullable.
- `User` (Partners API): `address_country` now nullable.
- `User` (Partners API): `attributes` changed from a list of an untyped value or null to object or null.
- `User` (Partners API): `can_post_listing` now nullable.
- `User` (Partners API): the field `email` now optional.
- `User` (Partners API): `group` changed from a list of Group to Group.
- `User` (Partners API): `last_name` now nullable.
- `User` (Partners API): `profile_url` now nullable.
- `User` (Partners API): `review_count` now nullable.
- `User` (Partners API): `timezone` now nullable.
- `VariantInput` (Partners API): `price_unit` changed from number or null to integer or null.
- `Collection` (Admin API): `created_at` now nullable.
- `Collection` (Admin API): `updated_at` now nullable.
- `Group` (Admin API): `id` now nullable.
- `Group` (Admin API): `name` now nullable.
- `Group` (Admin API): `alias` now nullable.
- `Group` (Partners API): `id` now nullable.
- `Group` (Partners API): `name` now nullable.
- `Group` (Partners API): `alias` now nullable.
- `Listing` (Admin API): `carrier_alias` of the items of `shipping_methods` now nullable.
- `Listing` (Admin API): `price` of the items of `shipping_methods` now nullable.
- `Listing` (Admin API): `sort_priority` of the items of `shipping_methods` now nullable.
- `Listing` (Admin API): `step_price` of the items of `shipping_methods` now nullable.
- `Listing` (Partners API): `category` changed from Category to object or null.
- `Listing` (Partners API): `date_online` now nullable.
- `Listing` (Partners API): `medias` changed from string to a list of object or null.
- `Listing` (Partners API): `price_unit` changed from integer or null to string or null.
- `Listing` (Partners API): `shipping_methods` now nullable.
- `Listing` (Partners API): `carrier_alias` of the items of `shipping_methods` now nullable.
- `Listing` (Partners API): `price` of the items of `shipping_methods` now nullable.
- `Listing` (Partners API): `sort_priority` of the items of `shipping_methods` now nullable.
- `Listing` (Partners API): `step_price` of the items of `shipping_methods` now nullable.
- `Listing` (Partners API): `supplier` now nullable.
- `Listing` (Partners API): `variants` changed from Variant to a list of Variant or null.
- `ListingInput` (Partners API): `category` changed from Category to object or null.
- `ListingInput` (Partners API): `medias` changed from string to a list of object or null.
- `ListingInput` (Partners API): `price_unit` changed from integer or null to string or null.
- `ListingInput` (Partners API): `variants` changed from VariantInput to a list of VariantInput or null.
- `Order` (Admin API): `supplier` changed from User to User or integer.
- `Order` (Admin API): `customer` changed from User to User or integer.
- `Order` (Admin API): `customer_url` now nullable.
- `Order` (Admin API): `supplier_url` now nullable.
- `Order` (Admin API): `metafields` changed from a list of Metafield or null to object or null.
- `Order` (Admin API): `fulfillment_status` now nullable.
- `Order` (Partners API): `refusal_reason` now nullable.
- `Order` (Partners API): `supplier` changed from User to User or integer.
- `Order` (Partners API): `customer` changed from User to User or integer.
- `Order` (Partners API): `checkout_message` now nullable.
- `Order` (Partners API): `customer_url` now nullable.
- `Order` (Partners API): `supplier_url` now nullable.
- `Order` (Partners API): `checkout_at` changed from string to integer or null.
- `Order` (Partners API): `fulfillment_status` now nullable.
- `OrderItem` (Admin API): `add_ons` now nullable.
- `OrderItem` (Admin API): `amount` now nullable.
- `OrderItem` (Admin API): `options` now nullable.
- `OrderItem` (Admin API): `downloadable_assets` now nullable.
- `OrderItem` (Admin API): `listing` now nullable.
- `OrderItem` (Admin API): `listing_id` now nullable.
- `OrderItem` (Admin API): `listing_image` now nullable.
- `OrderItem` (Admin API): `listing_sku` now nullable.
- `OrderItem` (Admin API): `listing_title` now nullable.
- `OrderItem` (Admin API): `listing_unit_price` now nullable.
- `OrderItem` (Admin API): `listing_weight` now nullable.
- `OrderItem` (Admin API): `token` now nullable.
- `OrderItem` (Admin API): `properties` changed from a list of an untyped value to object or null.
- `OrderItem` (Partners API): the field `configurable_options` removed.
- `OrderItem` (Partners API): `add_ons` now nullable.
- `OrderItem` (Partners API): `amount` now nullable.
- `OrderItem` (Partners API): `downloadable_assets` now nullable.
- `OrderItem` (Partners API): `listing` now nullable.
- `OrderItem` (Partners API): `listing_id` now nullable.
- `OrderItem` (Partners API): `listing_image` now nullable.
- `OrderItem` (Partners API): `listing_sku` now nullable.
- `OrderItem` (Partners API): `listing_title` now nullable.
- `OrderItem` (Partners API): `listing_unit_price` now nullable.
- `OrderItem` (Partners API): `listing_weight` now nullable.
- `OrderItem` (Partners API): `token` now nullable.
- `OrderItem` (Partners API): `properties` changed from a list of an untyped value to object or null.

New types: `AddOnInput` and `OrderAddOn` in the Partners API and `OrderAddOn` in the Admin API.

New in `Payout` (Partners API): the field `amount_with_currency`. New in `ShippingRates` (Partners API): the field `object`, the field `description`, the field `details_in_cart`, the field `is_online`, the field `pickup_delivery`, the field `shipping_fees_paid_out_to_supplier`, the field `apply_to_all_countries`, the field `restricted_countries`, the field `carrier_alias`, the field `tracking_number_pattern`, the field `sort_priority` and the field `external_id`. New in `Shippings` (Partners API): the field `pickup_details` and the field `pickup_id`. New in `User` (Admin API): the field `key`. New in `User` (Partners API): `non_profit`, `soletrader` in `account_type`, the field `birthday`, the field `is_onboarding`, the field `company`, the field `created_at`, the field `group_id`, the field `key`, the field `lang`, the field `listing_count`, the field `listing_count_any_status`, the field `metafields`, the field `nationality`, the field `average_rating`, the field `phone_country_code`, `unknown` in `status` and the field `identity_status`. New in `Variant` (Admin API): the field `barcode`, the field `inventory_policy`, the field `options`, the field `option_value_ids` and the field `available`. New in `Variant` (Partners API): the field `cover_id`, the field `barcode`, the field `inventory_policy`, the field `options`, the field `option_value_ids` and the field `available`. New in `VariantInput` (Admin API): the field `barcode`, the field `inventory_policy`, the field `options`, the field `option_value_ids` and the field `available`. New in `VariantInput` (Partners API): the field `cover_id`, the field `barcode`, the field `inventory_policy`, the field `options`, the field `option_value_ids` and the field `available`. New in `Listing` (Admin API): the field `object` of the items of `shipping_methods`, the field `is_hand_delivery` of the items of `shipping_methods`, the field `logistic_category_id` of the items of `shipping_methods`, the field `audience`, the field `cancellation_policy`, the field `has_variants`, the field `media_videos`, the field `options`, the field `owner_hidden`, the field `price_from`, the field `properties`, the field `public_price`, the field `store`, the field `impact` and the field `valid_until`. New in `Listing` (Partners API): the field `object` of the items of `shipping_methods`, the field `is_hand_delivery` of the items of `shipping_methods`, the field `logistic_category_id` of the items of `shipping_methods`, the field `add_ons`, the field `address`, the field `audience`, the field `cancellation_policy`, the field `formatted_price`, the field `has_variants`, the field `logistic_category`, the field `media_videos`, the field `metafields`, the field `next_date`, the field `options`, the field `order_type`, the field `original_price`, the field `owner`, the field `owner_hidden`, the field `price_from`, the field `properties`, the field `public_price`, the field `settings`, the field `sku`, the field `user`, the field `weight_unit`, the field `store`, the field `impact` and the field `valid_until`. New in `ListingInput` (Admin API): the field `object` of the items of `shipping_methods`, the field `is_hand_delivery` of the items of `shipping_methods`, the field `logistic_category_id` of the items of `shipping_methods`, the field `audience`, the field `cancellation_policy`, the field `has_variants`, the field `media_videos`, the field `options`, the field `owner_hidden`, the field `price_from`, the field `properties`, the field `public_price`, the field `store`, the field `impact` and the field `valid_until`. New in `ListingInput` (Partners API): the field `object` of the items of `shipping_methods`, the field `is_hand_delivery` of the items of `shipping_methods`, the field `logistic_category_id` of the items of `shipping_methods`, the field `add_ons`, the field `address`, the field `audience`, the field `cancellation_policy`, the field `formatted_price`, the field `has_variants`, the field `logistic_category`, the field `media_videos`, the field `metafields`, the field `next_date`, the field `options`, the field `order_type`, the field `original_price`, the field `owner`, the field `owner_hidden`, the field `price_from`, the field `properties`, the field `public_price`, the field `settings`, the field `sku`, the field `user`, the field `weight_unit`, the field `store`, the field `impact` and the field `valid_until`. New in `Order` (Admin API): the field `cancellation`. New in `Order` (Partners API): the field `net_supplier_amount`, the field `original_checkout_amount`, the field `has_declined_items`, the field `hand_delivery_code`, the field `requires_shipping`, the field `psp_capture_funds_at_checkout`, the field `billing_address`, the field `metafields`, the field `store`, `` in `shipping_fees_destination` and the field `cancellation`. New in `OrderItem` (Admin API): the field `admin_add_ons`, the field `base_amount`, the field `coupon_type`, the field `variants`, the field `start_datetime`, the field `start_datetime_format`, the field `end_datetime` and the field `end_datetime_format`. New in `OrderItem` (Partners API): the field `admin_add_ons`, the field `base_amount`, the field `coupon_type`, the field `options`, the field `variants`, the field `status`, the field `refusal_reason`, the field `start_datetime`, the field `start_datetime_format`, the field `end_datetime` and the field `end_datetime_format`.

`Variant` (Partners API): `price_unit` changed from number or null to integer or null. `CollectionInput` (Admin API): `created_at` now nullable. `CollectionInput` (Admin API): `updated_at` now nullable. `Listing` (Partners API): `date_online` format now free. `ListingInput` (Admin API): `carrier_alias` of the items of `shipping_methods` now nullable. `ListingInput` (Admin API): `price` of the items of `shipping_methods` now nullable. `ListingInput` (Admin API): `sort_priority` of the items of `shipping_methods` now nullable. `ListingInput` (Admin API): `step_price` of the items of `shipping_methods` now nullable. `ListingInput` (Partners API): `date_online` now nullable. `ListingInput` (Partners API): `date_online` format now free. `ListingInput` (Partners API): `shipping_methods` now nullable. `ListingInput` (Partners API): `carrier_alias` of the items of `shipping_methods` now nullable. `ListingInput` (Partners API): `price` of the items of `shipping_methods` now nullable. `ListingInput` (Partners API): `sort_priority` of the items of `shipping_methods` now nullable. `ListingInput` (Partners API): `step_price` of the items of `shipping_methods` now nullable. `ListingInput` (Partners API): `supplier` now nullable. `Order` (Partners API): `status` now one of draft, pending, new, accepted, service_provided, shipped, customer_confirmed, supplier_confirmed, declined, completed, failed, canceled. `OrderItem` (Admin API): the items of `add_ons` changed from an untyped value to OrderAddOn. `OrderItem` (Admin API): the items of `options` changed from an untyped value to object. `OrderItem` (Admin API): the items of `downloadable_assets` changed from an untyped value to object. `OrderItem` (Partners API): the items of `add_ons` changed from an untyped value to OrderAddOn. `OrderItem` (Partners API): the items of `downloadable_assets` changed from an untyped value to object.

Updated descriptions for 1 operation and 21 types.

Admin and Partners responses are typed field by field as the APIs send them. Fields the APIs send as `null` are now typed as nullable: an order line's `listing`, `listing_id`, `listing_title`, `amount`, `options` and `add_ons`, an order's `fulfillment_status`, `customer_url` and `supplier_url`, a shipping's `id`, `title`, `carrier` and `tracking_number`, a member's `group_id`, `created_at` and the `id`, `name` and `alias` of their `group`, a collection's dates, and more. Check them before use, for example `$item['listing']['title'] ?? null`. An order's `customer` and `supplier` are a `User`, or the member's id alone once the account is deleted: test `is_array($order['customer'])`. `metafields` of an order and of a member are arrays grouped by namespace (`$order['metafields']['erp']['reference']`), no longer an array. An order line's `properties` is an array keyed by name.

The Partners API's types are those of the Admin API: a listing's `variants` is a list, its `medias` a list of images, its `category` an array with `id`, `title` and `slug`, its `price_unit` a string; an order's `checkout_at` and a payout's dates are Unix timestamps; a member's `account_type` is `non_profit`, not `non-profit`. Fields it never sent are gone: a member's `note`, `created`, `phone_country_number` and `store_id`, a payout's `currency_code`, an order line's `configurable_options` (read `options`), a shipping rate's `tracking_number`.

New fields: a member's `key`; a listing's `options`, `price_from`, `has_variants`, `media_videos`, `audience`, `owner_hidden`, `cancellation_policy`, `properties`, `public_price`; an order's `cancellation`; an order line's `variants`, `admin_add_ons`, `base_amount`, `coupon_type` and booking dates; a variant's `barcode` and `inventory_policy`. `User`, `Variant`, `AddOn`, `Payout`, `Shippings` and `ShippingRates` are the same types in the Admin and Partners APIs, still importable under their names from both `Models` classes.

## 0.3.0 — 2026-12-21

Breaking changes:

- `AddOn` (Admin API): `price` changed from number to string.
- `AddOn` (Partners API): `price` changed from number to string.
- `Collection` (Admin API): `sitemap_priority` changed from number to string.
- `CollectionModel` (Admin API): `sitemap_priority` changed from number to string.
- `Listing` (Admin API): `lat` changed from number to string.
- `Listing` (Admin API): `lng` changed from number to string.
- `Listing` (Admin API): `original_price` changed from number to string.
- `Listing` (Admin API): `price` changed from number to string.
- `Listing` (Admin API): `price` of the items of `shipping_methods` changed from number to string.
- `Listing` (Admin API): `step_price` of the items of `shipping_methods` changed from number to string.
- `Listing` (Admin API): `weight` changed from number to string.
- `Listing` (Partners API): `lat` changed from number to string.
- `Listing` (Partners API): `lng` changed from number to string.
- `Listing` (Partners API): `price` changed from number to string.
- `Listing` (Partners API): `quantity` changed from integer to number.
- `Listing` (Partners API): `price` of the items of `shipping_methods` changed from number to string.
- `Listing` (Partners API): `step_price` of the items of `shipping_methods` changed from number to string.
- `Listing` (Partners API): `weight` changed from number to string.
- `Order` (Admin API): `amount` changed from number to string.
- `Order` (Admin API): `original_checkout_amount` changed from number to string.
- `Order` (Partners API): `amount` changed from number to string.
- `Order` (Partners API): `amount_with_currency` changed from number to string.
- `OrderItem` (Admin API): `amount` changed from number to string.
- `OrderItem` (Admin API): `listing_unit_price` changed from number to string.
- `OrderItem` (Admin API): `custom_unit_price` changed from number to string.
- `OrderItem` (Admin API): `listing_weight` changed from number to string.
- `OrderItem` (Partners API): `amount` changed from number to string.
- `OrderItem` (Partners API): `listing_unit_price` changed from number to string.
- `OrderItem` (Partners API): `custom_unit_price` changed from number to string.
- `OrderItem` (Partners API): `listing_weight` changed from number to string.
- `PaymentGateway` (Admin API): `min_transaction_size` changed from number to string.
- `PaymentGateway` (Admin API): `max_transaction_size` changed from number to string.
- `Payout` (Admin API): `amount` changed from number to string.
- `Payout` (Partners API): `amount` changed from number to string.
- `ShippingRates` (Admin API): `price` changed from number to string.
- `ShippingRates` (Admin API): `step_price` changed from number to string.
- `ShippingRates` (Partners API): `price` changed from number to string.
- `ShippingRates` (Partners API): `step_price` changed from number to string.
- `Shippings` (Admin API): `amount` changed from number to string.
- `Shippings` (Partners API): `amount` changed from number to string.
- `SmartFees` (Partners API): `fee_amount` changed from number to string.
- `Variant` (Admin API): `price` changed from number to string.
- `Variant` (Admin API): `quantity` changed from number to string.
- `Variant` (Admin API): `weight` changed from number to string.
- `Variant` (Partners API): `price` changed from number to string.
- `Variant` (Partners API): `quantity` changed from number to string.
- `Variant` (Partners API): `weight` changed from number to string.

New types: `AddOnInput`, `CollectionInput`, `CollectionModelInput`, `CollectionModelMemberInput`, `ListingInput` and `VariantInput` in the Admin API and `ListingInput`, `StoreInput` and `VariantInput` in the Partners API.

`admin.collectionModels.create()`: the body changed from CollectionModel to CollectionModelInput, which takes a number for each decimal as well. `admin.collectionModels.update()`: the body changed from CollectionModel to CollectionModelInput, which takes a number for each decimal as well. `admin.collections.update()`: the body changed from Collection to CollectionInput, which takes a number for each decimal as well. `admin.listings.bulkCreate()`: the items of the body changed from Listing to ListingInput, which takes a number for each decimal as well. `admin.listings.create()`: the body changed from Listing to ListingInput, which takes a number for each decimal as well. `admin.listings.update()`: the body changed from Listing to ListingInput, which takes a number for each decimal as well. `admin.variants.update()`: the body changed from Variant to VariantInput, which takes a number for each decimal as well. `partners.listings.bulkCreate()`: the items of the body changed from Listing to ListingInput, which takes a number for each decimal as well. `partners.listings.create()`: the body changed from Listing to ListingInput, which takes a number for each decimal as well. `partners.listings.update()`: the body changed from Listing to ListingInput, which takes a number for each decimal as well. `partners.stores.create()`: the body changed from Store to StoreInput, which takes a number for each decimal as well. `partners.stores.update()`: the body changed from Store to StoreInput, which takes a number for each decimal as well.

Updated descriptions for 11 types.

Admin and Partners prices, amounts, weights and coordinates are typed as the strings the APIs send (`'129.90'`), no longer as numbers: `$order['amount']`, `$listing['price']`, `$variant['quantity']`, a shipping rate's `price` and the like. Compare and compute them with BCMath (`bcadd()`, `bccomp()`) to avoid rounding, or cast them with `(float)`. A computed amount, such as an order's `net_supplier_amount`, stays a number. A request takes them as a string or a number alike: request bodies are typed by shapes of their own, such as `ListingInput` and `VariantInput`, so `$kreezalid->admin->listings->create(['price' => 480, ...])` keeps passing PHPStan.

The Partners API's `amount_with_currency` of an order and `fee_amount` of a fee are typed as strings, and a listing's `quantity` as a float, which it may be.

## 0.2.0 — 2026-12-18

Breaking changes:

- `Listing` (Partners API): the field `category_id` now optional.
- `Listing` (Partners API): the field `order_type_id` now optional.
- `Listing` (Partners API): the field `supplier_id` now optional.

The Partners API's `Listing` no longer types `category_id`, `order_type_id` and `supplier_id` as always present: the API never sent them when it returned a listing. Read `$listing['category']['id']` where you read `$listing['category_id']`. A partial update, such as `$kreezalid->partners->listings->update(4242, ['price' => 22.5])`, now passes PHPStan.

`partners->listings->get()` returns the listing: the API announced its answer as HTML, and the SDK read it as text.

## 0.1.0 — 2026-12-18

First release. Covers the Front API (60 operations), the Admin API (75 operations) and the Partners API (19 operations).
