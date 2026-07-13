<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk;

use LaravelGtm\SumbleSdk\Enums\OrganizationAttribute;
use LaravelGtm\SumbleSdk\Requests\EnrichPersonRequest;
use LaravelGtm\SumbleSdk\Requests\FindPeopleRequest;
use LaravelGtm\SumbleSdk\Requests\GetOrganizationsRequest;
use LaravelGtm\SumbleSdk\Responses\EnrichPersonResponse;
use LaravelGtm\SumbleSdk\Responses\FindPeopleResponse;
use LaravelGtm\SumbleSdk\Responses\OrganizationsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\EntitySelection;
use LaravelGtm\SumbleSdk\ValueObjects\OrganizationInput;

class SumbleSdk
{
    public function __construct(private readonly SumbleConnector $connector) {}

    /**
     * @param  string|null  $baseUrl  Optional API base URL override.
     * @param  string|null  $token  Sumble API token (sent as a Bearer token).
     */
    public static function make(?string $baseUrl = null, ?string $token = null): self
    {
        return new self(new SumbleConnector($baseUrl, $token));
    }

    public function connector(): SumbleConnector
    {
        return $this->connector;
    }

    /**
     * Resolve and enrich accounts.
     *
     * @param  list<OrganizationInput>  $organizations
     * @param  list<OrganizationAttribute>  $attributes
     * @param  list<EntitySelection>  $entities
     */
    public function organizations(
        array $organizations,
        array $attributes = [],
        array $entities = [],
        int $limit = 10,
        int $offset = 0,
    ): OrganizationsResponse {
        /** @var OrganizationsResponse */
        return $this->connector
            ->send(new GetOrganizationsRequest($organizations, $attributes, $entities, $limit, $offset))
            ->dtoOrFail();
    }

    /**
     * Resolve a single account by web domain.
     *
     * @param  list<OrganizationAttribute>  $attributes
     * @param  list<EntitySelection>  $entities
     */
    public function findAccountByDomain(
        string $domain,
        array $attributes = [],
        array $entities = [],
    ): OrganizationsResponse {
        return $this->organizations(
            [OrganizationInput::domain($domain)],
            $attributes,
            $entities,
            limit: 1,
        );
    }

    /**
     * Find people at an organization ("additional contacts from the same account").
     * Provide exactly one organization identifier.
     *
     * @param  list<string>  $jobFunctions
     * @param  list<string>  $jobLevels
     * @param  list<string>  $countries
     */
    public function findPeople(
        ?string $domain = null,
        ?int $organizationId = null,
        ?string $slug = null,
        ?string $linkedinUrl = null,
        int $limit = 10,
        int $offset = 0,
        array $jobFunctions = [],
        array $jobLevels = [],
        array $countries = [],
        ?string $since = null,
        ?string $query = null,
    ): FindPeopleResponse {
        /** @var FindPeopleResponse */
        return $this->connector
            ->send(new FindPeopleRequest(
                domain: $domain,
                organizationId: $organizationId,
                slug: $slug,
                linkedinUrl: $linkedinUrl,
                limit: $limit,
                offset: $offset,
                jobFunctions: $jobFunctions,
                jobLevels: $jobLevels,
                countries: $countries,
                since: $since,
                advancedQuery: $query,
            ))
            ->dtoOrFail();
    }

    /**
     * Enrich a person with contact information (email and/or phone).
     */
    public function enrichPerson(
        int $personId,
        bool $includeEmail = false,
        bool $includePhone = false,
    ): EnrichPersonResponse {
        /** @var EnrichPersonResponse */
        return $this->connector
            ->send(new EnrichPersonRequest($personId, $includeEmail, $includePhone))
            ->dtoOrFail();
    }
}
