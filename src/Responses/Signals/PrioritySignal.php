<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Signals;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * An AI-generated digest item summarizing the most important signals in your
 * account feed, with the source signal ids and searchable entity ids derived
 * from them.
 */
final readonly class PrioritySignal
{
    use HydratesData;

    /**
     * @param  string  $date  YYYY-MM-DD.
     * @param  list<int>  $signalIds
     * @param  list<int>  $organizationIds
     * @param  list<int>  $personIds
     * @param  list<int>  $jobPostIds
     */
    public function __construct(
        public string $url,
        public string $headline,
        public string $content,
        public string $date,
        public array $signalIds,
        public array $organizationIds,
        public array $personIds,
        public array $jobPostIds,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            headline: (string) ($data['headline'] ?? ''),
            content: (string) ($data['content'] ?? ''),
            date: (string) ($data['date'] ?? ''),
            signalIds: self::intList($data['signal_ids'] ?? null),
            organizationIds: self::intList($data['organization_ids'] ?? null),
            personIds: self::intList($data['person_ids'] ?? null),
            jobPostIds: self::intList($data['job_post_ids'] ?? null),
        );
    }
}
