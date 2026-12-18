# Changelog

## 0.2.0 — 2026-12-18

Breaking changes:

- `Listing` (Partners API): the field `category_id` now optional.
- `Listing` (Partners API): the field `order_type_id` now optional.
- `Listing` (Partners API): the field `supplier_id` now optional.

The Partners API's `Listing` no longer types `category_id`, `order_type_id` and `supplier_id` as always present: the API never sent them when it returned a listing. Read `$listing['category']['id']` where you read `$listing['category_id']`. A partial update, such as `$kreezalid->partners->listings->update(4242, ['price' => 22.5])`, now passes PHPStan.

`partners->listings->get()` returns the listing: the API announced its answer as HTML, and the SDK read it as text.

## 0.1.0 — 2026-12-18

First release. Covers the Front API (60 operations), the Admin API (75 operations) and the Partners API (19 operations).
