<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The paymentGateways operations of the Admin API.
 *
 * @phpstan-import-type ExternalAccount from Models
 * @phpstan-import-type PaymentGateway from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminPaymentGateways
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Create an external account for a user
     *
     * Links a user to their account at a payment gateway. Fields you do not list here are ignored.
     *
     * @param array{
     *     type?: string,
     *     gateway_id?: int,
     *     external_account_id?: string,
     *     properties?: array<string, mixed>,
     *     tos_acceptance?: array{
     *         date?: string,
     *         user_agent?: string,
     *         ip?: string,
     *     },
     * } $body
     * @param RequestOptions $options
     * @return ExternalAccount
     */
    public function createExternalAccount(int $userId, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('getAllExternalAccountsForUser', 'POST', '/payment-gateways/external-accounts/' . Operation::segment($userId), 'required', body: $body), $options);
        /** @var ExternalAccount $result */
        $result = $response;

        return $result;
    }

    /**
     * Delete an external account
     *
     * Deletes one external account of a user.
     *
     * @param RequestOptions $options
     */
    public function deleteExternalAccount(int $userId, int $accountId, array $options = []): void
    {
        $this->caller->call(new Call('deleteExternalAccounts', 'DELETE', '/payment-gateways/external-accounts/' . Operation::segment($userId) . '/' . Operation::segment($accountId), 'required'), $options);
    }

    /**
     * Get payment gateway
     *
     * Retrieves a payment gateway from its unique identifier.
     *
     * @param RequestOptions $options
     * @return PaymentGateway
     */
    public function get(int $id, array $options = []): array
    {
        $response = $this->caller->call(new Call('getPaymentGateway', 'GET', '/payment-gateways/' . Operation::segment($id), 'required'), $options);
        /** @var PaymentGateway $result */
        $result = $response;

        return $result;
    }

    /**
     * Get a list of payment gateways
     *
     * Returns all the payment gateways of your marketplace.
     *
     * @param RequestOptions $options
     * @return list<PaymentGateway>
     */
    public function list(array $options = []): array
    {
        $response = $this->caller->call(new Call('getPaymentGateways', 'GET', '/payment-gateways', 'required'), $options);
        /** @var list<PaymentGateway> $result */
        $result = $response;

        return $result;
    }

    /**
     * List the external accounts of a user
     *
     * Returns the user's accounts at your payment gateways; an empty list when the user has none.
     *
     * @param RequestOptions $options
     * @return list<ExternalAccount>
     */
    public function listExternalAccounts(int $userId, array $options = []): array
    {
        $response = $this->caller->call(new Call('getExternalAccounts', 'GET', '/payment-gateways/external-accounts/' . Operation::segment($userId), 'required'), $options);
        /** @var list<ExternalAccount> $result */
        $result = $response;

        return $result;
    }

    /**
     * Update an external account
     *
     * Updates the fields you send and leaves the others unchanged. Fields you do not list here are ignored.
     *
     * @param array{
     *     type?: string,
     *     gateway_id?: int,
     *     external_account_id?: string,
     *     properties?: array<string, mixed>,
     *     tos_acceptance?: array{
     *         date?: string,
     *         user_agent?: string,
     *         ip?: string,
     *     },
     * } $body
     * @param RequestOptions $options
     * @return ExternalAccount
     */
    public function updateExternalAccount(int $userId, int $accountId, array $body, array $options = []): array
    {
        $response = $this->caller->call(new Call('updateExternalAccounts', 'PATCH', '/payment-gateways/external-accounts/' . Operation::segment($userId) . '/' . Operation::segment($accountId), 'required', body: $body), $options);
        /** @var ExternalAccount $result */
        $result = $response;

        return $result;
    }
}
