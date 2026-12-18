# Changelog

## Unreleased

The Partners API's `Listing` no longer types `category_id`, `order_type_id` and `supplier_id` as always present: the API never sent them when it returned a listing. Read `$listing['category']['id']` where you read `$listing['category_id']`. A partial update, such as `$kreezalid->partners->listings->update(4242, ['price' => 22.5])`, now passes PHPStan.

`partners->listings->get()` returns the listing: the API announced its answer as HTML, and the SDK read it as text.
