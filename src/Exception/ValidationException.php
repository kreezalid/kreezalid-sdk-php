<?php

declare(strict_types=1);

namespace Kreezalid\Exception;

/**
 * 422: the request was understood and refused, nothing saved.
 *
 * @phpstan-type FieldError array{field: string, code: string, message: string, ...}
 */
final class ValidationException extends KreezalidException
{
    /** @var list<FieldError> */
    private readonly array $errors;

    /** @var array<string, string> */
    private readonly array $fields;

    /**
     * @param array<string, list<string>> $headers
     */
    public function __construct(int $status, string $errorCode, string $message, mixed $body = null, array $headers = [])
    {
        parent::__construct($status, $errorCode, $message, $body, $headers);
        $this->errors = self::fieldErrors($body);
        $fields = [];
        foreach ($this->errors as $error) {
            $fields[$error['field']] ??= $error['message'];
        }
        $this->fields = $fields;
    }

    /**
     * The message of each refused field, by field: `attributes.color` for an attribute.
     *
     * @return array<string, string>
     */
    public function getFields(): array
    {
        return $this->fields;
    }

    /**
     * Each refused field, with its code and, for an attribute value, the closest option.
     *
     * @return list<FieldError>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * The Admin and Partners APIs name a refused attribute value by its attribute
     * (`{attribute: "brand", value, closest}`): it becomes the field `attributes.brand`,
     * as the Front API names it.
     *
     * @return list<FieldError>
     */
    private static function fieldErrors(mixed $body): array
    {
        $errors = is_array($body) ? ($body['errors'] ?? null) : null;
        if (!is_array($errors)) {
            return [];
        }
        $read = [];
        foreach ($errors as $entry) {
            if (!is_array($entry) || !is_string($entry['message'] ?? null)) {
                continue;
            }
            if (is_string($entry['field'] ?? null)) {
                $field = $entry['field'];
            } elseif (is_string($entry['attribute'] ?? null)) {
                $field = 'attributes.' . $entry['attribute'];
            } else {
                continue;
            }
            $code = $entry['code'] ?? null;
            // The other keys (`value`, `closest`) stay, for a program that reads them.
            $read[] = ['field' => $field, 'code' => is_string($code) ? $code : 'invalid', 'message' => $entry['message']] + array_filter(
                $entry,
                static fn ($key): bool => is_string($key),
                ARRAY_FILTER_USE_KEY,
            );
        }

        return $read;
    }
}
