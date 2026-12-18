<?php

// Generated from admin-api.yaml. Do not edit.

declare(strict_types=1);

namespace Kreezalid\Generated\Admin;

use Kreezalid\Core\Call;
use Kreezalid\Core\Caller;
use Kreezalid\Core\Operation;

/**
 * The events operations of the Admin API.
 *
 * @phpstan-import-type Event from Models
 * @phpstan-import-type RequestOptions from Operation
 */
class AdminEvents
{
    /**
     * @internal
     */
    public function __construct(private readonly Caller $caller)
    {
    }

    /**
     * Retrieve an event
     *
     * Retrieves the details of an existing event from its unique identifier.
     *
     * @param array{
     *     fields?: string,
     * } $query
     * @param RequestOptions $options
     * @return Event
     */
    public function get(int $id, array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('getEvent', 'GET', '/events/' . Operation::segment($id), 'required', query: $query), $options);
        /** @var Event $result */
        $result = Operation::field($response, 'event');

        return $result;
    }

    /**
     * Retrieve a list of events
     *
     * Returns your events, most recent first, 25 per page by default. The query parameters `type`, `status`, `object` and `object_id` keep only the events whose field equals the value given. No other query parameter is supported, `page` included: only the first page can be read.
     *
     * @param array{
     *     limit?: int,
     *     type?: string,
     *     object?: string,
     *     object_id?: int,
     * } $query
     * @param RequestOptions $options
     * @return list<Event>
     */
    public function list(array $query = [], array $options = []): array
    {
        $response = $this->caller->call(new Call('getEvents', 'GET', '/events', 'required', query: $query), $options);
        /** @var list<Event> $result */
        $result = Operation::field($response, 'events');

        return $result;
    }
}
