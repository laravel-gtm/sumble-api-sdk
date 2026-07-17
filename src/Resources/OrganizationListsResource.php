<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Resources;

use LaravelGtm\SumbleSdk\Requests\OrganizationLists\AddOrganizationsToListRequest;
use LaravelGtm\SumbleSdk\Requests\OrganizationLists\CreateOrganizationListRequest;
use LaravelGtm\SumbleSdk\Requests\OrganizationLists\GetOrganizationListRequest;
use LaravelGtm\SumbleSdk\Requests\OrganizationLists\ListOrganizationListsRequest;
use LaravelGtm\SumbleSdk\Requests\OrganizationLists\SetOrganizationListDeletedRequest;
use LaravelGtm\SumbleSdk\Requests\OrganizationLists\SetOrganizationListSignalsRequest;
use LaravelGtm\SumbleSdk\Responses\Lists\AddOrganizationsResponse;
use LaravelGtm\SumbleSdk\Responses\Lists\CreatedList;
use LaravelGtm\SumbleSdk\Responses\Lists\OrganizationListDeletedStatus;
use LaravelGtm\SumbleSdk\Responses\Lists\OrganizationListResponse;
use LaravelGtm\SumbleSdk\Responses\Lists\OrganizationListSignalsSetting;
use LaravelGtm\SumbleSdk\Responses\Lists\OrganizationListsResponse;

/**
 * `/organization-lists` endpoints: create, manage, and access saved
 * organization lists. Reads cost 1 credit per list/organization returned;
 * writes are free.
 */
class OrganizationListsResource extends Resource
{
    public function all(bool $includeDeleted = false): OrganizationListsResponse
    {
        /** @var OrganizationListsResponse */
        return $this->connector
            ->send(new ListOrganizationListsRequest($includeDeleted))
            ->dtoOrFail();
    }

    public function get(int $listId, bool $includeDeleted = false): OrganizationListResponse
    {
        /** @var OrganizationListResponse */
        return $this->connector
            ->send(new GetOrganizationListRequest($listId, $includeDeleted))
            ->dtoOrFail();
    }

    public function create(string $name): CreatedList
    {
        /** @var CreatedList */
        return $this->connector
            ->send(new CreateOrganizationListRequest($name))
            ->dtoOrFail();
    }

    /**
     * @param  list<int>  $organizationIds
     * @param  list<string>  $organizationSlugs
     */
    public function addOrganizations(int $listId, array $organizationIds = [], array $organizationSlugs = []): AddOrganizationsResponse
    {
        /** @var AddOrganizationsResponse */
        return $this->connector
            ->send(new AddOrganizationsToListRequest($listId, $organizationIds, $organizationSlugs))
            ->dtoOrFail();
    }

    /**
     * Include or exclude the list's accounts from future Signals delivery.
     */
    public function setIncludeInSignals(int $listId, bool $includeInSignals): OrganizationListSignalsSetting
    {
        /** @var OrganizationListSignalsSetting */
        return $this->connector
            ->send(new SetOrganizationListSignalsRequest($listId, $includeInSignals))
            ->dtoOrFail();
    }

    /**
     * Soft-delete (`true`) or restore (`false`) a list.
     */
    public function setDeleted(int $listId, bool $deleted): OrganizationListDeletedStatus
    {
        /** @var OrganizationListDeletedStatus */
        return $this->connector
            ->send(new SetOrganizationListDeletedRequest($listId, $deleted))
            ->dtoOrFail();
    }
}
