<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\ValueObjects;

use LaravelGtm\SumbleSdk\Enums\JobPostComponent;

/**
 * `select.job_posts` block for the `/teams` endpoint: the job postings
 * mentioning each team. Each job posting returned costs 1 credit. Full
 * description text is never included — fetch it from `/jobs` using the
 * returned `job_id`s.
 */
final readonly class JobPostsSelection
{
    /**
     * @param  list<JobPostComponent>|'all'  $components  Job components per posting, or 'all'.
     * @param  int  $maxPerTeam  Maximum job postings per team (1–100, default 10).
     * @param  string|null  $since  Only postings pulled on or after this date (YYYY-MM-DD).
     */
    public function __construct(
        public array|string $components = [],
        public int $maxPerTeam = 10,
        public ?string $since = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'components' => is_string($this->components) ? $this->components : array_map(
                static fn (JobPostComponent $component): string => $component->value,
                $this->components,
            ),
            'max_per_team' => $this->maxPerTeam,
        ];

        if ($this->since !== null) {
            $data['since'] = $this->since;
        }

        return $data;
    }
}
