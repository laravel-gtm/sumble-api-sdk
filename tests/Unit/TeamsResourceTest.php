<?php

declare(strict_types=1);

use LaravelGtm\SumbleSdk\Enums\JobPostComponent;
use LaravelGtm\SumbleSdk\Enums\PersonAttribute;
use LaravelGtm\SumbleSdk\Enums\TeamAttribute;
use LaravelGtm\SumbleSdk\Enums\TeamsOrderBy;
use LaravelGtm\SumbleSdk\Requests\Teams\TeamsRequest;
use LaravelGtm\SumbleSdk\Responses\Teams\TeamsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\JobPostsSelection;
use LaravelGtm\SumbleSdk\ValueObjects\TeamRelatedPeopleSelection;
use LaravelGtm\SumbleSdk\ValueObjects\TeamsFilter;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('matches teams by id with attributes, related people, and job posts', function (): void {
    $mockClient = new MockClient([
        TeamsRequest::class => MockResponse::make([
            'id' => '880e8400-e29b-41d4-a716-446655440000',
            'credits_used' => 8,
            'credits_remaining' => 6550,
            'matched_count' => 1,
            'total' => 1,
            'teams' => [
                [
                    'input' => 9,
                    'team_id' => 9,
                    'name' => 'Platform Engineering',
                    'sumble_url' => 'https://sumble.com/teams/9',
                    'attributes' => [
                        'organization' => ['organization_id' => 42, 'name' => 'Laravel'],
                        'breadcrumbs' => [
                            ['team_id' => 1, 'name' => 'Engineering', 'slug' => 'engineering'],
                            ['team_id' => 9, 'name' => 'Platform Engineering', 'slug' => 'platform-engineering'],
                        ],
                        'jobs_count' => 14,
                        'technology_list' => [
                            ['name' => 'Kubernetes', 'slug' => 'kubernetes', 'used' => true, 'jobs_count' => 11],
                        ],
                        'job_function_list' => [
                            ['name' => 'Engineering', 'slug' => 'engineering', 'jobs_count' => 14],
                        ],
                        'location_list' => [
                            ['name' => 'Remote', 'jobs_count' => 10],
                        ],
                        'first_activity' => '2024-02-01T00:00:00Z',
                        'last_activity' => '2026-07-01T00:00:00Z',
                        'score' => [
                            'value' => 91.0,
                            'fit' => 'Great',
                            'components' => [
                                ['name' => 'Kubernetes', 'slug' => 'kubernetes', 'match_type' => 'technology', 'contribution' => 55.0],
                            ],
                        ],
                    ],
                    'related_people' => [
                        [
                            'person_id' => 4004,
                            'sumble_url' => 'https://sumble.com/people/4004',
                            'confidence' => [
                                'score' => 0.82,
                                'matched_features' => [
                                    ['match_type' => 'team', 'name' => 'Platform Engineering', 'is_parent' => false, 'score' => 0.5],
                                ],
                            ],
                            'attributes' => ['name' => 'Team Member'],
                        ],
                    ],
                    'job_posts' => [
                        [
                            'job_id' => 555,
                            'sumble_url' => 'https://sumble.com/jobs/555',
                            'attributes' => ['title' => 'Senior Platform Engineer', 'location' => 'Remote'],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->teams()->match(
        [9],
        attributes: [TeamAttribute::Organization, TeamAttribute::Breadcrumbs, TeamAttribute::JobsCount, TeamAttribute::Score],
        relatedPeople: new TeamRelatedPeopleSelection(
            attributes: [PersonAttribute::Name, PersonAttribute::Confidence],
            maxPerTeam: 5,
        ),
        jobPosts: new JobPostsSelection(
            components: [JobPostComponent::JobDetails],
            maxPerTeam: 3,
            since: '2026-01-01',
        ),
    );

    expect($response)->toBeInstanceOf(TeamsResponse::class)
        ->and($response->teams)->toHaveCount(1);

    $team = $response->teams[0];
    $technologyList = $team->attributes->technologyList ?? [];
    $relatedPeople = $team->relatedPeople ?? [];
    $jobPosts = $team->jobPosts ?? [];

    expect($team->matched())->toBeTrue()
        ->and($team->name)->toBe('Platform Engineering')
        ->and($team->attributes?->breadcrumbs)->toHaveCount(2)
        ->and($technologyList[0]->jobsCount)->toBe(11)
        ->and($team->attributes?->score?->fit)->toBe('Great')
        ->and($relatedPeople[0]->confidence?->score)->toBe(0.82)
        ->and($jobPosts[0]->attributes?->title)->toBe('Senior Platform Engineer');

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body['teams'])->toBe([9])
        ->and($body['select']['attributes'])->toBe(['organization', 'breadcrumbs', 'jobs_count', 'score'])
        ->and($body['select']['related_people'])->toBe(['attributes' => ['name', 'confidence'], 'max_per_team' => 5])
        ->and($body['select']['job_posts'])->toBe([
            'components' => ['job_details'],
            'max_per_team' => 3,
            'since' => '2026-01-01',
        ]);
});

it('searches teams within organizations with ordering', function (): void {
    $mockClient = new MockClient([
        TeamsRequest::class => MockResponse::make([
            'id' => '880e8400-e29b-41d4-a716-446655440001',
            'credits_used' => 2,
            'credits_remaining' => 6548,
            'total' => 12,
            'teams' => [
                ['team_id' => 9, 'name' => 'Platform Engineering', 'sumble_url' => 'https://sumble.com/teams/9'],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->teams()->search(
        new TeamsFilter(
            organizationIds: [42],
            query: "technology EQ 'kubernetes'",
            since: '2026-01-01',
        ),
        attributes: 'all',
        orderBy: TeamsOrderBy::LastActivity,
    );

    expect($response->total)->toBe(12);

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body['filter'])->toBe([
        'organization_ids' => [42],
        'query' => ['query' => "technology EQ 'kubernetes'"],
        'since' => '2026-01-01',
    ])
        ->and($body['order_by_column'])->toBe('last_activity');
});

it('requires team filters to include organizations', function (): void {
    new TeamsFilter(organizationIds: []);
})->throws(InvalidArgumentException::class);
