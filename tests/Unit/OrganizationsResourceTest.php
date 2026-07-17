<?php

declare(strict_types=1);

use LaravelGtm\SumbleSdk\Enums\EntityType;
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
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('matches organizations with attributes and entity metrics', function (): void {
    $mockClient = new MockClient([
        OrganizationsRequest::class => MockResponse::make([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'credits_used' => 6,
            'credits_remaining' => 6571,
            'matched_count' => 1,
            'total' => 1,
            'organizations' => [
                [
                    'input' => ['url' => 'laravel.com'],
                    'attributes' => [
                        'id' => 42,
                        'name' => 'Laravel',
                        'employee_count' => 120,
                        'industry' => 'Software',
                        'funding_last_round_type' => 'series_a',
                    ],
                    'entities' => [
                        [
                            'type' => 'technology',
                            'term' => 'laravel',
                            'job_post_count' => 18,
                            'job_post_used_count' => 12,
                            'job_post_count_url' => 'https://sumble.com/org/laravel/jobs?tech=laravel',
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->organizations()->match(
        [OrganizationInput::domain('laravel.com')],
        attributes: [OrganizationAttribute::Name, OrganizationAttribute::EmployeeCount],
        entities: [new EntitySelection(EntityType::Technology, 'laravel', ['job_post_count', 'job_post_used_count'])],
    );

    expect($response)->toBeInstanceOf(OrganizationsResponse::class)
        ->and($response->creditsUsed)->toBe(6)
        ->and($response->matchedCount)->toBe(1)
        ->and($response->organizations)->toHaveCount(1);

    $row = $response->organizations[0];
    expect($row->input?->url)->toBe('laravel.com')
        ->and($row->attributes?->name)->toBe('Laravel')
        ->and($row->attributes?->fundingLastRoundType)->toBe('series_a')
        ->and($row->entities[0]->jobPostUsedCount)->toBe(12);

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body['organizations'])->toBe([['url' => 'laravel.com']])
        ->and($body['select']['attributes'])->toBe(['name', 'employee_count'])
        ->and($body['select']['entities'][0]['metrics'])->toBe(['job_post_count', 'job_post_used_count'])
        ->and($body)->not->toHaveKey('filter');
});

it('searches organizations with an advanced query and parameterized sort', function (): void {
    $mockClient = new MockClient([
        OrganizationsRequest::class => MockResponse::make([
            'id' => '550e8400-e29b-41d4-a716-446655440001',
            'credits_used' => 2,
            'credits_remaining' => 6569,
            'total' => 240,
            'organizations' => [
                ['attributes' => ['id' => 7, 'name' => 'Acme']],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->organizations()->search(
        "technology EQ 'kubernetes' AND country EQ 'US'",
        attributes: [OrganizationAttribute::Name],
        limit: 25,
        offset: 50,
        orderBy: OrganizationOrderBy::PeopleConcentration,
        orderByJobFunction: 'Engineering',
    );

    expect($response->total)->toBe(240)
        ->and($response->organizations[0]->attributes?->name)->toBe('Acme');

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body['filter'])->toBe(['query' => "technology EQ 'kubernetes' AND country EQ 'US'"])
        ->and($body['limit'])->toBe(25)
        ->and($body['offset'])->toBe(50)
        ->and($body['order_by_column'])->toBe('people_concentration')
        ->and($body['order_by_job_function'])->toBe('Engineering')
        ->and($body)->not->toHaveKey('organizations');
});

it('rejects providing both organizations and a filter query', function (): void {
    new OrganizationsRequest(
        organizations: [OrganizationInput::domain('laravel.com')],
        filterQuery: "technology EQ 'laravel'",
    );
})->throws(InvalidArgumentException::class);

it('rejects providing neither organizations nor a filter query', function (): void {
    new OrganizationsRequest;
})->throws(InvalidArgumentException::class);

it('fetches organization signals filtered by technology slugs', function (): void {
    $mockClient = new MockClient([
        OrganizationSignalsRequest::class => MockResponse::make([
            'id' => '550e8400-e29b-41d4-a716-446655440002',
            'credits_used' => 2,
            'credits_remaining' => 6567,
            'signals' => [
                [
                    'signal_id' => 123,
                    'title' => 'New Kubernetes job post',
                    'date' => '2026-07-01T00:00:00Z',
                    'display_type' => 'tech_mention',
                    'priority' => 'high',
                    'matched_technologies' => [
                        ['name' => 'Kubernetes', 'slug' => 'kubernetes'],
                    ],
                    'suggested_contacts' => [
                        'people' => [
                            ['person_id' => 9, 'name' => 'Sam Lee', 'title' => 'VP Eng', 'score' => 9.5],
                        ],
                        'sumble_url' => 'https://sumble.com/people?job=1',
                    ],
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->organizations()->signals(1726684, [
        'kubernetes',
        'amazon-web-services',
    ]);

    expect($response)->toBeInstanceOf(SignalsResponse::class)
        ->and($response->signals)->toHaveCount(1)
        ->and($response->signals[0]->title)->toBe('New Kubernetes job post')
        ->and($response->signals[0]->matchedTechnologies)->toHaveCount(1)
        ->and($response->signals[0]->suggestedContacts?->people[0]->name)->toBe('Sam Lee');

    $pendingRequest = $mockClient->getLastPendingRequest();
    expect($pendingRequest?->getUrl())->toContain('/organizations/1726684/signals')
        ->and($pendingRequest?->getUrl())->toContain('technology_slugs=kubernetes')
        ->and($pendingRequest?->getUrl())->toContain('technology_slugs=amazon-web-services')
        ->and(substr_count((string) $pendingRequest?->getUrl(), 'technology_slugs='))->toBe(2);
});

it('fetches a completed intelligence brief', function (): void {
    $mockClient = new MockClient([
        IntelligenceBriefRequest::class => MockResponse::make([
            'id' => '550e8400-e29b-41d4-a716-446655440003',
            'credits_used' => 50,
            'credits_remaining' => 6517,
            'organization_id' => 42,
            'organization_slug' => 'laravel',
            'title' => 'Laravel account brief',
            'body' => 'Laravel is hiring platform engineers...',
            'sumble_url' => 'https://sumble.com/org/laravel/brief',
        ], 200),
    ]);

    $brief = sumbleSdk($mockClient)->organizations()->intelligenceBrief(42);

    expect($brief)->toBeInstanceOf(IntelligenceBriefResponse::class)
        ->and($brief->pending)->toBeFalse()
        ->and($brief->creditsUsed)->toBe(50)
        ->and($brief->title)->toBe('Laravel account brief');
});

it('reports a pending intelligence brief with the retry-after interval', function (): void {
    $mockClient = new MockClient([
        IntelligenceBriefRequest::class => MockResponse::make([
            'status' => 'pending',
            'organization_id' => 42,
            'organization_slug' => 'laravel',
            'message' => 'Brief is being generated',
        ], 202, ['Retry-After' => '30']),
    ]);

    $brief = sumbleSdk($mockClient)->organizations()->intelligenceBrief(42);

    expect($brief->pending)->toBeTrue()
        ->and($brief->retryAfterSeconds)->toBe(30)
        ->and($brief->message)->toBe('Brief is being generated')
        ->and($brief->title)->toBeNull();
});
