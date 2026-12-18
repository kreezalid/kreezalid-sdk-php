<?php

// Generated from front-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Front;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The checkoutAddresses operations of the Front API.
 *
 * @phpstan-import-type CheckoutAddress from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class FrontCheckoutAddresses
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Add an address
     *
     * Saves a new shipping address in the signed-in member's address book.
     *
     * @param array{
     *     description: string,
     *     gender?: string,
     *     first_name: string,
     *     last_name: string,
     *     business_name?: string,
     *     address_line1: string,
     *     address_line2?: string,
     *     address_zipcode: string,
     *     address_city: string,
     *     address_state?: string,
     *     address_country: string,
     *     mobile: string,
     *     phone?: string,
     * } $body
     * @param RequestOptions $options
     * @return CheckoutAddress
     */
    public function create(array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('createCheckoutAddress', 'POST', '/account/checkout-addresses', 'required', body: $body), $options);
        /** @var CheckoutAddress $result */
        $result = Operation::field($response, 'checkout_address');

        return $result;
    }

    /**
     * Delete an address
     *
     * Removes one address from the signed-in member's address book.
     *
     * @param RequestOptions $options
     */
    public function delete(int $checkoutAddressId, array $options = []): void
    {
        $this->caller->call(new Call('deleteCheckoutAddress', 'DELETE', '/account/checkout-addresses/' . Operation::segment($checkoutAddressId), 'required'), $options);
    }

    /**
     * Get an address
     *
     * Returns one address of the signed-in member's address book, as a bare object.
     *
     * @param RequestOptions $options
     * @return CheckoutAddress
     */
    public function get(int $checkoutAddressId, array $options = []): array
    {
        $response = $this->caller->call(new Call('getCheckoutAddress', 'GET', '/account/checkout-addresses/' . Operation::segment($checkoutAddressId), 'required'), $options);
        /** @var CheckoutAddress $result */
        $result = Operation::field($response, 'checkout_address');

        return $result;
    }

    /**
     * List the signed-in member's addresses
     *
     * Returns every address saved in the signed-in member's address book, in `checkout_addresses` (empty when there is none).
     *
     * @param RequestOptions $options
     * @return list<CheckoutAddress>
     */
    public function list(array $options = []): array
    {
        $response = $this->caller->call(new Call('listCheckoutAddresses', 'GET', '/account/checkout-addresses', 'required'), $options);
        /** @var list<CheckoutAddress> $result */
        $result = Operation::field($response, 'checkout_addresses');

        return $result;
    }

    /**
     * Update an address
     *
     * Updates the fields you send on one of the signed-in member's addresses; fields you leave out keep their value. An empty value for `description`, `gender`, `first_name`, `last_name`, `address_line1`, `address_zipcode`, `address_city`, `address_country` or `mobile` also keeps the current value, whereas an empty `business_name`, `address_line2`, `address_state` or `phone` clears it.
     *
     * @param array{
     *     description?: string,
     *     gender?: string,
     *     first_name?: string,
     *     last_name?: string,
     *     business_name?: string,
     *     address_line1?: string,
     *     address_line2?: string,
     *     address_zipcode?: string,
     *     address_city?: string,
     *     address_state?: string,
     *     address_country?: string,
     *     mobile?: string,
     *     phone?: string,
     * } $body
     * @param RequestOptions $options
     * @return CheckoutAddress
     */
    public function update(int $checkoutAddressId, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('updateCheckoutAddress', 'PUT', '/account/checkout-addresses/' . Operation::segment($checkoutAddressId), 'required', body: $body), $options);
        /** @var CheckoutAddress $result */
        $result = Operation::field($response, 'checkout_address');

        return $result;
    }
}
