<?php

declare(strict_types=1);

namespace Kreezalid\Tests;

use Kreezalid\Exception\AuthenticationException;
use Kreezalid\Exception\NetworkException;
use Kreezalid\FrontClient;
use Kreezalid\MemoryTokenStore;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class FrontSessionTest extends TestCase
{
    private const TOKENS = ['token' => 'access-1', 'refresh_token' => 'refresh-1', 'expires_in' => 3600];

    /** @var list<AuthenticationException> */
    private array $expired = [];

    private static function refused(): ResponseInterface
    {
        return FakeApi::json(401, ['code' => 401, 'status' => 'error', 'error' => 'invalid_token', 'message' => 'Expired.']);
    }

    private function front(FakeApi $api, ?MemoryTokenStore $store = null, ?string $serverSecret = null, ?string $visitorIp = null): FrontClient
    {
        return new FrontClient(
            FakeApi::BASE_URL,
            tokenStore: $store,
            onSessionExpired: function (AuthenticationException $exception): void {
                $this->expired[] = $exception;
            },
            storefrontKey: 'sfk_' . str_repeat('a', 40),
            serverSecret: $serverSecret,
            visitorIp: $visitorIp,
            httpClient: $api,
            requestFactory: $api->factory,
            streamFactory: $api->factory,
        );
    }

    private static function stored(string $token, ?string $refresh = 'refresh-1'): MemoryTokenStore
    {
        return new MemoryTokenStore($refresh === null ? $token : json_encode(['token' => $token, 'refresh_token' => $refresh], JSON_THROW_ON_ERROR));
    }

    public function testLoginKeepsThePairAndSendsTheTokenAfter(): void
    {
        $api = new FakeApi(FakeApi::json(200, self::TOKENS), FakeApi::json(200, ['user' => ['id' => 7]]));
        $store = new MemoryTokenStore();
        $client = $this->front($api, $store);

        $client->auth->login(['email' => 'claire.martin@example.com', 'password' => 'Laine-recyclee-42']);
        $client->auth->me();

        [$login, $me] = $api->requests;
        self::assertFalse($login->hasHeader('Authorization'));
        self::assertSame(FakeApi::BASE_URL . '/front_api/v1/auth/login', (string) $login->getUri());
        self::assertSame('Bearer access-1', $me->getHeaderLine('Authorization'));
        $kept = json_decode($store->get() ?? '', true, 512, JSON_THROW_ON_ERROR);
        self::assertIsArray($kept);
        self::assertSame(['token', 'refresh_token', 'expires_at'], array_keys($kept));
        self::assertSame('access-1', $kept['token']);
        self::assertSame($kept['expires_at'], $client->sessionExpiresAt());
    }

    public function testTheStoredStringIsTheOneOfTheOtherSdks(): void
    {
        $api = new FakeApi(FakeApi::json(200, ['token' => 'a/1', 'refresh_token' => 'r/1', 'expires_in' => 60]));
        $store = new MemoryTokenStore();
        $this->front($api, $store)->auth->login(['email' => 'claire.martin@example.com', 'password' => 'Laine-recyclee-42']);

        self::assertMatchesRegularExpression('#^\{"token":"a/1","refresh_token":"r/1","expires_at":\d+\}$#', $store->get() ?? '');
    }

    public function testARefusedTokenIsRenewedOnceAndTheCallSentAgain(): void
    {
        $renewed = ['token' => 'access-2', 'refresh_token' => 'refresh-2', 'expires_in' => 3600];
        $api = new FakeApi(self::refused(), FakeApi::json(200, $renewed), FakeApi::json(200, ['user' => ['id' => 7]]));
        $store = self::stored('access-1');

        $this->front($api, $store)->auth->me();

        [$first, $refresh, $again] = $api->requests;
        self::assertSame('Bearer access-1', $first->getHeaderLine('Authorization'));
        self::assertStringEndsWith('/auth/refresh', (string) $refresh->getUri());
        self::assertSame(['refresh_token' => 'refresh-1'], FakeApi::bodyOf($refresh));
        self::assertFalse($refresh->hasHeader('Authorization'));
        self::assertSame('Bearer access-2', $again->getHeaderLine('Authorization'));
        self::assertStringContainsString('"refresh_token":"refresh-2"', $store->get() ?? '');
        self::assertSame([], $this->expired);
    }

    public function testARefusedRenewalEndsTheSession(): void
    {
        $api = new FakeApi(self::refused(), self::refused());
        $store = self::stored('access-1');

        try {
            $this->front($api, $store)->auth->me();
            self::fail('No exception.');
        } catch (AuthenticationException $exception) {
            self::assertSame('invalid_token', $exception->getErrorCode());
        }
        self::assertNull($store->get());
        self::assertCount(1, $this->expired);
    }

    public function testATokenAloneIsNeverRenewed(): void
    {
        $api = new FakeApi(self::refused());
        $store = self::stored('access-1', null);

        try {
            $this->front($api, $store)->auth->me();
            self::fail('No exception.');
        } catch (AuthenticationException) {
        }
        self::assertCount(1, $api->requests);
        self::assertNull($store->get());
        self::assertCount(1, $this->expired);
    }

    public function testANetworkFailureDuringRenewalKeepsTheSession(): void
    {
        $api = new FakeApi(self::refused(), static function (RequestInterface $request): never {
            throw new class ('Could not resolve host', $request) extends \RuntimeException implements NetworkExceptionInterface {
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
        $store = self::stored('access-1');

        $this->expectException(NetworkException::class);
        try {
            $this->front($api, $store)->auth->me();
        } finally {
            self::assertNotNull($store->get());
            self::assertSame([], $this->expired);
        }
    }

    public function testLogoutForgetsThePairEvenWhenTheTokenIsRefused(): void
    {
        $api = new FakeApi(self::refused());
        $store = self::stored('access-1');

        $this->front($api, $store)->auth->logout();

        self::assertNull($store->get());
        self::assertCount(1, $api->requests);
    }

    public function testSignInOperationsNeverCarryTheToken(): void
    {
        $api = new FakeApi(FakeApi::json(200, self::TOKENS));
        $this->front($api, self::stored('access-1'))->auth->login(['email' => 'claire.martin@example.com', 'password' => 'Laine-recyclee-42']);

        self::assertFalse($api->last()->hasHeader('Authorization'));
    }

    public function testRenewSessionAheadOfExpiry(): void
    {
        $api = new FakeApi(FakeApi::json(200, ['token' => 'access-2', 'refresh_token' => 'refresh-2', 'expires_in' => 3600]));
        $client = $this->front($api, self::stored('access-1'));

        self::assertTrue($client->renewSession());
        self::assertGreaterThan(time(), $client->sessionExpiresAt());
        self::assertFalse($this->front(new FakeApi())->renewSession());
    }

    public function testStorefrontHeaders(): void
    {
        $api = new FakeApi(FakeApi::json(200, ['categories' => []]));
        $this->front($api, serverSecret: 'sfs_' . str_repeat('b', 64), visitorIp: '203.0.113.7')->categories->list();

        $request = $api->last();
        self::assertSame('sfk_' . str_repeat('a', 40), $request->getHeaderLine('X-Storefront-Key'));
        self::assertSame('sfs_' . str_repeat('b', 64), $request->getHeaderLine('X-Storefront-Secret'));
        self::assertSame('203.0.113.7', $request->getHeaderLine('X-Storefront-Visitor-IP'));
    }

    public function testTheVisitorIpNeedsTheServerSecret(): void
    {
        $api = new FakeApi(FakeApi::json(200, ['categories' => []]));
        $this->front($api, visitorIp: '203.0.113.7')->categories->list();

        self::assertFalse($api->last()->hasHeader('X-Storefront-Visitor-IP'));
    }
}
