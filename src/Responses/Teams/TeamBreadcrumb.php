<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Teams;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * One ancestor in a team's parent chain (e.g. Engineering → Platform → SRE).
 */
final readonly class TeamBreadcrumb
{
    use HydratesData;

    public function __construct(
        public ?int $teamId,
        public string $name,
        public ?string $slug,
        public ?string $sumbleUrl,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            teamId: self::intOrNull($data, 'team_id'),
            name: (string) ($data['name'] ?? ''),
            slug: self::stringOrNull($data, 'slug'),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
        );
    }
}
