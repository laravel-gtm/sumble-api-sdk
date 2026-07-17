<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Resources;

use LaravelGtm\SumbleSdk\Requests\ContactLists\AddPeopleToContactListRequest;
use LaravelGtm\SumbleSdk\Requests\ContactLists\CreateContactListRequest;
use LaravelGtm\SumbleSdk\Requests\ContactLists\GetContactListRequest;
use LaravelGtm\SumbleSdk\Requests\ContactLists\ListContactListsRequest;
use LaravelGtm\SumbleSdk\Responses\Lists\AddContactsResponse;
use LaravelGtm\SumbleSdk\Responses\Lists\ContactListResponse;
use LaravelGtm\SumbleSdk\Responses\Lists\ContactListsResponse;
use LaravelGtm\SumbleSdk\Responses\Lists\CreatedList;

/**
 * `/contact-lists` endpoints: create, manage, and access saved people lists.
 * Reads cost 1 credit per list/person returned; writes are free.
 */
class ContactListsResource extends Resource
{
    public function all(): ContactListsResponse
    {
        /** @var ContactListsResponse */
        return $this->connector
            ->send(new ListContactListsRequest)
            ->dtoOrFail();
    }

    public function get(int $listId): ContactListResponse
    {
        /** @var ContactListResponse */
        return $this->connector
            ->send(new GetContactListRequest($listId))
            ->dtoOrFail();
    }

    public function create(string $name): CreatedList
    {
        /** @var CreatedList */
        return $this->connector
            ->send(new CreateContactListRequest($name))
            ->dtoOrFail();
    }

    /**
     * @param  list<int>  $personIds
     */
    public function addPeople(int $listId, array $personIds): AddContactsResponse
    {
        /** @var AddContactsResponse */
        return $this->connector
            ->send(new AddPeopleToContactListRequest($listId, $personIds))
            ->dtoOrFail();
    }
}
