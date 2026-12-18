<?php

declare(strict_types=1);

namespace Kreezalid\Tests;

use Kreezalid\Core\Connection;
use Kreezalid\Core\Transport;
use Kreezalid\Exception\ApiException;
use Kreezalid\Exception\AuthenticationException;
use Kreezalid\Exception\ForbiddenException;
use Kreezalid\Exception\KreezalidException;
use Kreezalid\Exception\NetworkException;
use Kreezalid\Exception\NotFoundException;
use Kreezalid\Exception\RateLimitException;
use Kreezalid\Exception\ValidationException;
use Nyholm\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestInterface;

final class TransportTest extends TestCase
{
    /** @var list<float> */
    private array $waits = [];

    private function transport(FakeApi $api, int $maxRetries = 2): Transport
    {
        $connection = new Connection(
            $api,
            $api->factory,
            $api->factory,
            maxRetries: $maxRetries,
            sleep: function (float $seconds): void {
                $this->waits[] = $seconds;
            },
            random: static fn (): float => 0.5,
        );

        return new Transport(FakeApi::BASE_URL . '/api/v1', $connection);
    }

    public function testSendsJsonAndMarksWrites(): void
    {
        $api = new FakeApi(FakeApi::json(200, ['ok' => true]));
        $response = $this->transport($api)->send('POST', '/orders', ['locale' => 'fr'], ['status' => 'accepted', 'note' => 'Livré à Lyon']);

        $request = $api->last();
        self::assertSame(['ok' => true], $response->body);
        self::assertSame(FakeApi::BASE_URL . '/api/v1/orders?locale=fr', (string) $request->getUri());
        self::assertSame('{"status":"accepted","note":"Livré à Lyon"}', (string) $request->getBody());
        self::assertSame('application/json', $request->getHeaderLine('Content-Type'));
        self::assertSame('XMLHttpRequest', $request->getHeaderLine('X-Requested-With'));
        self::assertStringStartsWith('kreezalid-php', $request->getHeaderLine('User-Agent'));
    }

    public function testAReadIsNotMarkedAndHasNoBody(): void
    {
        $api = new FakeApi(FakeApi::json(200, []));
        $this->transport($api)->send('GET', '/orders');

        self::assertFalse($api->last()->hasHeader('X-Requested-With'));
        self::assertSame('', (string) $api->last()->getBody());
    }

    public function testAnEmptyBodyIsAnEmptyObject(): void
    {
        $api = new FakeApi(FakeApi::json(200, []));
        $this->transport($api)->send('POST', '/checkout/start', body: []);

        self::assertSame('{}', (string) $api->last()->getBody());
    }

    public function testQueryAsThePlatformReadsIt(): void
    {
        $query = Transport::queryString(['ids' => [3, 4], 'filter' => ['status' => 'published', 'price' => ['min' => 10]], 'online' => true, 'page' => null]);

        self::assertSame('ids%5B%5D=3&ids%5B%5D=4&filter%5Bstatus%5D=published&filter%5Bprice%5D%5Bmin%5D=10&online=true', $query);
    }

    public function testRetriesA429AfterRetryAfter(): void
    {
        $api = new FakeApi(FakeApi::json(429, ['error' => 'rate_limited'], ['Retry-After' => '3']), FakeApi::json(200, ['done' => 1]));

        self::assertSame(['done' => 1], $this->transport($api)->send('GET', '/orders')->body);
        self::assertSame([3.0], $this->waits);
    }

    public function testRetriesA503TwiceWithBackoffThenThrows(): void
    {
        $api = new FakeApi(FakeApi::json(503, []), FakeApi::json(503, []), FakeApi::json(503, []));
        try {
            $this->transport($api)->send('GET', '/orders');
            self::fail('No exception.');
        } catch (ApiException $exception) {
            self::assertSame(503, $exception->getStatus());
            self::assertSame('service_unavailable', $exception->getErrorCode());
        }
        self::assertSame([1.0, 2.0], $this->waits);
        self::assertCount(3, $api->requests);
    }

    public function testDoesNotWaitBeyondTheCeiling(): void
    {
        $api = new FakeApi(FakeApi::json(429, ['error' => 'rate_limited'], ['Retry-After' => '86400']));
        try {
            $this->transport($api)->send('GET', '/orders');
            self::fail('No exception.');
        } catch (RateLimitException $exception) {
            self::assertSame(86400, $exception->getRetryAfter());
        }
        self::assertSame([], $this->waits);
    }

