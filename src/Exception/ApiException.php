<?php

declare(strict_types=1);

namespace Kreezalid\Exception;

/**
 * Any other failed response: 400, 405, 413, 5xx.
 */
final class ApiException extends KreezalidException
{
}
