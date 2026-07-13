## sumble-sdk (`laravel-gtm/sumble-sdk`)

Saloon 4 SDK for the Sumble API (`https://api.sumble.com/v8`). V1 wraps three
endpoints: account (organization) lookup/enrichment, finding people at an
account, and person contact-info enrichment.

### Setup

```
composer require laravel-gtm/sumble-sdk
php artisan vendor:publish --tag=sumble-sdk-config
```

Environment:

```
SUMBLE_TOKEN=your-sumble-api-token
SUMBLE_BASE_URL=https://api.sumble.com/v8   # optional; this is the default
```

Auth is a Bearer token (`Authorization: Bearer <SUMBLE_TOKEN>`).

### Usage

Resolve the SDK from the container (`app(SumbleSdk::class)`) or build it
standalone (`SumbleSdk::make(token: '...')`). Every response DTO exposes
`creditsUsed` / `creditsRemaining` for credit-aware handling.

### Account lookup

@verbatim
<code-snippet name="Look up an account by domain with firmographic signals" lang="php">
use LaravelGtm\SumbleSdk\Enums\EntityType;
use LaravelGtm\SumbleSdk\Enums\OrganizationAttribute;
use LaravelGtm\SumbleSdk\ValueObjects\EntitySelection;

$response = app(\LaravelGtm\SumbleSdk\SumbleSdk::class)->findAccountByDomain('laravel.com',
    attributes: [OrganizationAttribute::Name, OrganizationAttribute::EmployeeCount],
    entities: [new EntitySelection(EntityType::Technology, 'Laravel', ['job_post_count'])],
);

$row = $response->organizations[0] ?? null;
$name = $row?->attributes?->name;
$laravelJobPosts = $row?->entities[0]?->jobPostCount;
</code-snippet>
@endverbatim

### Additional contacts + contact enrichment

@verbatim
<code-snippet name="Find people at an account, then reveal a contact's email" lang="php">
$sdk = app(\LaravelGtm\SumbleSdk\SumbleSdk::class);

// Surface N as a config value in the consumer.
$people = $sdk->findPeople(domain: 'laravel.com', limit: 3);

foreach ($people->people as $person) {
    $contact = $sdk->enrichPerson($person->id, includeEmail: true);
    $emails = $contact->contactInfo?->emails ?? [];
}
</code-snippet>
@endverbatim

### Testing

@verbatim
<code-snippet name="Mock a Sumble request in a Pest test" lang="php">
use LaravelGtm\SumbleSdk\Requests\EnrichPersonRequest;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('enriches a person', function (): void {
    $mockClient = new MockClient([
        EnrichPersonRequest::class => MockResponse::make([
            'id' => 'x', 'credits_used' => 10, 'credits_remaining' => 1,
            'url' => 'https://sumble.com/people/1001', 'linkedin_url' => null,
            'contact_info' => ['emails' => ['a@laravel.com'], 'phone' => null],
            'cached' => false,
        ], 200),
    ]);

    // sumbleSdk() helper lives in tests/Pest.php
    $response = sumbleSdk($mockClient)->enrichPerson(1001, includeEmail: true);

    expect($response->contactInfo?->emails)->toBe(['a@laravel.com']);
    $mockClient->assertSent(EnrichPersonRequest::class);
});
</code-snippet>
@endverbatim

### Important notes

- **Rate limit:** 60 requests/minute; a `429` backs off for 60s. Errors throw
  (`AlwaysThrowOnErrors`); insufficient credits return HTTP `402`.
- **Credits:** email reveal = 10 credits (first per person), phone = 80; repeats
  are free and reported as `cached: true`. Paid org attributes cost 1 credit each.
- **Async caveat:** the unified `POST /people` is async on v8; this SDK uses the
  synchronous `/people/find` and `/people/enrich` sub-endpoints instead.
- **No last-updated timestamp:** Sumble's org response exposes no per-record
  recency field (only sort columns). A recency-based trust rule against another
  system cannot rely on a Sumble timestamp — use a fallback rule.
- **Out of scope (V1):** `/jobs`, `/teams`, `/signals`, list-management, and
  intelligence-brief endpoints are intentionally not wrapped. Add on demand.
- Adding a request class: never name a promoted property `query`, `headers`,
  `config`, or `method` — they collide with Saloon's base `Request`.
