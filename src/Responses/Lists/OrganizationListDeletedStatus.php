<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

/**
 * Response from `POST /organization-lists/{list_id}/deleted`. Soft-deletion
 * is reversible.
 */
final readonly class OrganizationListDeletedStatus
{
    public function __construct(
        public int $id,
        public bool $deleted,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            deleted: (bool) ($data['deleted'] ?? false),
        );
    }
}
