<?php

declare(strict_types=1);

namespace Angorb\TwinklyControl;

use Angorb\TwinklyControl\Exception\UnexpectedResponseException;

/**
 * Typed access to fields of a decoded JSON response.
 *
 * @internal
 */
final class ResponseData
{
    /**
     * @param array<mixed> $data
     */
    public static function string(array $data, string $key): string
    {
        $value = $data[$key] ?? null;
        if (!\is_string($value)) {
            throw UnexpectedResponseException::forField($key, 'string', $value);
        }

        return $value;
    }

    /**
     * @param array<mixed> $data
     */
    public static function int(array $data, string $key): int
    {
        $value = $data[$key] ?? null;
        if (!\is_int($value)) {
            throw UnexpectedResponseException::forField($key, 'int', $value);
        }

        return $value;
    }

    /**
     * Accepts integers as well, since JSON does not distinguish 25 from 25.0.
     *
     * @param array<mixed> $data
     */
    public static function float(array $data, string $key): float
    {
        $value = $data[$key] ?? null;
        if (!\is_int($value) && !\is_float($value)) {
            throw UnexpectedResponseException::forField($key, 'float', $value);
        }

        return (float) $value;
    }

    /**
     * @param array<mixed> $data
     */
    public static function optionalString(array $data, string $key): ?string
    {
        return \array_key_exists($key, $data) ? self::string($data, $key) : null;
    }

    /**
     * @param array<mixed> $data
     */
    public static function optionalInt(array $data, string $key): ?int
    {
        return \array_key_exists($key, $data) ? self::int($data, $key) : null;
    }
}
