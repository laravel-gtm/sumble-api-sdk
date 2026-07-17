<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A saved organization list: its id, web app URL, organization count, type
 * ('group' or 'user'), read-only/deletable flags, deleted status, and Signals
 * inclusion setting.
 */
final readonly class OrganizationListSummary
{
    use HydratesData;

    public function __construct(
        public int $id,
        public string $name,
        public string $url,
        public int $organizationsCount,
        public string $type,
        public bool $readOnly,
        public bool $deletable,
        public bool $deleted,
        public bool $includeInSignals,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            name: (string) ($data['name'] ?? ''),
            url: (string) ($data['url'] ?? ''),
            organizationsCount: (int) ($data['organizations_count'] ?? 0),
            type: (string) ($data['type'] ?? ''),
            readOnly: (bool) ($data['read_only'] ?? false),
            deletable: (bool) ($data['deletable'] ?? false),
            deleted: (bool) ($data['deleted'] ?? false),
            includeInSignals: (bool) ($data['include_in_signals'] ?? true),
        );
    }
}