    public function testNeverSendsAnotherRequestTwice(): void
    {
        $api = new FakeApi(FakeApi::json(500, ['message' => 'Boom']));
        try {
            $this->transport($api)->send('POST', '/orders', body: ['status' => 'accepted']);
            self::fail('No exception.');
        } catch (ApiException $exception) {
            self::assertSame('Boom', $exception->getMessage());
        }
        self::assertCount(1, $api->requests);
    }

    public function testNoRetryWhenDisabled(): void
    {
        $api = new FakeApi(FakeApi::json(429, [], ['Retry-After' => '1']));
        $this->expectException(RateLimitException::class);
        $this->transport($api, maxRetries: 0)->send('GET', '/orders');
    }

    /**
     * @return iterable<string, array{int, mixed, class-string<KreezalidException>, string}>
     */
    public static function failures(): iterable
    {
        yield 'refused token' => [401, ['error' => 'invalid_token', 'message' => 'Expired.'], AuthenticationException::class, 'invalid_token'];
        yield 'closed storefront' => [403, ['error' => 'storefront_closed', 'message' => 'Closed.'], ForbiddenException::class, 'storefront_closed'];
        yield 'admin access denied' => [403, ['success' => false, 'message' => 'Access denied'], ForbiddenException::class, 'forbidden'];
        yield 'not found' => [404, ['message' => 'Not found'], NotFoundException::class, 'not_found'];
        yield 'bad request' => [400, 'Bad', ApiException::class, 'bad_request'];
        yield 'unknown status' => [418, [], ApiException::class, 'http_418'];
    }

    /**
     * @param class-string<KreezalidException> $class
     */
    #[DataProvider('failures')]
    public function testTheExceptionFollowsTheStatus(int $status, mixed $body, string $class, string $code): void
    {
        $response = is_string($body) ? new Response($status, ['Content-Type' => 'text/plain'], $body) : FakeApi::json($status, $body);
        $api = new FakeApi($response);
        try {
            $this->transport($api)->send('GET', '/orders');
            self::fail('No exception.');
        } catch (KreezalidException $exception) {
            self::assertInstanceOf($class, $exception);
            self::assertSame($code, $exception->getErrorCode());
            self::assertSame($status, $exception->getStatus());
        }
    }

    public function testValidationReadsFrontFieldsAndAttributeValues(): void
    {
        $api = new FakeApi(FakeApi::json(422, [
            'error' => 'validation_failed',
            'message' => 'Some fields are invalid.',
            'errors' => [
                ['field' => 'title', 'code' => 'required', 'message' => 'A title is required.'],
                ['attribute' => 'color', 'value' => 'Bleu nuit', 'closest' => 'Bleu', 'message' => 'Not an option of color.'],
            ],
        ]));
        try {
            $this->transport($api)->send('POST', '/listings', body: ['title' => '']);
            self::fail('No exception.');
        } catch (ValidationException $exception) {
            self::assertSame(['title' => 'A title is required.', 'attributes.color' => 'Not an option of color.'], $exception->getFields());
            self::assertSame('Bleu', $exception->getErrors()[1]['closest'] ?? null);
            self::assertSame('invalid', $exception->getErrors()[1]['code']);
        }
    }

    public function testATimeoutIsANetworkException(): void
    {
        $api = new FakeApi(static function (RequestInterface $request): never {
            throw new class ('cURL error 28: Operation timed out after 30001 milliseconds', $request) extends \RuntimeException implements NetworkExceptionInterface {
                public function __construct(string $message, private readonly RequestInterface $request)
                {
                    parent::__construct($message);
                }

                public function getRequest(): RequestInterface
                {
                    return $this->request;
                }
            };
        });
        try {
            $this->transport($api)->send('GET', '/orders');
            self::fail('No exception.');
        } catch (NetworkException $exception) {
            self::assertSame('timeout', $exception->getErrorCode());
            self::assertSame(0, $exception->getStatus());
        }
    }

    public function testJsonAnnouncedAndBroken(): void
    {
        $api = new FakeApi(new Response(200, ['Content-Type' => 'application/json'], '{"listing": '));
        try {
            $this->transport($api)->send('GET', '/listings/7');
            self::fail('No exception.');
        } catch (KreezalidException $exception) {
            self::assertSame('unexpected_response', $exception->getErrorCode());
        }
    }

    public function testRetryAfterAsADate(): void
    {
        self::assertSame(120, Transport::parseRetryAfter('Wed, 21 Oct 2026 07:30:00 GMT', strtotime('2026-10-21 07:28:00 UTC')));
        self::assertNull(Transport::parseRetryAfter('soon'));
    }
}
