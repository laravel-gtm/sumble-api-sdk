<?php

declare(strict_types=1);

use LaravelGtm\SumbleSdk\Enums\SignalPriority;
use LaravelGtm\SumbleSdk\Requests\Signals\SearchPrioritySignalsRequest;
use LaravelGtm\SumbleSdk\Requests\Signals\SearchSignalsRequest;
use LaravelGtm\SumbleSdk\ValueObjects\PrioritySignalsFilter;
use LaravelGtm\SumbleSdk\ValueObjects\SignalsFilter;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;
use Saloon\Repositories\Body\JsonBodyRepository;

it('searches signals with a composed filter', function (): void {
    $mockClient = new MockClient([
        SearchSignalsRequest::class => MockResponse::make([
            'id' => 'aa0e8400-e29b-41d4-a716-446655440000',
            'credits_used' => 2,
            'credits_remaining' => 6542,
            'signals' => [
                [
                    'signal_id' => 321,
                    'title' => 'Champion moved to Acme',
                    'subtitle' => 'Started Jun 2026',
                    'date' => '2026-06-20T00:00:00Z',
                    'display_type' => 'champion_movement',
                    'person_id' => 12729201,
                    'organization_id' => 31,
                    'organization_name' => 'Acme',
                    'priority' => 'high',
                    'account_status' => 'prospect',
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->signals()->search(new SignalsFilter(
        organizationIds: [31],
        personIds: [12729201],
        technologySlugs: ['kubernetes'],
        jobFunctions: ['Engineering'],
        priorities: [SignalPriority::High],
        accountListIds: [4],
    ));

    expect($response->signals)->toHaveCount(1)
        ->and($response->signals[0]->signalId)->toBe(321)
        ->and($response->signals[0]->subtitle)->toBe('Started Jun 2026')
        ->and($response->signals[0]->accountStatus)->toBe('prospect');

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body['filter'])->toBe([
        'organization_ids' => [31],
        'person_ids' => [12729201],
        'technology_slugs' => ['kubernetes'],
        'job_functions' => ['Engineering'],
        'priorities' => ['high'],
        'account_list_ids' => [4],
    ]);
});

it('searches signals with no filter at all', function (): void {
    $mockClient = new MockClient([
        SearchSignalsRequest::class => MockResponse::make([
            'id' => 'aa0e8400-e29b-41d4-a716-446655440001',
            'credits_used' => 0,
            'credits_remaining' => 6542,
            'signals' => [],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->signals()->search();

    expect($response->signals)->toBe([]);

    $body = $mockClient->getLastPendingRequest()?->body();
    expect($body)->toBeInstanceOf(JsonBodyRepository::class);

    if (! $body instanceof JsonBodyRepository) {
        throw new RuntimeException('Expected a JSON request body.');
    }

    expect($body->all())->toEqual(['filter' => (object) []]);
    expect((string) $body)->toBe('{"filter":{}}');
});

it('searches priority signals', function (): void {
    $mockClient = new MockClient([
        SearchPrioritySignalsRequest::class => MockResponse::make([
            'id' => 'aa0e8400-e29b-41d4-a716-446655440002',
            'credits_used' => 1,
            'credits_remaining' => 6541,
            'priority_signals' => [
                [
                    'url' => 'https://sumble.com/digest/1',
                    'headline' => 'Acme ramping Kubernetes hiring',
                    'content' => 'Three new platform roles this week...',
                    'date' => '2026-07-14',
                    'signal_ids' => [321, 322],
                    'organization_ids' => [31],
                    'person_ids' => [],
                    'job_post_ids' => [789],
                ],
            ],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->signals()->priority(new PrioritySignalsFilter(
        organizationIds: [31],
        jobPostIds: [789],
    ));

    expect($response->prioritySignals)->toHaveCount(1)
        ->and($response->prioritySignals[0]->headline)->toBe('Acme ramping Kubernetes hiring')
        ->and($response->prioritySignals[0]->signalIds)->toBe([321, 322])
        ->and($response->prioritySignals[0]->jobPostIds)->toBe([789]);

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body['filter'])->toBe([
        'organization_ids' => [31],
        'job_post_ids' => [789],
    ]);
});

it('searches priority signals with no filter at all', function (): void {
    $mockClient = new MockClient([
        SearchPrioritySignalsRequest::class => MockResponse::make([
            'id' => 'aa0e8400-e29b-41d4-a716-446655440003',
            'credits_used' => 0,
            'credits_remaining' => 6541,
            'priority_signals' => [],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->signals()->priority();

    expect($response->prioritySignals)->toBe([]);

    $body = $mockClient->getLastPendingRequest()?->body();
    expect($body)->toBeInstanceOf(JsonBodyRepository::class);

    if (! $body instanceof JsonBodyRepository) {
        throw new RuntimeException('Expected a JSON request body.');
    }

    expect($body->all())->toEqual(['filter' => (object) []]);
    expect((string) $body)->toBe('{"filter":{}}');
});
