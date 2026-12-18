<?php

declare(strict_types=1);

namespace Kreezalid\Exception;

/**
 * No response: the network failed, or the request timed out (the error code is `timeout`).
 */
final class NetworkException extends KreezalidException
{
}
