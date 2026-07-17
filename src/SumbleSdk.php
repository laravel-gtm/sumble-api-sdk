<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk;

use LaravelGtm\SumbleSdk\Enums\OrganizationAttribute;
use LaravelGtm\SumbleSdk\Resources\ContactListsResource;
use LaravelGtm\SumbleSdk\Resources\JobsResource;
use LaravelGtm\SumbleSdk\Resources\OrganizationListsResource;
use LaravelGtm\SumbleSdk\Resources\OrganizationsResource;
use LaravelGtm\SumbleSdk\Resources\PeopleResource;
use LaravelGtm\SumbleSdk\Resources\ProjectsResource;
use LaravelGtm\SumbleSdk\Resources\SignalsResource;
use LaravelGtm\SumbleSdk\Resources\SupportResource;
use LaravelGtm\SumbleSdk\Resources\TeamsResource;
use LaravelGtm\SumbleSdk\Resources\TechnologiesResource;
use LaravelGtm\SumbleSdk\Responses\Organizations\OrganizationsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\EntitySelection;
use LaravelGtm\SumbleSdk\ValueObjects\OrganizationInput;

/**
 * Public entrypoint for the Sumble v9 API. Endpoints are grouped into
 * resources: `organizations()`, `people()`, `jobs()`, `teams()`,
 * `technologies()`, `projects()`, `signals()`, `organizationLists()`,
 * `contactLists()`, and `support()`.
 */
class SumbleSdk
{
    public function __construct(private readonly SumbleConnector $connector) {}

    /**
     * @param  string|null  $baseUrl  Optional API base URL override (default `https://api.sumble.com/v9`).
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

    public function organizations(): OrganizationsResource
    {
        return new OrganizationsResource($this->connector);
    }

    public function people(): PeopleResource
    {
        return new PeopleResource($this->connector);
    }

    public function jobs(): JobsResource
    {
        return new JobsResource($this->connector);
    }

    public function teams(): TeamsResource
    {
        return new TeamsResource($this->connector);
    }

    public function technologies(): TechnologiesResource
    {
        return new TechnologiesResource($this->connector);
    }

    public function projects(): ProjectsResource
    {
        return new ProjectsResource($this->connector);
    }

    public function signals(): SignalsResource
    {
        return new SignalsResource($this->connector);
    }

    public function organizationLists(): OrganizationListsResource
    {
        return new OrganizationListsResource($this->connector);
    }

    public function contactLists(): ContactListsResource
    {
        return new ContactListsResource($this->connector);
    }

    public function support(): SupportResource
    {
        return new SupportResource($this->connector);
    }

    /**
     * Convenience: resolve a single account by web domain.
     *
     * @param  list<OrganizationAttribute>  $attributes
     * @param  list<EntitySelection>  $entities
     */
    public function findAccountByDomain(
        string $domain,
        array $attributes = [],
        array $entities = [],
    ): OrganizationsResponse {
        return $this->organizations()->match(
            [OrganizationInput::domain($domain)],
            $attributes,
            $entities,
            limit: 1,
        );
    }
}
