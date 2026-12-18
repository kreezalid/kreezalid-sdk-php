<img src="https://raw.githubusercontent.com/kreezalid/kreezalid-sdk-php/main/.github/kreezalid-logo.png" alt="Kreezalid" width="340">

# Kreezalid SDK for PHP

PHP client for the Kreezalid Front, Admin and Partners APIs, for developers who connect an ERP, a PIM or a back office to a Kreezalid marketplace. Runs on PHP 8.1 or later, over any PSR-18 HTTP client.

## Install

```sh
composer require kreezalid/sdk
```

The SDK sends its requests through a PSR-18 HTTP client. If your project has none, add Guzzle: `composer require guzzlehttp/guzzle`.

## First call

Export the accepted orders of a marketplace through the Admin API:

```php
<?php

require __DIR__ . '/vendor/autoload.php';

use Kreezalid\Kreezalid;

$kreezalid = new Kreezalid(
    'https://goodkarma.mykreezalid.com',
    admin: [
        'key' => (string) getenv('KREEZALID_ADMIN_KEY'),
        'secret' => (string) getenv('KREEZALID_ADMIN_SECRET'),
    ],
);

foreach ($kreezalid->admin->orders->iterate(['status' => 'accepted']) as $order) {
    echo $order['order_number'] ?? '', ' ', $order['status'] ?? '', ' ', $order['amount'] ?? '', ' ', $order['currency'] ?? '', PHP_EOL;
}
// 24066NK41YSO accepted 55.00 EUR
// 2406AVHQD88B accepted 55.00 EUR
```

`iterate()` reads every page, 100 orders at a time, and hands over each order once.

## The three APIs

One client, one namespace per API, over one HTTP client.

| Namespace | Acts as | Credentials |
|-----------|---------|-------------|
| `front` | A member of the marketplace, buyer or seller | Email and password, exchanged for an access token |
| `admin` | The marketplace | An administrator's API key and secret: `admin: ['key' => …, 'secret' => …]` |
| `partners` | One seller, to connect an ERP or a PIM | The API key and secret of the seller's account: `partners: ['key' => …, 'secret' => …]` |

```php
$kreezalid = new Kreezalid(
    'https://goodkarma.mykreezalid.com',
    partners: [
        'key' => (string) getenv('KREEZALID_SELLER_KEY'),
        'secret' => (string) getenv('KREEZALID_SELLER_SECRET'),
    ],
);

$listing = $kreezalid->partners->listings->get(4242);
```

`FrontClient`, `AdminClient` and `PartnersClient` work alone too, with the same options. A marketplace with its own domain is called on that domain.

## Models

Responses are the JSON the API sends, decoded into arrays, and typed with PHPStan array shapes: `$order['status']` is checked by PHPStan or Psalm and completed by PhpStorm, and nothing is converted on the way. A field the API leaves out is simply absent: read optional fields with `??`.

Each API describes its resources in its own way, so a model belongs to its API: the `Listing` of the Front, Admin and Partners APIs are three types, as are `Order`, `User` and the variants: `ListingVariant` in the Front API, `Variant` in the Admin and Partners APIs. Models the APIs write identically, such as `Pagination`, are shared. To type your own code, import a model from the `Models` class of its API:

```php
/**
 * @phpstan-import-type Order from \Kreezalid\Generated\Admin\Models
 */
final class OrderExport
{
    /** @param Order $order */
    public function line(array $order): string
    {
        return ($order['order_number'] ?? '') . ';' . ($order['status'] ?? '');
    }
}
```

Amounts come as strings, as the API sends them (`"55.00"`): calculate with them as decimals, not floats.

Arguments follow the API: path parameters come first, by position (`$kreezalid->admin->orders->get(12)`); then the request body, one array sent as it is; then the query, one array keyed by the API's parameter names (`['status' => 'accepted', 'limit' => 50]`). A key left out of the body is not sent; a key set to `null` sends `null`.

## Front API sessions

```php
$kreezalid->front->auth->login([
    'email' => 'claire.martin@example.com',
    'password' => (string) getenv('KREEZALID_MEMBER_PASSWORD'),
]);
$me = $kreezalid->front->auth->me();
echo $me['user']['email'] ?? '', PHP_EOL;
```

A sign-in gives an access token, valid for one hour, and a refresh token. The client keeps both in memory. When the API refuses the access token, the client renews it with the refresh token, once, and sends the call again. When the refresh token is refused too, the call throws `AuthenticationException`, the tokens are cleared and `onSessionExpired` runs.

