<?php

declare(strict_types=1);

use LaravelGtm\SumbleSdk\Requests\ContactLists\AddPeopleToContactListRequest;
use LaravelGtm\SumbleSdk\Requests\ContactLists\CreateContactListRequest;
use LaravelGtm\SumbleSdk\Requests\ContactLists\GetContactListRequest;
use LaravelGtm\SumbleSdk\Requests\ContactLists\ListContactListsRequest;
use LaravelGtm\SumbleSdk\Requests\OrganizationLists\AddOrganizationsToListRequest;
use LaravelGtm\SumbleSdk\Requests\OrganizationLists\CreateOrganizationListRequest;
use LaravelGtm\SumbleSdk\Requests\OrganizationLists\GetOrganizationListRequest;
use LaravelGtm\SumbleSdk\Requests\OrganizationLists\ListOrganizationListsRequest;
use LaravelGtm\SumbleSdk\Requests\OrganizationLists\SetOrganizationListDeletedRequest;
use LaravelGtm\SumbleSdk\Requests\OrganizationLists\SetOrganizationListSignalsRequest;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('lists organization lists including deleted ones', function (): void {
    $mockClient = new MockClient([
        ListOrganizationListsRequest::class => MockResponse::make([
            'id' => 'bb0e8400-e29b-41d4-a716-446655440000',
            'credits_used' => 2,
            'credits_remaining' => 6540,
            'organization_lists' => [
                [
                    'id' => 4,
                    'name' => 'Target accounts',
                    'url' => 'https://sumble.com/lists/4',
                    'organizations_count' => 120,
                    'type' => 'user',
                    'read_only' => false,
                    'deletable' => true,
                    'deleted' => false,
                    'include_in_signals' => true,
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->organizationLists()->all(includeDeleted: true);

    expect($response->organizationLists)->toHaveCount(1)
        ->and($response->organizationLists[0]->name)->toBe('Target accounts')
        ->and($response->organizationLists[0]->includeInSignals)->toBeTrue();

    expect($mockClient->getLastPendingRequest()?->query()->all())->toBe(['include_deleted' => 'true']);
});

it('gets an organization list with its organizations', function (): void {
    $mockClient = new MockClient([
        GetOrganizationListRequest::class => MockResponse::make([
            'id' => 'bb0e8400-e29b-41d4-a716-446655440001',
            'credits_used' => 2,
            'credits_remaining' => 6538,
            'list_info' => [
                'id' => 4,
                'name' => 'Target accounts',
                'url' => 'https://sumble.com/lists/4',
                'organizations_count' => 2,
                'type' => 'user',
                'read_only' => false,
                'deletable' => true,
            ],
            'organizations' => [
                [
                    'id' => 42,
                    'name' => 'Laravel',
                    'slug' => 'laravel',
                    'sumble_url' => 'https://sumble.com/org/laravel',
                    'url' => 'laravel.com',
                    'employee_count' => 120,
                    'account_status' => 'customer',
                    'crm_url' => 'https://app.hubspot.com/contacts/1/company/2',
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->organizationLists()->get(4);

    expect($response->listInfo->id)->toBe(4)
        ->and($response->organizations[0]->accountStatus)->toBe('customer')
        ->and($response->organizations[0]->crmUrl)->toContain('hubspot');

    expect($mockClient->getLastPendingRequest()?->getUrl())->toContain('/organization-lists/4');
});

it('creates an organization list and adds organizations', function (): void {
    $mockClient = new MockClient([
        CreateOrganizationListRequest::class => MockResponse::make([
            'id' => 9,
            'name' => 'New list',
            'url' => 'https://sumble.com/lists/9',
        ], 200),
        AddOrganizationsToListRequest::class => MockResponse::make([
            'added' => [42],
            'failed_ids' => [999],
            'failed_slugs' => ['nope'],
        ], 200),
    ]);

    $sdk = sumbleSdk($mockClient);

    $created = $sdk->organizationLists()->create('New list');
    expect($created->id)->toBe(9);

    $added = $sdk->organizationLists()->addOrganizations(9, organizationIds: [42, 999], organizationSlugs: ['nope']);
    expect($added->added)->toBe([42])
        ->and($added->failedIds)->toBe([999])
        ->and($added->failedSlugs)->toBe(['nope']);

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body)->toBe([
        'organization_ids' => [42, 999],
        'organization_slugs' => ['nope'],
    ]);
});

it('toggles a list signals setting and deleted status', function (): void {
    $mockClient = new MockClient([
        SetOrganizationListSignalsRequest::class => MockResponse::make([
            'id' => 4,
            'include_in_signals' => false,
        ], 200),
        SetOrganizationListDeletedRequest::class => MockResponse::make([
            'id' => 4,
            'deleted' => true,
        ], 200),
    ]);

    $sdk = sumbleSdk($mockClient);

    expect($sdk->organizationLists()->setIncludeInSignals(4, false)->includeInSignals)->toBeFalse()
        ->and($sdk->organizationLists()->setDeleted(4, true)->deleted)->toBeTrue();
});

it('lists, creates, reads, and appends to contact lists', function (): void {
    $mockClient = new MockClient([
        ListContactListsRequest::class => MockResponse::make([
            'id' => 'cc0e8400-e29b-41d4-a716-446655440000',
            'credits_used' => 1,
            'credits_remaining' => 6536,
            'contact_lists' => [
                ['id' => 3, 'name' => 'Champions', 'people_count' => 12, 'url' => 'https://sumble.com/contact-lists/3'],
            ],
        ], 200),
        CreateContactListRequest::class => MockResponse::make([
            'id' => 5,
            'name' => 'Outreach Q3',
            'url' => 'https://sumble.com/contact-lists/5',
        ], 200),
        GetContactListRequest::class => MockResponse::make([
            'id' => 'cc0e8400-e29b-41d4-a716-446655440001',
            'credits_used' => 1,
            'credits_remaining' => 6535,
            'list_info' => ['id' => 3, 'name' => 'Champions', 'people_count' => 1, 'url' => 'https://sumble.com/contact-lists/3'],
            'people' => [
                [
                    'id' => 1001,
                    'url' => 'https://sumble.com/people/1001',
                    'name' => 'Lou Example',
                    'job_title' => 'CTO',
                    'job_function_name' => 'Engineering',
                    'job_function_slug' => 'engineering',
                    'organization_id' => 42,
                    'organization_name' => 'Sumble',
                    'contact_info' => [
                        'emails' => ['lou@sumble.com'],
                        'phone' => null,
                        'requested' => ['email' => true, 'phone' => false],
                    ],
                ],
            ],
        ], 200),
        AddPeopleToContactListRequest::class => MockResponse::make([
            'url' => 'https://sumble.com/contact-lists/3',
            'added' => 2,
            'already_on_list' => 1,
        ], 200),
    ]);

    $sdk = sumbleSdk($mockClient);

    expect($sdk->contactLists()->all()->contactLists[0]->peopleCount)->toBe(12)
        ->and($sdk->contactLists()->create('Outreach Q3')->id)->toBe(5);

    $list = $sdk->contactLists()->get(3);
    expect($list->people[0]->contactInfo?->emails)->toBe(['lou@sumble.com'])
        ->and($list->people[0]->contactInfo?->emailRequested)->toBeTrue()
        ->and($list->people[0]->contactInfo?->phoneRequested)->toBeFalse();

    $added = $sdk->contactLists()->addPeople(3, [1001, 1002, 1003]);
    expect($added->added)->toBe(2)
        ->and($added->alreadyOnList)->toBe(1);

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body)->toBe(['people_ids' => [1001, 1002, 1003]]);
});
