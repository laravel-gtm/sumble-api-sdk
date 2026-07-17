<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Signals;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A technology matched on a signal.
 */
final readonly class SignalTechnology
{
    use HydratesData;

    public function __construct(
        public string $name,
        public string $slug,
        public ?string $label,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            slug: (string) ($data['slug'] ?? ''),
            label: self::stringOrNull($data, 'label'),
        );
    }
}
