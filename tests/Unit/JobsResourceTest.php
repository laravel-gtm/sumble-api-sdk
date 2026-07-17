<?php

declare(strict_types=1);

use LaravelGtm\SumbleSdk\Enums\JobAttribute;
use LaravelGtm\SumbleSdk\Enums\PersonAttribute;
use LaravelGtm\SumbleSdk\Requests\Jobs\JobsRequest;
use LaravelGtm\SumbleSdk\Requests\Jobs\JobTitleLookupRequest;
use LaravelGtm\SumbleSdk\Responses\Jobs\JobsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\JobRelatedPeopleSelection;
use LaravelGtm\SumbleSdk\ValueObjects\JobsFilter;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('matches jobs by id with attributes and related people', function (): void {
    $mockClient = new MockClient([
        JobsRequest::class => MockResponse::make([
            'id' => '770e8400-e29b-41d4-a716-446655440000',
            'credits_used' => 6,
            'credits_remaining' => 6561,
            'matched_count' => 1,
            'total' => 1,
            'jobs' => [
                [
                    'input' => ['job_id' => 555],
                    'job_id' => 555,
                    'sumble_url' => 'https://sumble.com/jobs/555',
                    'attributes' => [
                        'title' => 'Senior Platform Engineer',
                        'location' => 'Remote',
                        'posted_date' => '2026-06-15T00:00:00Z',
                        'organization' => ['organization_id' => 42, 'name' => 'Laravel', 'domain' => 'laravel.com'],
                        'technologies' => [
                            ['name' => 'Kubernetes', 'slug' => 'kubernetes', 'used' => true],
                            ['name' => 'Terraform', 'slug' => 'terraform', 'used' => false],
                        ],
                        'teams' => [
                            ['team_id' => 9, 'name' => 'Platform', 'slug' => 'platform'],
                        ],
                        'job_functions' => [
                            ['name' => 'Engineering', 'slug' => 'engineering'],
                        ],
                        'job_levels' => [
                            ['name' => 'Senior'],
                        ],
                        'projects' => [
                            ['name' => 'Cloud migration', 'slug' => 'cloud-migration', 'goal' => 'Migrate to AWS'],
                        ],
                    ],
                    'related_people' => [
                        [
                            'person_id' => 3003,
                            'sumble_url' => 'https://sumble.com/people/3003',
                            'attributes' => ['name' => 'Hiring Manager', 'job_level' => 'Director'],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->jobs()->match(
        [555],
        attributes: [JobAttribute::Title, JobAttribute::Technologies],
        relatedPeople: new JobRelatedPeopleSelection(
            attributes: [PersonAttribute::Name, PersonAttribute::JobLevel],
            limit: 3,
            jobLevels: ['Director', 'VP'],
        ),
    );

    expect($response)->toBeInstanceOf(JobsResponse::class)
        ->and($response->jobs)->toHaveCount(1);

    $job = $response->jobs[0];
    $technologies = $job->attributes->technologies ?? [];
    $teams = $job->attributes->teams ?? [];
    $projects = $job->attributes->projects ?? [];
    $relatedPeople = $job->relatedPeople ?? [];

    expect($job->matched())->toBeTrue()
        ->and($job->inputJobId)->toBe(555)
        ->and($job->attributes?->title)->toBe('Senior Platform Engineer')
        ->and($job->attributes?->organization?->name)->toBe('Laravel')
        ->and($technologies[0]->used)->toBeTrue()
        ->and($teams[0]->teamId)->toBe(9)
        ->and($projects[0]->goal)->toBe('Migrate to AWS')
        ->and($relatedPeople)->toHaveCount(1)
        ->and($relatedPeople[0]->attributes?->name)->toBe('Hiring Manager');

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body['jobs'])->toBe([['job_id' => 555]])
        ->and($body['select']['attributes'])->toBe(['title', 'technologies'])
        ->and($body['select']['related_people']['limit'])->toBe(3)
        ->and($body['select']['related_people']['job_levels'])->toBe(['Director', 'VP'])
        ->and($body['select']['related_people']['sort_order'])->toBe('score');
});

it('searches jobs with a filter', function (): void {
    $mockClient = new MockClient([
        JobsRequest::class => MockResponse::make([
            'id' => '770e8400-e29b-41d4-a716-446655440001',
            'credits_used' => 2,
            'credits_remaining' => 6559,
            'total' => 87,
            'jobs' => [
                ['job_id' => 601, 'sumble_url' => 'https://sumble.com/jobs/601', 'attributes' => ['title' => 'SRE']],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->jobs()->search(
        new JobsFilter(organizationIds: [42, 43], query: "technology EQ 'kubernetes'"),
        attributes: 'all',
        limit: 5,
    );

    expect($response->total)->toBe(87);

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body['filter'])->toBe([
        'organization_ids' => [42, 43],
        'query' => ['query' => "technology EQ 'kubernetes'"],
    ])
        ->and($body['select']['attributes'])->toBe('all')
        ->and($body['limit'])->toBe(5);
});

it('rejects a jobs filter with no criteria', function (): void {
    new JobsFilter;
})->throws(InvalidArgumentException::class);

it('looks up job titles for functions and levels', function (): void {
    $mockClient = new MockClient([
        JobTitleLookupRequest::class => MockResponse::make([
            'id' => '770e8400-e29b-41d4-a716-446655440002',
            'credits_used' => 1,
            'credits_remaining' => 6558,
            'matched_count' => 1,
            'results' => [
                [
                    'input' => 'Senior Data Engineer',
                    'job_function' => ['id' => 12, 'slug' => 'data-engineering', 'name' => 'Data Engineering'],
                    'job_level' => ['id' => 4, 'name' => 'Senior', 'level_rank' => 4],
                ],
                [
                    'input' => 'Wizard of Nothing',
                    'job_function' => null,
                    'job_level' => null,
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->jobs()->lookupTitles(['Senior Data Engineer', 'Wizard of Nothing']);

    expect($response->matchedCount)->toBe(1)
        ->and($response->results)->toHaveCount(2)
        ->and($response->results[0]->jobFunction?->slug)->toBe('data-engineering')
        ->and($response->results[0]->jobLevel?->levelRank)->toBe(4)
        ->and($response->results[1]->jobFunction)->toBeNull();

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body)->toBe(['titles' => ['Senior Data Engineer', 'Wizard of Nothing']]);
});
