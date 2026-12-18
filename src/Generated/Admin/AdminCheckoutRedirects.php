<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The checkoutRedirects operations of the Admin API.
 *
 * @phpstan-import-type CheckoutRedirect from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminCheckoutRedirects
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Create a checkout redirect
     *
     * Creates a checkout redirect.
     *
     * @param array{
     *     checkout_step: 'cart'|'shipping',
     *     redirect_url?: string,
     *     status: 'active'|'inactive',
     * } $body
     * @param RequestOptions $options
     * @return CheckoutRedirect
     */
    public function create(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('createCheckoutRedirect', 'POST', '/checkout-redirects', 'required', body: $body), $options);
        /** @var CheckoutRedirect $result */
        $result = $response;

        return $result;
    }

    /**
     * Delete a checkout redirect
     *
     * Deletes a checkout redirect.
     *
     * @param RequestOptions $options
     */
    public function delete(int $id, array $options = []): void
    {
        $this->caller->call(new Call('deleteCheckoutRedirect', 'DELETE', '/checkout-redirects/' . Operation::segment($id), 'required'), $options);
    }

    /**
     * Retrieve a checkout redirect
     *
     * Retrieves a checkout redirect from its unique identifier.
     *
     * @param RequestOptions $options
     * @return CheckoutRedirect
     */
    public function get(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('getCheckoutRedirect', 'GET', '/checkout-redirects/' . Operation::segment($id), 'required'), $options);
        /** @var CheckoutRedirect $result */
        $result = $response;

        return $result;
    }

    /**
     * List checkout redirects
     *
     * Returns all your checkout redirects.
     *
     * @param RequestOptions $options
     * @return list<CheckoutRedirect>
     */
    public function list(array $options = []): array
    {
        $response = $this->caller->call(new Call('listCheckoutRedirects', 'GET', '/checkout-redirects', 'required'), $options);
        /** @var list<CheckoutRedirect> $result */
        $result = $response;

        return $result;
    }
}
