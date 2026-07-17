<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Technologies;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A single category lookup result: the original input paired with the matched
 * category, or null when nothing matches.
 */
final readonly class TechnologyCategoryLookupResult
{
    use HydratesData;

    public function __construct(
        public string $input,
        public ?TechnologyCategoryDetails $category,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $category = self::nestedOrNull($data, 'category');

        return new self(
            input: (string) ($data['input'] ?? ''),
            category: $category !== null ? TechnologyCategoryDetails::fromArray($category) : null,
        );
    }
}
