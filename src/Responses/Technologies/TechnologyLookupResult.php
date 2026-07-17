<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Technologies;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A single technology lookup result: the original input paired with the
 * matched technology, or null when nothing matches.
 */
final readonly class TechnologyLookupResult
{
    use HydratesData;

    public function __construct(
        public string $input,
        public ?TechnologyDetails $technology,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $technology = self::nestedOrNull($data, 'technology');

        return new self(
            input: (string) ($data['input'] ?? ''),
            technology: $technology !== null ? TechnologyDetails::fromArray($technology) : null,
        );
    }
}
