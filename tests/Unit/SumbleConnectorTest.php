<?php

declare(strict_types=1);

use LaravelGtm\SumbleSdk\SumbleConnector;
use Saloon\Http\Auth\TokenAuthenticator;

it('resolves custom base urls without trailing slash', function (): void {
    $connector = new SumbleConnector('https://example.test/', null);

    expect($connector->resolveBaseUrl())->toBe('https://example.test');
});

it('defaults to the sumble api host when no base url is set', function (): void {
    $connector = new SumbleConnector;

    expect($connector->resolveBaseUrl())->toBe('https://api.sumble.com/v8');
});

it('returns null default auth when token is missing', function (): void {
    $connector = new SumbleConnector(null, null);
    $method = new ReflectionMethod(SumbleConnector::class, 'defaultAuth');

    expect($method->invoke($connector))->toBeNull();
});

it('builds bearer token auth when a token is provided', function (): void {
    $connector = new SumbleConnector(null, 'test-token');
    $method = new ReflectionMethod(SumbleConnector::class, 'defaultAuth');

    expect($method->invoke($connector))->toBeInstanceOf(TokenAuthenticator::class);
});
