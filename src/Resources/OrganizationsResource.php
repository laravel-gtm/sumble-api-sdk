<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Resources;

use LaravelGtm\SumbleSdk\Enums\OrderDirection;
use LaravelGtm\SumbleSdk\Enums\OrganizationAttribute;
use LaravelGtm\SumbleSdk\Enums\OrganizationOrderBy;
use LaravelGtm\SumbleSdk\Requests\Organizations\IntelligenceBriefRequest;
use LaravelGtm\SumbleSdk\Requests\Organizations\OrganizationSignalsRequest;
use LaravelGtm\SumbleSdk\Requests\Organizations\OrganizationsRequest;
use LaravelGtm\SumbleSdk\Responses\Intelligence\IntelligenceBriefResponse;
use LaravelGtm\SumbleSdk\Responses\Organizations\OrganizationsResponse;
use LaravelGtm\SumbleSdk\Responses\Signals\SignalsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\EntitySelection;
use LaravelGtm\SumbleSdk\ValueObjects\OrganizationInput;

/**
 * `POST /organizations`, `GET /organizations/{id}/signals`, and
 * `GET /organizations/{id}/intelligence-brief`.
 */
class OrganizationsResource extends Resource
{
    /**
     * Resolve and enrich a list of organizations (match mode).
     *
     * Cost: per matched org, 1 base credit + 1 per paid attribute + the
     * metrics requested per entity. Unmatched inputs are free.
     *
     * @param  list<OrganizationInput>  $organizations  Up to 1,000 organizations.
     * @param  list<OrganizationAttribute>  $attributes
     * @param  list<EntitySelection>  $entities
     */
    public function match(
        array $organizations,
        array $attributes = [],
        array $entities = [],
        int $limit = 10,
        int $offset = 0,
    ): OrganizationsResponse {
        /** @var OrganizationsResponse */
        return $this->connector
            ->send(new OrganizationsRequest(
                organizations: $organizations,
                attributes: $attributes,
                entities: $entities,
                limit: $limit,
                offset: $offset,
            ))
            ->dtoOrFail();
    }

    /**
     * Search organizations by an advanced query (search mode) — technologies,
     * job functions, industry, firmographics, and more.
     *
     * @param  list<OrganizationAttribute>  $attributes
     * @param  list<EntitySelection>  $entities
     * @param  string|null  $orderByJobFunction  Required with people_concentration / people_count_growth_1y sorts.
     * @param  string|null  $orderByAdvancedQuery  Required with the job_post_concentration sort.
     */
    public function search(
        string $query,
        array $attributes = [],
        array $entities = [],
        int $limit = 10,
        int $offset = 0,
        ?OrganizationOrderBy $orderBy = null,
        ?OrderDirection $orderDirection = null,
        ?string $orderByJobFunction = null,
        ?string $orderByAdvancedQuery = null,
    ): OrganizationsResponse {
        /** @var OrganizationsResponse */
        return $this->connector
            ->send(new OrganizationsRequest(
                filterQuery: $query,
                attributes: $attributes,
                entities: $entities,
                limit: $limit,
                offset: $offset,
                orderByColumn: $orderBy,
                orderByDirection: $orderDirection,
                orderByJobFunction: $orderByJobFunction,
                orderByAdvancedQuery: $orderByAdvancedQuery,
            ))
            ->dtoOrFail();
    }

    /**
     * Recent signals for a single organization. 1 credit per signal returned.
     *
     * @param  list<string>  $technologySlugs  Filter signals by canonical technology slugs.
     */
    public function signals(int $organizationId, array $technologySlugs = []): SignalsResponse
    {
        /** @var SignalsResponse */
        return $this->connector
            ->send(new OrganizationSignalsRequest($organizationId, $technologySlugs))
            ->dtoOrFail();
    }

    /**
     * The AI-generated intelligence brief for an organization. Returns a
     * pending response (with `retryAfterSeconds`) while the brief is being
     * generated; a completed brief costs 50 credits.
     */
    public function intelligenceBrief(int $organizationId): IntelligenceBriefResponse
    {
        /** @var IntelligenceBriefResponse */
        return $this->connector
            ->send(new IntelligenceBriefRequest($organizationId))
            ->dtoOrFail();
    }
}
