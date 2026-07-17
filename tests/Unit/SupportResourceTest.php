<?php

declare(strict_types=1);

use LaravelGtm\SumbleSdk\Requests\Support\CreateDataQualityReportRequest;
use LaravelGtm\SumbleSdk\Requests\Support\CreateSupportRequestRequest;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('reports a data quality issue', function (): void {
    $mockClient = new MockClient([
        CreateDataQualityReportRequest::class => MockResponse::make([
            'message' => 'Email sent successfully',
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->support()->reportDataQualityIssue(
        'The employee count for Acme looks stale',
        url: 'https://sumble.com/org/acme',
        pageTitle: 'Acme | Sumble',
    );

    expect($response->message)->toBe('Email sent successfully');

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body)->toBe([
        'message' => 'The employee count for Acme looks stale',
        'url' => 'https://sumble.com/org/acme',
        'page_title' => 'Acme | Sumble',
    ]);
});

it('submits a general support request without optional fields', function (): void {
    $mockClient = new MockClient([
        CreateSupportRequestRequest::class => MockResponse::make([
            'message' => 'Email sent successfully',
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->support()->submitRequest('How do I update billing?');

    expect($response->message)->toBe('Email sent successfully');

    /** @var array<string, mixed> $body */
    $body = $mockClient->getLastPendingRequest()?->body()?->all();
    expect($body)->toBe(['message' => 'How do I update billing?']);
});
