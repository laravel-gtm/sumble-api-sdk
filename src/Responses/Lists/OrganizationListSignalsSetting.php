<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

/**
 * Response from `POST /organization-lists/{list_id}/signals`.
 */
final readonly class OrganizationListSignalsSetting
{
    public function __construct(
        public int $id,
        public bool $includeInSignals,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            includeInSignals: (bool) ($data['include_in_signals'] ?? true),
        );
    }
}
