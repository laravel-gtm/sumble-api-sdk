<?php

declare(strict_types=1);

use LaravelGtm\SumbleSdk\Enums\AsyncRequestStatus;
use LaravelGtm\SumbleSdk\Enums\PersonAttribute;
use LaravelGtm\SumbleSdk\Enums\RelatedPeopleDirection;
use LaravelGtm\SumbleSdk\Exceptions\AsyncRequestFailedException;
use LaravelGtm\SumbleSdk\Requests\People\PeopleRequest;
use LaravelGtm\SumbleSdk\Responses\People\PeopleResponse;
use LaravelGtm\SumbleSdk\ValueObjects\PeopleFilter;
use LaravelGtm\SumbleSdk\ValueObjects\PersonInput;
use LaravelGtm\SumbleSdk\ValueObjects\RelatedPeopleSelection;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('starts an async enrich job and returns the pending response', function (): void {
    $mockClient = new MockClient([
        PeopleRequest::class => MockResponse::make([
            'id' => '660e8400-e29b-41d4-a716-446655440000',
            'credits_used' => 0,
            'credits_remaining' => 6571,
            'request_id' => '019d-abc',
            'status' => 'pending',
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->people()->enrich(
        [PersonInput::email('lou@sumble.com'), PersonInput::linkedinUrl('https://www.linkedin.com/in/someone')],
        attributes: [PersonAttribute::Name, PersonAttribute::JobTitle, PersonAttribute::Email],
        relatedPeople: new RelatedPeopleSelection(
            direction: [RelatedPeopleDirection::Managers],
            attributes: [PersonAttribute::Name, PersonAttribute::Confidence],
        ),
    );

    expect($response)->toBeInstanceOf(PeopleResponse::class)
        ->and($response->requestId)->toBe('019d-abc')
        ->and($response->status)->toBe(AsyncRequestStatus::Pending)
        ->and($response->isTerminal())->toBeFalse()
        ->and($response->people)->toBeNull();

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body['people'])->toBe([
        ['email' => 'lou@sumble.com'],
        ['linkedin_url' => 'https://www.linkedin.com/in/someone'],
    ])
        ->and($body['select']['attributes'])->toBe(['name', 'job_title', 'email'])
        ->and($body['select']['related_people'])->toBe([
            'direction' => ['managers'],
            'attributes' => ['name', 'confidence'],
        ])
        ->and($body)->not->toHaveKey('limit');
});

it('polls an async request and hydrates the succeeded result', function (): void {
    $mockClient = new MockClient([
        PeopleRequest::class => MockResponse::make([
            'id' => '660e8400-e29b-41d4-a716-446655440001',
            'credits_used' => 4,
            'credits_remaining' => 6567,
            'request_id' => '019d-abc',
            'status' => 'succeeded',
            'matched_count' => 1,
            'total' => 1,
            'people' => [
                [
                    'input' => ['email' => 'lou@sumble.com'],
                    'person_id' => 1001,
                    'sumble_url' => 'https://sumble.com/people/1001',
                    'attributes' => [
                        'name' => 'Lou Example',
                        'job_title' => 'CTO',
                        'email' => 'lou@sumble.com',
                        'current_employer' => [
                            'organization_id' => 42,
                            'name' => 'Sumble',
                            'start_date' => '2023-01',
                        ],
                        'technologies' => [
                            ['name' => 'Python', 'slug' => 'python'],
                        ],
                        'person_score' => [
                            'value' => 87.5,
                            'skill_contribution' => 40.0,
                            'job_function_contribution' => 30.0,
                            'seniority_contribution' => 17.5,
                            'matched_features' => [
                                ['name' => 'Python', 'slug' => 'python', 'match_type' => 'technology', 'contribution' => 40.0],
                            ],
                        ],
                    ],
                    'related_people' => [
                        'managers' => [
                            [
                                'person_id' => 2002,
                                'sumble_url' => 'https://sumble.com/people/2002',
                                'confidence' => [
                                    'score' => 0.9,
                                    'technology_contribution' => 0.4,
                                    'job_function_contribution' => 0.2,
                                    'team_contribution' => 0.1,
                                    'location_contribution' => 0.1,
                                    'title_similarity_contribution' => 0.1,
                                    'matched_features' => [
                                        ['match_type' => 'technology', 'name' => 'Python', 'slug' => 'python', 'contribution' => 0.4],
                                    ],
                                ],
                                'attributes' => ['name' => 'Boss Person'],
                            ],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->people()->poll('019d-abc');

    expect($response->succeeded())->toBeTrue()
        ->and($response->matchedCount)->toBe(1)
        ->and($response->people)->toHaveCount(1);

    $person = $response->people[0] ?? null;
    $technologies = $person->attributes->technologies ?? [];
    $managers = $person->relatedPeople->managers ?? [];

    expect($person?->matched())->toBeTrue()
        ->and($person?->personId)->toBe(1001)
        ->and($person?->attributes?->name)->toBe('Lou Example')
        ->and($person?->attributes?->currentEmployer?->organizationId)->toBe(42)
        ->and($technologies[0]->slug)->toBe('python')
        ->and($person?->attributes?->personScore?->value)->toBe(87.5)
        ->and($managers[0]->attributes?->name)->toBe('Boss Person')
        ->and($managers[0]->confidence?->score)->toBe(0.9)
        ->and($person?->relatedPeople?->directReports)->toBeNull();

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body)->toBe(['request_id' => '019d-abc']);
});

it('searches people within organizations', function (): void {
    $mockClient = new MockClient([
        PeopleRequest::class => MockResponse::make([
            'id' => '660e8400-e29b-41d4-a716-446655440002',
            'credits_used' => 0,
            'credits_remaining' => 6567,
            'request_id' => '019d-def',
            'status' => 'pending',
        ], 200),
    ]);

    sumbleSdk($mockClient)->people()->search(
        new PeopleFilter(
            organizationIds: [42],
            organizationListId: 7,
            query: "job_function EQ 'Engineering'",
        ),
        attributes: 'all',
        limit: 50,
    );

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body['filter'])->toBe([
        'organization_ids' => [42],
        'organization_list_id' => 7,
        'query' => ['query' => "job_function EQ 'Engineering'"],
    ])
        ->and($body['select']['attributes'])->toBe('all')
        ->and($body['limit'])->toBe(50);
});

it('waits for an async request until it succeeds', function (): void {
    $mockClient = new MockClient([
        PeopleRequest::class => MockResponse::make([
            'id' => '660e8400-e29b-41d4-a716-446655440003',
            'credits_used' => 2,
            'credits_remaining' => 6565,
            'request_id' => '019d-ghi',
            'status' => 'succeeded',
            'total' => 0,
            'people' => [],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->people()->wait('019d-ghi');

    expect($response->succeeded())->toBeTrue()
        ->and($response->people)->toBe([]);
});

it('throws when a waited async request fails', function (): void {
    $mockClient = new MockClient([
        PeopleRequest::class => MockResponse::make([
            'id' => '660e8400-e29b-41d4-a716-446655440004',
            'credits_used' => 0,
            'credits_remaining' => 6565,
            'request_id' => '019d-bad',
            'status' => 'failed',
        ], 200),
    ]);

    sumbleSdk($mockClient)->people()->wait('019d-bad');
})->throws(AsyncRequestFailedException::class);

it('rejects polling combined with a people list', function (): void {
    new PeopleRequest(people: [PersonInput::id(1)], requestId: '019d');
})->throws(InvalidArgumentException::class);

it('rejects providing both people and a filter', function (): void {
    new PeopleRequest(
        people: [PersonInput::id(1)],
        filter: new PeopleFilter(organizationIds: [42]),
    );
})->throws(InvalidArgumentException::class);

it('requires person inputs to carry an identifier', function (): void {
    new PersonInput;
})->throws(InvalidArgumentException::class);

it('requires people filters to be organization-scoped', function (): void {
    new PeopleFilter(query: "job_function EQ 'Sales'");
})->throws(InvalidArgumentException::class);
