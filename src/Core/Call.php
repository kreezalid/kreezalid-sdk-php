<?php

declare(strict_types=1);

namespace Kreezalid\Core;

/**
 * One call of an operation, as the generated code describes it.
 *
 * @internal
 */
final class Call
{
    /**
     * @param string $operation The operationId in the API's specification.
     * @param 'GET'|'POST'|'PUT'|'PATCH'|'DELETE' $method
     * @param string $path Relative to the API's base path, parameters already in place.
     * @param 'required'|'optional'|'none' $auth How the call uses the credentials of its
     *     API: `optional` sends them when there are some; `none` never does, for the
     *     operations the API refuses to a signed-in member.
     * @param array<string, mixed> $query
     * @param mixed $body Null sends no body.
     */
    public function __construct(
        public readonly string $operation,
        public readonly string $method,
        public readonly string $path,
        public readonly string $auth,
        public readonly array $query = [],
        public readonly mixed $body = null,
    ) {
    }
}
