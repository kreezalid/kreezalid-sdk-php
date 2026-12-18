<?php

declare(strict_types=1);

namespace Kreezalid\Core;

/**
 * Sends every call with the key and the secret, as HTTP Basic credentials.
 *
 * @internal
 */
final class KeyCaller implements Caller
{
    private readonly string $authorization;

    public function __construct(public readonly Transport $transport, string $key, string $secret)
    {
        if ($key === '' || $secret === '') {
            throw new \InvalidArgumentException('An API key and its secret are both needed.');
        }
        $this->authorization = 'Basic ' . base64_encode("{$key}:{$secret}");
    }

    public function call(Call $call, array $options = []): mixed
    {
        $headers = $call->auth === 'none' ? [] : ['Authorization' => $this->authorization];

        return $this->transport->send($call->method, $call->path, $call->query, $call->body, $headers, $options)->body;
    }
}
