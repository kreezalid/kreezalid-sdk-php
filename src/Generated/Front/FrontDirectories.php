<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The directories operations of the Front API.
 *
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontDirectories
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Get a member's public profile
     *
     * Returns the public profile of a member: name, picture, member group and store presentation. Works without an access token.
     *
     * @param RequestOptions $options
     * @return array{
     *     object?: string,
     *     id?: int,
     *     key?: string,
     *     public_name?: string,
     *     avatar?: string|null,
     *     group?: array{
     *         object?: string,
     *         id?: int|null,
     *         name?: string|null,
     *         alias?: string|null,
     *     },
     *     store?: array{
     *         description?: string|null,
     *         cover?: string|null,
     *     },
     * }
     */
    public function get(string $userKey, array $options = []): array
    {
        $response = $this->caller->call(new Call('getDirectoryUser', 'GET', '/directories/' . Operation::segment($userKey), 'optional'), $options);
        /**
         * @var array{
         *     object?: string,
         *     id?: int,
         *     key?: string,
         *     public_name?: string,
         *     avatar?: string|null,
         *     group?: array{
         *         object?: string,
         *         id?: int|null,
         *         name?: string|null,
         *         alias?: string|null,
         *     },
         *     store?: array{
         *         description?: string|null,
         *         cover?: string|null,
         *     },
         * } $result
         */
        $result = Operation::field($response, 'user');

        return $result;
    }
}
