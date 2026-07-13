<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses;

use LaravelGtm\SumbleSdk\ValueObjects\OrganizationInput;

/**
 * A single organization result: the echoed input, its baseline attributes,
 * and any requested per-entity metrics.
 */
final readonly class ResultRow
{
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
        $input = null;

        if (isset($data['input']) && is_array($data['input'])) {
            /** @var array<string, mixed> $inputData */
            $inputData = $data['input'];
            $input = OrganizationInput::fromArray($inputData);
        }

        $attributes = null;

        if (isset($data['attributes']) && is_array($data['attributes'])) {
            /** @var array<string, mixed> $attributeData */
            $attributeData = $data['attributes'];
            $attributes = OrganizationAttributes::fromArray($attributeData);
        }

        $entities = [];

        if (isset($data['entities']) && is_array($data['entities'])) {
            foreach ($data['entities'] as $entity) {
                if (is_array($entity)) {
                    /** @var array<string, mixed> $entity */
                    $entities[] = EntityResult::fromArray($entity);
                }
            }
        }

        return new self($input, $attributes, $entities);
    }
}
