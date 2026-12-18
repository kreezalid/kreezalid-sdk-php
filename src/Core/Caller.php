<?php

declare(strict_types=1);

namespace Kreezalid\Core;

/**
 * Sends a call with the credentials of its API and returns the decoded body.
 *
 * @internal
 *
 * @phpstan-import-type RequestOptions from Operation
 */
interface Caller
{
    /**
     * @param RequestOptions $options
     */
    public function call(Call $call, array $options = []): mixed;
}
