<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Signals;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `POST /signals` and `GET /organizations/{id}/signals`.
 * Charged 1 credit per signal returned.
 */
final readonly class SignalsResponse
{
    use HydratesData;

    /**
     * @param  list<Signal>  $signals
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public array $signals,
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
            signals: self::mapObjects($data['signals'] ?? null, Signal::fromArray(...)),
        );
    }
}
