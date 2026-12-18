<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The reviews operations of the Front API.
 *
 * @phpstan-import-type Review from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontReviews
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * List the reviews a member received
     *
     * Returns the public reviews about a member, newest first: by default the reviews the member received as a vendor, or with `as=customer` the reviews of the orders the member placed. Reviews written by the member are left out. Each party of a review comes as their public profile. The list is not paginated: `limit` caps its length. Works without an access token. An unknown member, or one hidden from visitors, has no reviews; so has a numeric `id`, which is not accepted.
     *
     * @param array{
     *     as?: 'vendor'|'customer',
     *     limit?: int,
     * } $query
     * @param RequestOptions $options
     * @return list<Review>
     */
    public function listForUser(string $userKey, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('listUserReviews', 'GET', '/reviews/user/' . Operation::segment($userKey), 'optional', query: $query), $options);
        /** @var list<Review> $result */
        $result = Operation::field($response, 'reviews');

        return $result;
    }
}
