<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\ValueObjects;

use LaravelGtm\SumbleSdk\Enums\JobRelatedPeopleSortOrder;
use LaravelGtm\SumbleSdk\Enums\PersonAttribute;
use LaravelGtm\SumbleSdk\Enums\SortDirection;

/**
 * `select.related_people` block for the `/jobs` endpoint: scored hiring
 * managers and team members at the posting organization. Each related person
 * returned costs 1 credit.
 *
 * When `jobLevels` is empty (the default), only likely hiring managers are
 * returned — people at Manager level or above, and more senior than the role.
 */
final readonly class JobRelatedPeopleSelection
{
    /**
     * @param  list<PersonAttribute>|'all'  $attributes  Attributes per related person. Contact attributes and `person_score` are unavailable here; `confidence` is only available here.
     * @param  int  $limit  Maximum related people per job (1–25, default 5).
     * @param  list<string>  $jobLevels  Only people whose job level is one of these (by name, e.g. 'Director'); OR across the list. Replaces the default seniority filter.
     * @param  list<string>  $jobFunctions  Only people whose primary job function is one of these (by name, e.g. 'Engineering') or a descendant; OR across the list, AND with `jobLevels`.
     */
    public function __construct(
        public array|string $attributes = [],
        public int $limit = 5,
        public array $jobLevels = [],
        public array $jobFunctions = [],
        public JobRelatedPeopleSortOrder $sortOrder = JobRelatedPeopleSortOrder::Score,
        public SortDirection $sortDirection = SortDirection::Desc,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'attributes' => is_string($this->attributes) ? $this->attributes : array_map(
                static fn (PersonAttribute $attribute): string => $attribute->value,
                $this->attributes,
            ),
            'limit' => $this->limit,
            'job_levels' => $this->jobLevels,
            'job_functions' => $this->jobFunctions,
            'sort_order' => $this->sortOrder->value,
            'sort_direction' => $this->sortDirection->value,
        ];
    }
}
