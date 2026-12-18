<?php

declare(strict_types=1);

namespace Kreezalid\Tests;

use Kreezalid\AdminClient;
use Kreezalid\Exception\KreezalidException;
use Kreezalid\Exception\NotFoundException;
use Kreezalid\Kreezalid;
use Kreezalid\PartnersClient;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;

final class ClientsTest extends TestCase
{
    private static function admin(FakeApi $api): AdminClient
    {
        return new AdminClient(FakeApi::BASE_URL, 'key', 'sécret', httpClient: $api, requestFactory: $api->factory, streamFactory: $api->factory);
    }

    /**
     * @param list<array{id: int}> $orders
     */
    private static function pageOf(array $orders, int $number, bool $nextPage): ResponseInterface
    {
        return FakeApi::json(200, ['orders' => $orders, 'pagination' => ['currentPage' => $number, 'nextPage' => $nextPage]]);
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function queryOf(FakeApi $api, int $index): array
    {
        parse_str($api->requests[$index]->getUri()->getQuery(), $query);

        return $query;
    }

    public function testKeyAndSecretGoAsBasicCredentials(): void
    {
        $api = new FakeApi(FakeApi::json(200, ['order' => ['id' => 12]]));

        self::assertSame(12, self::admin($api)->orders->get(12)['id'] ?? null);

        $request = $api->last();
        self::assertSame(FakeApi::BASE_URL . '/api/v1/orders/12', (string) $request->getUri());
        self::assertSame('Basic ' . base64_encode('key:sécret'), $request->getHeaderLine('Authorization'));
    }

    public function testPathParametersAreEncoded(): void
    {
        $api = new FakeApi(FakeApi::json(200, ['success' => true]));
        self::admin($api)->collectionModels->delete('a/b c');

        self::assertSame('/api/v1/collection-models/a%2Fb%20c', $api->last()->getUri()->getPath());
    }

    public function testIterateReadsEveryPageOnce(): void
    {
        $api = new FakeApi(
            self::pageOf([['id' => 3], ['id' => 2]], 1, true),
            // An order added meanwhile pushed order 2 onto the second page.
            self::pageOf([['id' => 2], ['id' => 1]], 2, false),
        );

        $ids = [];
        foreach (self::admin($api)->orders->iterate(['status' => 'accepted']) as $order) {
            $ids[] = $order['id'] ?? null;
        }

        self::assertSame([3, 2, 1], $ids);
        self::assertSame(['status' => 'accepted', 'limit' => '100', 'page' => '1'], self::queryOf($api, 0));
        self::assertSame('2', self::queryOf($api, 1)['page']);
    }

    public function testIterateSendsNothingBeforeTheFirstItemIsAskedFor(): void
    {
        $api = new FakeApi();
        self::admin($api)->orders->iterate();

        self::assertSame([], $api->requests);
    }

    public function testIterateStopsOnAPageGoneMeanwhile(): void
    {
        $api = new FakeApi(self::pageOf([['id' => 1]], 1, true), FakeApi::json(404, ['message' => 'Not found']));

        self::assertCount(1, iterator_to_array(self::admin($api)->orders->iterate(), false));
    }

    public function testIterateThrowsWhenTheApiIgnoresThePage(): void
    {
        $api = new FakeApi(self::pageOf([['id' => 1]], 1, true), self::pageOf([['id' => 2]], 1, true));
        try {
            iterator_to_array(self::admin($api)->orders->iterate(), false);
            self::fail('No exception.');
        } catch (KreezalidException $exception) {
            self::assertSame('unexpected_response', $exception->getErrorCode());
        }
    }

    public function testAFirstPageNotFoundIsThrown(): void
    {
        $api = new FakeApi(FakeApi::json(404, ['message' => 'Not found']));
        $this->expectException(NotFoundException::class);
        iterator_to_array(self::admin($api)->orders->iterate(), false);
    }

    public function testAPageWithItsPagination(): void
    {
        $api = new FakeApi(self::pageOf([['id' => 1]], 1, false));
        $page = self::admin($api)->orders->list(['limit' => 5]);

        self::assertSame([['id' => 1]], $page->data);
        self::assertFalse($page->hasMore);
        self::assertSame(1, $page->pagination['currentPage'] ?? null);
    }

    public function testRequestForAnOperationNotCovered(): void
    {
        $api = new FakeApi(FakeApi::json(200, ['stores' => []]));
        $partners = new PartnersClient(FakeApi::BASE_URL, 'k', 's', httpClient: $api, requestFactory: $api->factory, streamFactory: $api->factory);

        self::assertSame(['stores' => []], $partners->request('POST', '/stores/search', query: ['q' => 'laine'], body: ['page' => 1]));
        self::assertSame(FakeApi::BASE_URL . '/api/partners/v1/stores/search?q=laine', (string) $api->last()->getUri());
        self::assertSame(['page' => 1], FakeApi::bodyOf($api->last()));
    }

    public function testAMissingNamespaceSaysWhatItNeeds(): void
    {
        $api = new FakeApi();
        $kreezalid = new Kreezalid(FakeApi::BASE_URL, httpClient: $api, requestFactory: $api->factory, streamFactory: $api->factory);

        self::assertFalse(isset($kreezalid->admin));
        $this->expectExceptionMessage("admin: ['key' => …, 'secret' => …]");
        $kreezalid->admin->orders->list();
    }

    public function testOneHttpClientForTheThreeApis(): void
    {
        $api = new FakeApi(FakeApi::json(200, ['categories' => []]), FakeApi::json(200, ['order' => ['id' => 1]]), FakeApi::json(200, ['store' => ['id' => 2]]));
        $kreezalid = new Kreezalid(
            FakeApi::BASE_URL,
            admin: ['key' => 'k', 'secret' => 's'],
            partners: ['key' => 'k', 'secret' => 's'],
            httpClient: $api,
        );

        $kreezalid->front->categories->list();
        $kreezalid->admin->orders->get(1);
        $kreezalid->partners->stores->get(2);

        self::assertSame(
            ['/front_api/v1/categories', '/api/v1/orders/1', '/api/partners/v1/stores/2'],
            array_map(static fn ($request): string => $request->getUri()->getPath(), $api->requests),
        );
    }

    public function testWithoutAClientTheSdkBuildsOne(): void
    {
        $kreezalid = new Kreezalid('https://good-karma.mykreezalid.com/');
        self::assertInstanceOf(\Kreezalid\FrontClient::class, $kreezalid->front);
    }

    public function testAnAddressWithoutSchemeIsRefused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Kreezalid('good-karma.mykreezalid.com');
    }

    public function testAnAddressThatAlreadyNamesTheApi(): void
    {
        $api = new FakeApi(FakeApi::json(200, ['order' => ['id' => 1]]));
        (new AdminClient(FakeApi::BASE_URL . '/api/v1/', 'k', 's', httpClient: $api))->orders->get(1);

        self::assertSame('/api/v1/orders/1', $api->last()->getUri()->getPath());
    }

    public function testAKeyWithoutSecretIsRefused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new AdminClient(FakeApi::BASE_URL, 'key', '');
    }
}
