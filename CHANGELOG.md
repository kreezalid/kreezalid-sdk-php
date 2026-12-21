# Changelog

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
