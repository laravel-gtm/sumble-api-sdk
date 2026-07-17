<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `POST /organization-lists/{list_id}/organizations`.
 * Organizations already in the list are silently skipped; invalid ids or
 * slugs come back in the failure arrays.
 */
final readonly class AddOrganizationsResponse
{
    use HydratesData;

    /**
     * @param  list<int>  $added
     * @param  list<int>  $failedIds
     * @param  list<string>  $failedSlugs
     */
    public function __construct(
        public array $added,
        public array $failedIds,
        public array $failedSlugs,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            added: self::intList($data['added'] ?? null),
            failedIds: self::intList($data['failed_ids'] ?? null),
            failedSlugs: self::stringList($data['failed_slugs'] ?? null),
        );
    }
}
