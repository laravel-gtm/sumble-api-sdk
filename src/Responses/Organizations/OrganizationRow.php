<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Organizations;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;
use LaravelGtm\SumbleSdk\ValueObjects\OrganizationInput;

/**
 * A single organization result: the echoed input (list mode only), its
 * baseline attributes, and any requested per-entity metrics.
 */
final readonly class OrganizationRow
{
    use HydratesData;

    /**
     * @param  list<EntityResult>  $entities
     */
    public function __construct(
        public ?OrganizationInput $input,
        public ?OrganizationAttributes $attributes,
        public array $entities,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $input = self::nestedOrNull($data, 'input');
        $attributes = self::nestedOrNull($data, 'attributes');

        return new self(
            input: $input !== null ? OrganizationInput::fromArray($input) : null,
            attributes: $attributes !== null ? OrganizationAttributes::fromArray($attributes) : null,
            entities: self::mapObjects($data['entities'] ?? null, EntityResult::fromArray(...)),
        );
    }
}
