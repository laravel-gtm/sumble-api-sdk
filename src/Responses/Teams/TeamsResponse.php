<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `POST /teams`.
 */
final readonly class TeamsResponse
{
    use HydratesData;

    /**
     * @param  list<TeamRow>  $teams
     * @param  int|null  $matchedCount  List mode only: how many input ids matched a Sumble team.
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public array $teams,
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
            teams: self::mapObjects($data['teams'] ?? null, TeamRow::fromArray(...)),
            total: (int) ($data['total'] ?? 0),
            matchedCount: self::intOrNull($data, 'matched_count'),
            sourceDataUrl: self::stringOrNull($data, 'source_data_url'),
        );
    }
}
