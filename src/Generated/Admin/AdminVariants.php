<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The variants operations of the Admin API.
 *
 * @phpstan-import-type Variant from Models
 * @phpstan-import-type VariantInput from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminVariants
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Retrieves a count of listing variants
     *
     * Returns the number of variants of a listing (0 when the listing has none or does not exist).
     *
     * @param RequestOptions $options
     */
    public function count(int $id, array $options = []): int
    {
        $response = $this->caller->call(new Call('countVariants', 'GET', '/listings/' . Operation::segment($id) . '/variants/count', 'required'), $options);
        /** @var int $result */
        $result = Operation::field($response, 'count');

        return $result;
    }

    /**
     * Delete variant
     *
     * Deletes a variant of a listing. The response has the HTTP status 200 whether or not the deletion succeeded: read `success`.
     *
     * @param RequestOptions $options
     * @return array{
     *     success?: bool,
     *     message?: string,
     * }
     */
    public function delete(int $id, int $variantId, array $options = []): array
    {
        $response = $this->caller->call(new Call('deleteVariant', 'DELETE', '/listings/' . Operation::segment($id) . '/variants/' . Operation::segment($variantId), 'required'), $options);
        /**
         * @var array{
         *     success?: bool,
         *     message?: string,
         * } $result
         */
        $result = $response;

        return $result;
    }

    /**
     * Retrieve variant
     *
     * Returns one variant.
     *
     * @param RequestOptions $options
     * @return Variant
     */
    public function get(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('getVariant', 'GET', '/variants/' . Operation::segment($id), 'required'), $options);
        /** @var Variant $result */
        $result = Operation::field($response, 'variant');

        return $result;
    }

    /**
     * Get variants
     *
     * Returns the variants of a listing. The list is paginated with `page` and `limit`, without a pagination block in the response. Use `fields` to keep only some fields of each variant.
     *
     * @param array{
     *     page?: int,
     *     limit?: int,
     *     fields?: string,
     * } $query
     * @param RequestOptions $options
     * @return list<Variant>
     */
    public function list(int $id, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('getVariants', 'GET', '/listings/' . Operation::segment($id) . '/variants', 'required', query: $query), $options);
        /** @var list<Variant> $result */
        $result = Operation::field($response, 'variants');

        return $result;
    }

    /**
     * Update variant
     *
     * Changes the fields you send and leaves the others untouched. Returns the updated variant.
     *
     * @param VariantInput $body
     * @param RequestOptions $options
     * @return Variant
     */
    public function update(int $id, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('updateVariant', 'PATCH', '/variants/' . Operation::segment($id), 'required', body: $body), $options);
        /** @var Variant $result */
        $result = Operation::field($response, 'variant');

        return $result;
    }
}
