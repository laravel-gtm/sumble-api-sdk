<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Resources;

use LaravelGtm\SumbleSdk\Enums\JobAttribute;
use LaravelGtm\SumbleSdk\Requests\Jobs\JobsRequest;
use LaravelGtm\SumbleSdk\Requests\Jobs\JobTitleLookupRequest;
use LaravelGtm\SumbleSdk\Responses\Jobs\JobsResponse;
use LaravelGtm\SumbleSdk\Responses\Jobs\JobTitleLookupResponse;
use LaravelGtm\SumbleSdk\ValueObjects\JobRelatedPeopleSelection;
use LaravelGtm\SumbleSdk\ValueObjects\JobsFilter;

/**
 * `POST /jobs` and `POST /jobs/title-lookup`.
 */
class JobsResource extends Resource
{
    /**
     * Resolve and enrich a list of jobs by id (list mode).
     *
     * Cost: per matched job, 1 base credit + 1 per paid attribute + 1 per
     * related person returned. Unmatched inputs are free.
     *
     * @param  list<int>  $jobIds  Up to 1,000 (200 with descriptions, 25 with related people).
     * @param  list<JobAttribute>|'all'  $attributes
     */
    public function match(
        array $jobIds,
        array|string $attributes = [],
        ?JobRelatedPeopleSelection $relatedPeople = null,
    ): JobsResponse {
        /** @var JobsResponse */
        return $this->connector
            ->send(new JobsRequest(
                jobIds: $jobIds,
                attributes: $attributes,
                relatedPeople: $relatedPeople,
            ))
            ->dtoOrFail();
    }

    /**
     * Search job posts (search mode) by organizations and/or an advanced
     * query. A query on its own searches the whole corpus.
     *
     * @param  list<JobAttribute>|'all'  $attributes
     */
    public function search(
        JobsFilter $filter,
        array|string $attributes = [],
        ?JobRelatedPeopleSelection $relatedPeople = null,
        int $limit = 10,
        int $offset = 0,
    ): JobsResponse {
        /** @var JobsResponse */
        return $this->connector
            ->send(new JobsRequest(
                filter: $filter,
                attributes: $attributes,
                relatedPeople: $relatedPeople,
                limit: $limit,
                offset: $offset,
            ))
            ->dtoOrFail();
    }

    /**
     * Resolve raw job titles to canonical job functions and levels.
     * 1 credit per 100 matched titles.
     *
     * @param  list<string>  $titles  Up to 1,000 titles.
     */
    public function lookupTitles(array $titles): JobTitleLookupResponse
    {
        /** @var JobTitleLookupResponse */
        return $this->connector
            ->send(new JobTitleLookupRequest($titles))
            ->dtoOrFail();
    }
}
