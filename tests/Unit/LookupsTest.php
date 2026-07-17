<?php

declare(strict_types=1);

use LaravelGtm\SumbleSdk\Requests\Projects\LookupProjectsRequest;
use LaravelGtm\SumbleSdk\Requests\Technologies\FindTechnologiesRequest;
use LaravelGtm\SumbleSdk\Requests\Technologies\LookupTechnologiesRequest;
use LaravelGtm\SumbleSdk\Requests\Technologies\LookupTechnologyCategoriesRequest;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('finds technologies by name', function (): void {
    $mockClient = new MockClient([
        FindTechnologiesRequest::class => MockResponse::make([
            'id' => '990e8400-e29b-41d4-a716-446655440000',
            'credits_used' => 1,
            'credits_remaining' => 6547,
            'technologies' => [
                ['slug' => 'kubernetes', 'name' => 'Kubernetes', 'count' => 120345],
                ['slug' => 'kubeflow', 'name' => 'Kubeflow', 'count' => 4321],
            ],
            'total_count' => 12,
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->technologies()->find('kube');

    expect($response->technologies)->toHaveCount(2)
        ->and($response->technologies[0]->slug)->toBe('kubernetes')
        ->and($response->totalCount)->toBe(12);

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body)->toBe(['query' => 'kube']);
});

it('looks up technologies to canonical slugs with categories', function (): void {
    $mockClient = new MockClient([
        LookupTechnologiesRequest::class => MockResponse::make([
            'id' => '990e8400-e29b-41d4-a716-446655440001',
            'credits_used' => 1,
            'credits_remaining' => 6546,
            'matched_count' => 1,
            'results' => [
                [
                    'input' => 'k8s',
                    'technology' => [
                        'id' => 77,
                        'slug' => 'kubernetes',
                        'name' => 'Kubernetes',
                        'categories' => [
                            ['slug' => 'container-orchestration', 'name' => 'Container Orchestration', 'name_short' => 'Containers'],
                        ],
                    ],
                ],
                ['input' => 'not-a-tech', 'technology' => null],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->technologies()->lookup(['k8s', 'not-a-tech']);

    expect($response->matchedCount)->toBe(1)
        ->and($response->results[0]->technology?->slug)->toBe('kubernetes')
        ->and($response->results[0]->technology?->categories[0]->nameShort)->toBe('Containers')
        ->and($response->results[1]->technology)->toBeNull();
});

it('looks up technology categories with their technologies', function (): void {
    $mockClient = new MockClient([
        LookupTechnologyCategoriesRequest::class => MockResponse::make([
            'id' => '990e8400-e29b-41d4-a716-446655440002',
            'credits_used' => 1,
            'credits_remaining' => 6545,
            'matched_count' => 1,
            'results' => [
                [
                    'input' => 'cloud data warehouse',
                    'category' => [
                        'slug' => 'cloud-data-warehouse',
                        'name' => 'Cloud Data Warehouse',
                        'name_short' => 'CDW',
                        'technologies' => [
                            ['id' => 5, 'slug' => 'snowflake', 'name' => 'Snowflake'],
                            ['id' => 6, 'slug' => 'bigquery', 'name' => 'BigQuery'],
                        ],
                    ],
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->technologies()->lookupCategories(['cloud data warehouse']);

    expect($response->results[0]->category?->technologies)->toHaveCount(2)
        ->and($response->results[0]->category?->technologies[0]->slug)->toBe('snowflake');

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body)->toBe(['technology_categories' => ['cloud data warehouse']]);
});

it('looks up projects to canonical slugs', function (): void {
    $mockClient = new MockClient([
        LookupProjectsRequest::class => MockResponse::make([
            'id' => '990e8400-e29b-41d4-a716-446655440003',
            'credits_used' => 1,
            'credits_remaining' => 6544,
            'matched_count' => 1,
            'results' => [
                ['input' => 'cloud migration', 'project' => ['id' => 3, 'slug' => 'cloud-migration', 'name' => 'Cloud migration']],
                ['input' => 'unknown', 'project' => null],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->projects()->lookup(['cloud migration', 'unknown']);

    expect($response->matchedCount)->toBe(1)
        ->and($response->results[0]->project?->slug)->toBe('cloud-migration')
        ->and($response->results[1]->project)->toBeNull();
});

it('rejects empty lookup lists', function (): void {
    new LookupTechnologiesRequest([]);
})->throws(InvalidArgumentException::class);
