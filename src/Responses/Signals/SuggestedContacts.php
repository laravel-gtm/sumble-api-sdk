<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Signals;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * The top contacts to consider reaching out to for a job-post signal, ranked
 * by relevance, plus a link to all matching people for the job post.
 */
final readonly class SuggestedContacts
{
    use HydratesData;

    /**
     * @param  list<SuggestedContact>  $people
     */
    public function __construct(
        public array $people,
        public ?string $sumbleUrl,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            people: self::mapObjects($data['people'] ?? null, SuggestedContact::fromArray(...)),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
        );
    }
}
