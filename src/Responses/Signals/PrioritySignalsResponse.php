<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Signals;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `POST /signals/priority`. Charged 1 credit per priority
 * signal returned.
 */
final readonly class PrioritySignalsResponse
{
    use HydratesData;

    /**
     * @param  list<PrioritySignal>  $prioritySignals
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public array $prioritySignals,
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
            prioritySignals: self::mapObjects($data['priority_signals'] ?? null, PrioritySignal::fromArray(...)),
        );
    }
}
