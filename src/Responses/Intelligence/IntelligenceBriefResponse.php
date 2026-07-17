<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Intelligence;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * An AI-generated intelligence brief for an organization, or its pending
 * state while the brief is being generated (HTTP 202 with a Retry-After
 * header; no credits consumed until completion).
 */
final readonly class IntelligenceBriefResponse
{
    use HydratesData;

    /**
     * @param  bool  $pending  True when the brief is still being generated; retry after `$retryAfterSeconds`.
     */
    public function __construct(
        public bool $pending,
        public int $organizationId,
        public ?string $organizationSlug,
        public ?string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public ?string $title,
        public ?string $body,
        public ?string $sumbleUrl,
        public ?string $message,
        public ?int $retryAfterSeconds,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data, bool $pending = false, ?int $retryAfterSeconds = null): self
    {
        return new self(
            pending: $pending || (($data['status'] ?? null) === 'pending'),
            organizationId: (int) ($data['organization_id'] ?? 0),
            organizationSlug: self::stringOrNull($data, 'organization_slug'),
            id: self::stringOrNull($data, 'id'),
            creditsUsed: (int) ($data['credits_used'] ?? 0),
            creditsRemaining: (int) ($data['credits_remaining'] ?? 0),
            title: self::stringOrNull($data, 'title'),
            body: self::stringOrNull($data, 'body'),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
            message: self::stringOrNull($data, 'message'),
            retryAfterSeconds: $retryAfterSeconds,
        );
    }
}
