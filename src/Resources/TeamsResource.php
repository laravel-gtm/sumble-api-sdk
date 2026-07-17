<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Resources;

use LaravelGtm\SumbleSdk\Enums\OrderDirection;
use LaravelGtm\SumbleSdk\Enums\TeamAttribute;
use LaravelGtm\SumbleSdk\Enums\TeamsOrderBy;
use LaravelGtm\SumbleSdk\Requests\Teams\TeamsRequest;
use LaravelGtm\SumbleSdk\Responses\Teams\TeamsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\JobPostsSelection;
use LaravelGtm\SumbleSdk\ValueObjects\TeamRelatedPeopleSelection;
use LaravelGtm\SumbleSdk\ValueObjects\TeamsFilter;

/**
 * `POST /teams`.
 */
class TeamsResource extends Resource
{
    /**
     * Resolve and enrich a list of teams by id (list mode).
     *
     * Cost: per matched team, 1 base credit + 1 per paid attribute + 1 per
     * related person + 1 per job post returned. Unmatched inputs are free.
     *
     * @param  list<int>  $teamIds  Up to 1,000 (25 with related people).
     * @param  list<TeamAttribute>|'all'  $attributes
     */
    public function match(
        array $teamIds,
        array|string $attributes = [],
        ?TeamRelatedPeopleSelection $relatedPeople = null,
        ?JobPostsSelection $jobPosts = null,
    ): TeamsResponse {
        /** @var TeamsResponse */
        return $this->connector
            ->send(new TeamsRequest(
                teamIds: $teamIds,
                attributes: $attributes,
                relatedPeople: $relatedPeople,
                jobPosts: $jobPosts,
            ))
            ->dtoOrFail();
    }

    /**
     * Search teams within organizations (search mode). Teams are returned
     * for the listed organizations only — no parent/subsidiary roll-up.
     *
     * @param  list<TeamAttribute>|'all'  $attributes
     */
    public function search(
        TeamsFilter $filter,
        array|string $attributes = [],
        ?TeamRelatedPeopleSelection $relatedPeople = null,
        ?JobPostsSelection $jobPosts = null,
        int $limit = 10,
        int $offset = 0,
        ?TeamsOrderBy $orderBy = null,
        ?OrderDirection $orderDirection = null,
    ): TeamsResponse {
        /** @var TeamsResponse */
        return $this->connector
            ->send(new TeamsRequest(
                filter: $filter,
                attributes: $attributes,
                relatedPeople: $relatedPeople,
                jobPosts: $jobPosts,
                limit: $limit,
                offset: $offset,
                orderByColumn: $orderBy,
                orderByDirection: $orderDirection,
            ))
            ->dtoOrFail();
    }
}
