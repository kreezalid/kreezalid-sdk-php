<?php

declare(strict_types=1);

namespace Kreezalid\Tests;

use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7\Response;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * A fake API: what it received, and the answers it gives in turn.
 */
final class FakeApi implements ClientInterface
{
    public const BASE_URL = 'https://good-karma.mykreezalid.com';

    /** @var list<RequestInterface> */
    public array $requests = [];

    /** @var list<ResponseInterface|\Closure(RequestInterface): ResponseInterface> */
    private array $answers;

    public readonly Psr17Factory $factory;

    /**
     * @param ResponseInterface|(\Closure(RequestInterface): ResponseInterface) ...$answers
     */
    public function __construct(ResponseInterface|\Closure ...$answers)
    {
        $this->answers = array_values($answers);
        $this->factory = new Psr17Factory();
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->requests[] = $request;
        $answer = array_shift($this->answers);
        if ($answer === null) {
            throw new \LogicException("Unexpected request: {$request->getMethod()} {$request->getUri()}");
        }

        return $answer instanceof ResponseInterface ? $answer : $answer($request);
    }

    /**
     * @param array<string, string> $headers
     */
    public static function json(int $status, mixed $body, array $headers = []): ResponseInterface
    {
        return new Response($status, ['Content-Type' => 'application/json'] + $headers, json_encode($body, JSON_THROW_ON_ERROR));
    }

    public function last(): RequestInterface
    {
        return $this->requests[count($this->requests) - 1] ?? throw new \LogicException('No request received.');
    }

    public static function bodyOf(RequestInterface $request): mixed
    {
        $text = (string) $request->getBody();

        return $text === '' ? null : json_decode($text, true, 512, JSON_THROW_ON_ERROR);
    }
}
