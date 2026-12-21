# Changelog

## Unreleased

Admin and Partners prices, amounts, weights and coordinates are typed as the strings the APIs send (`'129.90'`), no longer as numbers: `$order['amount']`, `$listing['price']`, `$variant['quantity']`, a shipping rate's `price` and the like. Compare and compute them with BCMath (`bcadd()`, `bccomp()`) to avoid rounding, or cast them with `(float)`. A computed amount, such as an order's `net_supplier_amount`, stays a number. A request takes them as a string or a number alike: request bodies are typed by shapes of their own, such as `ListingInput` and `VariantInput`, so `$kreezalid->admin->listings->create(['price' => 480, ...])` keeps passing PHPStan.

The Partners API's `amount_with_currency` of an order and `fee_amount` of a fee are typed as strings, and a listing's `quantity` as a float, which it may be.

The Partners API's `Listing` no longer types `category_id`, `order_type_id` and `supplier_id` as always present: the API never sent them when it returned a listing. Read `$listing['category']['id']` where you read `$listing['category_id']`. A partial update, such as `$kreezalid->partners->listings->update(4242, ['price' => 22.5])`, now passes PHPStan.

`partners->listings->get()` returns the listing: the API announced its answer as HTML, and the SDK read it as text.
