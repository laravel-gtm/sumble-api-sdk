<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Organizations;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `POST /organizations`.
 */
final readonly class OrganizationsResponse
{
    use HydratesData;

    /**
     * @param  list<OrganizationRow>  $organizations
     * @param  int|null  $matchedCount  List mode only: how many inputs resolved to a Sumble org.
     * @param  string|null  $sourceDataUrl  Deep link to the equivalent listing in Sumble.
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public array $organizations,
        public int $total,
        public ?int $matchedCount,
        public ?string $sourceDataUrl,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            creditsUsed: (int) ($data['credits_used'] ?? 0),
            creditsRemaining: (int) ($data['credits_remaining'] ?? 0),
            organizations: self::mapObjects($data['organizations'] ?? null, OrganizationRow::fromArray(...)),
            total: (int) ($data['total'] ?? 0),
            matchedCount: self::intOrNull($data, 'matched_count'),
            sourceDataUrl: self::stringOrNull($data, 'source_data_url'),
        );
    }
}
