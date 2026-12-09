<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl\Exception;

/**
 * Thrown when the device answers with data that does not have the expected shape.
 */
class UnexpectedResponseException extends \UnexpectedValueException
{
    public static function forField(string $key, string $expectedType, mixed $actual): self
    {
        return new self(\sprintf(
            'Expected response field "%s" to be %s, got %s.',
            $key,
            $expectedType,
            \get_debug_type($actual)
        ));
    }
}