To keep a member signed in from one page to the next, pass `tokenStore`: any object that implements `Kreezalid\TokenStore` (`get()`, `set($value)`, `clear()`), backed by the PHP session or a cache. It stores one string, the same one the TypeScript and Python SDKs write.

A storefront rendered on a server passes `storefrontKey`, `serverSecret` and `visitorIp`: rate limits and failed sign-ins are then counted per visitor. Take the visitor's address from your server, not from a header the visitor writes.

## HTTP client

Without `httpClient`, the SDK builds Symfony's HTTP client or Guzzle, whichever your project has, with a 30-second timeout (`timeout:`) and without following redirects, which would carry the credentials to another address. Any other PSR-18 client found by `php-http/discovery` is used as it is.

A client you pass keeps its own settings, timeout included:

```php
$kreezalid = new Kreezalid(
    'https://goodkarma.mykreezalid.com',
    admin: ['key' => (string) getenv('KREEZALID_ADMIN_KEY'), 'secret' => (string) getenv('KREEZALID_ADMIN_SECRET')],
    httpClient: new \GuzzleHttp\Client(['timeout' => 10, 'allow_redirects' => false]),
);
```

With a client that does not write PSR-7 requests itself, also pass `requestFactory` and `streamFactory` (PSR-17), or install `nyholm/psr7`.

## Pagination

`list()` reads one page. `iterate()` reads them all, one request per page as you go, and hands over each item once:

```php
$page = $kreezalid->admin->listings->list(['limit' => 50]);
echo count($page->data), ' ', $page->hasMore ? 'more' : 'last', PHP_EOL;

foreach ($kreezalid->admin->listings->iterate() as $listing) {
    echo $listing['id'] ?? '', ' ', $listing['title'] ?? '', PHP_EOL;
}
```

## Errors

A call the API refuses throws a subclass of `Kreezalid\Exception\KreezalidException`, with `getStatus()`, a stable `getErrorCode()` to test in your code, and `getMessage()`, written for a person.

| Class | Status | Extra |
|-------|--------|-------|
| `ValidationException` | 422 | `getFields()`: the message of each refused field; `getErrors()`: each field with its code |
| `AuthenticationException` | 401 | — |
| `ForbiddenException` | 403 | — |
| `NotFoundException` | 404 | — |
| `RateLimitException` | 429 | `getRetryAfter()`, in seconds |
| `ApiException` | other | — |
| `NetworkException` | 0 | No response: network error or timeout |

```php
use Kreezalid\Exception\ValidationException;

try {
    $kreezalid->admin->listings->update(4242, ['attributes' => ['condition' => 'Like new']]);
} catch (ValidationException $exception) {
    foreach ($exception->getFields() as $field => $message) {
        echo $field, ': ', $message, PHP_EOL;
    }
}
```

A 429 or a 503 is tried again twice, after the `Retry-After` the API sends, up to 60 seconds; a longer wait throws at once. Other requests are never sent twice, so a failed `POST` does not create two orders.

Some writes of the Admin and Partners APIs answer `200` with `['success' => false, 'message' => '…']` when they refuse a change. The SDK returns that body as it is, without throwing: read `success` after those calls.

## Endpoints not wrapped yet

```php
$categories = $kreezalid->front->request('GET', '/categories', query: ['locale' => 'fr']);
```

## How the SDK follows the API

The models and operations are generated from the OpenAPI specifications of the three APIs. Authentication, retries, pagination and errors are written by hand. A new version is released after each platform release that changes an API, never before, so a version does not call an operation the API does not have yet.

Before 1.0.0, an added operation, field or model is a patch version, which `^0.1.0` installs. A change that breaks existing code is a minor version, chosen by the team, and the [CHANGELOG](https://github.com/kreezalid/kreezalid-sdk-php/blob/main/CHANGELOG.md) says what to change in your code. From 1.0.0 on, additions are minor versions and breaking changes major ones.

## Documentation

- [Front API](https://developers.kreezalid.com/apis/front-api/), [Admin API](https://developers.kreezalid.com/apis/admin-api/), [Partners API](https://developers.kreezalid.com/apis/partners-api/)

## Contributing

Issues and pull requests are welcome. The SDK is generated in Kreezalid's main repository and mirrored here: a fix to a generated file goes into the generator, and the team carries a merged pull request over, with you as its author.

## License

MIT. See [LICENSE](https://github.com/kreezalid/kreezalid-sdk-php/blob/main/LICENSE).
