<?php

declare(strict_types=1);

use LaravelGtm\SumbleSdk\Enums\EntityType;
use LaravelGtm\SumbleSdk\Enums\OrganizationAttribute;
use LaravelGtm\SumbleSdk\Requests\EnrichPersonRequest;
use LaravelGtm\SumbleSdk\Requests\FindPeopleRequest;
use LaravelGtm\SumbleSdk\Requests\GetOrganizationsRequest;
use LaravelGtm\SumbleSdk\Responses\EnrichPersonResponse;
use LaravelGtm\SumbleSdk\Responses\FindPeopleResponse;
use LaravelGtm\SumbleSdk\Responses\OrganizationsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\EntitySelection;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('resolves an account by domain with attributes and entity metrics', function (): void {
    $mockClient = new MockClient([
        GetOrganizationsRequest::class => MockResponse::make([
            'id' => '550e8400-e29b-41d4-a716-446655440000',
            'credits_used' => 3,
            'credits_remaining' => 6571,
            'matched_count' => 1,
            'total' => 1,
            'source_data_url' => 'https://sumble.com/exports/abc',
            'organizations' => [
                [
                    'input' => ['url' => 'laravel.com'],
                    'attributes' => [
                        'id' => 42,
                        'name' => 'Laravel',
                        'url' => 'laravel.com',
                        'employee_count' => 120,
                        'industry' => 'Software',
                    ],
                    'entities' => [
                        [
                            'type' => 'technology',
                            'term' => 'Laravel',
                            'job_post_count' => 18,
                            'job_post_used_count' => 12,
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->findAccountByDomain('laravel.com', [
        OrganizationAttribute::Name,
        OrganizationAttribute::EmployeeCount,
        OrganizationAttribute::Industry,
    ], [
        new EntitySelection(EntityType::Technology, 'Laravel', ['job_post_count', 'job_post_used_count']),
    ]);

    expect($response)->toBeInstanceOf(OrganizationsResponse::class)
        ->and($response->creditsUsed)->toBe(3)
        ->and($response->creditsRemaining)->toBe(6571)
        ->and($response->organizations)->toHaveCount(1);

    $row = $response->organizations[0];
    expect($row->attributes?->id)->toBe(42)
        ->and($row->attributes?->name)->toBe('Laravel')
        ->and($row->attributes?->employeeCount)->toBe(120)
        ->and($row->entities)->toHaveCount(1)
        ->and($row->entities[0]->term)->toBe('Laravel')
        ->and($row->entities[0]->jobPostCount)->toBe(18);

    $mockClient->assertSent(GetOrganizationsRequest::class);
});

it('finds additional people at an account', function (): void {
    $mockClient = new MockClient([
        FindPeopleRequest::class => MockResponse::make([
            'id' => '660e8400-e29b-41d4-a716-446655440000',
            'credits_used' => 3,
            'credits_remaining' => 6568,
            'organization' => [
                'id' => 42,
                'slug' => 'laravel',
                'name' => 'Laravel',
                'domain' => 'laravel.com',
            ],
            'people_count' => 2,
            'people_data_url' => 'https://sumble.com/exports/people',
            'people' => [
                [
                    'id' => 1001,
                    'url' => 'https://sumble.com/people/1001',
                    'linkedin_url' => 'https://linkedin.com/in/one',
                    'name' => 'Person One',
                    'job_title' => 'Engineer',
                    'job_function' => 'Engineering',
                    'job_level' => 'Senior',
                    'location' => 'Remote',
                    'country' => 'United States',
                    'start_date' => '2023-01',
                    'country_code' => 'US',
                ],
                [
                    'id' => 1002,
                    'url' => 'https://sumble.com/people/1002',
                    'linkedin_url' => null,
                    'name' => 'Person Two',
                    'job_title' => null,
                    'job_function' => null,
                    'job_level' => null,
                    'location' => null,
                    'country' => null,
                    'start_date' => null,
                    'country_code' => null,
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->findPeople(domain: 'laravel.com', limit: 3);

    expect($response)->toBeInstanceOf(FindPeopleResponse::class)
        ->and($response->organization->name)->toBe('Laravel')
        ->and($response->peopleCount)->toBe(2)
        ->and($response->people)->toHaveCount(2)
        ->and($response->people[0]->id)->toBe(1001)
        ->and($response->people[0]->name)->toBe('Person One')
        ->and($response->people[1]->jobTitle)->toBeNull();

    $mockClient->assertSent(FindPeopleRequest::class);
});

it('enriches a person with contact information', function (): void {
    $mockClient = new MockClient([
        EnrichPersonRequest::class => MockResponse::make([
            'id' => '770e8400-e29b-41d4-a716-446655440000',
            'credits_used' => 10,
            'credits_remaining' => 6558,
            'url' => 'https://sumble.com/people/1001',
            'linkedin_url' => 'https://linkedin.com/in/one',
            'contact_info' => [
                'emails' => ['person@laravel.com'],
                'phone' => null,
            ],
            'cached' => false,
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->enrichPerson(1001, includeEmail: true);

    expect($response)->toBeInstanceOf(EnrichPersonResponse::class)
        ->and($response->creditsUsed)->toBe(10)
        ->and($response->cached)->toBeFalse()
        ->and($response->contactInfo?->emails)->toBe(['person@laravel.com'])
        ->and($response->contactInfo?->phone)->toBeNull();

    $mockClient->assertSent(EnrichPersonRequest::class);
});
