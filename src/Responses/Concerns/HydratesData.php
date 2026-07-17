<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Concerns;

/**
 * Shared hydration helpers for response DTOs built from decoded JSON.
 */
trait HydratesData
{
    /**
     * @param  array<string, mixed>  $data
     */
    protected static function stringOrNull(array $data, string $key): ?string
    {
        return isset($data[$key]) ? (string) $data[$key] : null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected static function intOrNull(array $data, string $key): ?int
    {
        return isset($data[$key]) ? (int) $data[$key] : null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected static function floatOrNull(array $data, string $key): ?float
    {
        return isset($data[$key]) ? (float) $data[$key] : null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected static function boolOrNull(array $data, string $key): ?bool
    {
        return isset($data[$key]) ? (bool) $data[$key] : null;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>|null
     */
    protected static function nestedOrNull(array $data, string $key): ?array
    {
        if (! isset($data[$key]) || ! is_array($data[$key])) {
            return null;
        }

        /** @var array<string, mixed> */
        return $data[$key];
    }

    /**
     * Map a JSON list of objects through a DTO factory, skipping non-arrays.
     *
     * @template T
     *
     * @param  callable(array<string, mixed>): T  $factory
     * @return list<T>
     */
    protected static function mapObjects(mixed $value, callable $factory): array
    {
        $items = [];

        if (is_array($value)) {
            foreach ($value as $item) {
                if (is_array($item)) {
                    /** @var array<string, mixed> $item */
                    $items[] = $factory($item);
                }
            }
        }

        return $items;
    }

    /**
     * Like {@see mapObjects()}, but distinguishes an absent key (`null`) from
     * an empty list — several endpoints use that distinction.
     *
     * @template T
     *
     * @param  callable(array<string, mixed>): T  $factory
     * @return list<T>|null
     */
    protected static function mapObjectsOrNull(mixed $value, callable $factory): ?array
    {
        if (! is_array($value)) {
            return null;
        }

        return self::mapObjects($value, $factory);
    }

    /**
     * @return list<int>|null
     */
    protected static function intListOrNull(mixed $value): ?array
    {
        if (! is_array($value)) {
            return null;
        }

        $items = [];

        foreach ($value as $item) {
            if (is_int($item) || is_string($item) || is_float($item)) {
                $items[] = (int) $item;
            }
        }

        return $items;
    }

    /**
     * @return list<int>
     */
    protected static function intList(mixed $value): array
    {
        return self::intListOrNull($value) ?? [];
    }

    /**
     * @return list<string>|null
     */
    protected static function stringListOrNull(mixed $value): ?array
    {
        if (! is_array($value)) {
            return null;
        }

        $items = [];

        foreach ($value as $item) {
            if (is_string($item) || is_int($item) || is_float($item)) {
                $items[] = (string) $item;
            }
        }

        return $items;
    }

    /**
     * @return list<string>
     */
    protected static function stringList(mixed $value): array
    {
        return self::stringListOrNull($value) ?? [];
    }
}
