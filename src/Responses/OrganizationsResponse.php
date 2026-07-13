<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses;

/**
 * Response from `POST /organizations`.
 */
final readonly class OrganizationsResponse
{
    /**
     * @param  list<ResultRow>  $organizations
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
        $organizations = [];

        if (isset($data['organizations']) && is_array($data['organizations'])) {
            foreach ($data['organizations'] as $row) {
                if (is_array($row)) {
                    /** @var array<string, mixed> $row */
                    $organizations[] = ResultRow::fromArray($row);
                }
            }
        }

        return new self(
            id: (string) ($data['id'] ?? ''),
            creditsUsed: (int) ($data['credits_used'] ?? 0),
            creditsRemaining: (int) ($data['credits_remaining'] ?? 0),
            organizations: $organizations,
            total: (int) ($data['total'] ?? 0),
            matchedCount: isset($data['matched_count']) ? (int) $data['matched_count'] : null,
            sourceDataUrl: isset($data['source_data_url']) ? (string) $data['source_data_url'] : null,
        );
    }
}
