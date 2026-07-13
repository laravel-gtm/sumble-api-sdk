---
name: sumble-sdk-development
description: Build features using the Sumble API SDK (laravel-gtm/sumble-sdk) — account (organization) lookup and enrichment, finding people at an account, and revealing person contact information.
---

# sumble-sdk development

## When to use this skill

Use this skill when working in `laravel-gtm/sumble-sdk`, or when a consuming
app needs to call Sumble through this SDK. It covers the three V1 capabilities
the SDK exposes — resolving/enriching accounts, finding additional people at an
account, and enriching a person with contact info — plus adding new endpoints
and writing tests.

The SDK wraps the Sumble REST API (`https://api.sumble.com/v8`) with Saloon 4.
Auth is a Bearer token (`Authorization: Bearer <api_token>`).

> **Scope note:** V1 deliberately ships only the endpoints the consuming
> pipeline needs. Sumble also offers `/jobs`, `/teams`, `/signals`, `/organization-lists`,
> `/contact-lists`, `/intelligence-briefs`, and lookup endpoints — these are
> intentionally **not** wrapped yet (YAGNI). Add them only when a pipeline stage
> genuinely requires one.

## SDK entry point

```php
use LaravelGtm\SumbleSdk\SumbleSdk;

// Via Laravel container (recommended) — reads config/sumble-sdk.php
$sdk = app(SumbleSdk::class);

// Standalone
$sdk = SumbleSdk::make(
    baseUrl: 'https://api.sumble.com/v8', // optional; this is the default
    token: 'your-sumble-api-token',
);
```

Every response DTO carries `creditsUsed` and `creditsRemaining` so callers can
implement credit-aware request handling.

## Resources and methods

### Organizations (account lookup + enrichment)

`POST /organizations` — resolve one or more accounts and compose exactly which
attributes and per-entity metrics come back via a `select` block.

Look up a single account by web domain and pull firmographics plus its Laravel
hiring footprint:

```php
use LaravelGtm\SumbleSdk\Enums\EntityType;
use LaravelGtm\SumbleSdk\Enums\OrganizationAttribute;
use LaravelGtm\SumbleSdk\ValueObjects\EntitySelection;

$response = $sdk->findAccountByDomain('laravel.com',
    attributes: [
        OrganizationAttribute::Name,
        OrganizationAttribute::EmployeeCount,
        OrganizationAttribute::Industry,
        OrganizationAttribute::HeadquartersCountry,
    ],
    entities: [
        // Laravel job-posting volume — the rep-profile firmographic signal.
        new EntitySelection(EntityType::Technology, 'Laravel', ['job_post_count', 'job_post_used_count']),
    ],
);

$row = $response->organizations[0] ?? null;

if ($row?->attributes !== null) {
    $row->attributes->id;             // int|null — Sumble organization id
    $row->attributes->name;           // string|null
    $row->attributes->employeeCount;  // int|null
}

foreach ($row?->entities ?? [] as $entity) {
    $entity->term;         // 'Laravel'
    $entity->jobPostCount; // int|null — postings mentioning the tech
}

$response->creditsUsed;      // int
$response->creditsRemaining; // int
```

Resolve several accounts at once (up to 1000) and/or identify them by Sumble id
or slug instead of domain:

```php
use LaravelGtm\SumbleSdk\ValueObjects\OrganizationInput;

$response = $sdk->organizations(
    organizations: [
        OrganizationInput::domain('laravel.com'),
        OrganizationInput::named('Acme Inc', location: 'US'),
        OrganizationInput::id(42),
        OrganizationInput::slug('acme'),
    ],
    attributes: [OrganizationAttribute::Name, OrganizationAttribute::Url],
    limit: 50,
);
```

Returns `OrganizationsResponse`:

| Property | Type | Notes |
| --- | --- | --- |
| `id` | `string` | Request UUID |
| `creditsUsed` / `creditsRemaining` | `int` | Credit accounting |
| `organizations` | `list<ResultRow>` | One row per input |
| `total` | `int` | |
| `matchedCount` | `int\|null` | Match mode only |
| `sourceDataUrl` | `string\|null` | Export link |

Each `ResultRow` has `->input` (`?OrganizationInput`), `->attributes`
(`?OrganizationAttributes`), and `->entities` (`list<EntityResult>`).

### People — find at an account (additional contacts)

`POST /people/find` — find people at a resolved organization. This backs the
"request additional contacts from the same account" workflow. Identify the org
by exactly one of `domain`, `organizationId`, `slug`, or `linkedinUrl`.

```php
$response = $sdk->findPeople(
    domain: 'laravel.com',
    limit: 3, // make N a config value in the consumer
    jobFunctions: ['Engineering'], // optional refinement
);

$response->organization->name;   // 'Laravel'
$response->peopleCount;          // int

foreach ($response->people as $person) {
    $person->id;          // int — Sumble person id (feed into enrichPerson())
    $person->name;        // string
    $person->jobTitle;    // string|null
    $person->linkedinUrl; // string|null
    $person->jobFunction; // string|null
    $person->jobLevel;    // string|null
}
```

Returns `FindPeopleResponse` with `->organization` (`MatchedOrganization`),
`->peopleCount`, `->peopleDataUrl`, and `->people` (`list<Person>`).

> **Note:** the unified `POST /people` endpoint is asynchronous on v8 (start →
> poll by `request_id`). This SDK uses the synchronous `POST /people/find`
> sub-endpoint instead, so a single call returns results.

### People — enrich with contact info

`POST /people/enrich` — reveal email and/or phone for a known Sumble person id.
Reveals are billed once per person (email 10 credits, phone 80); repeats are free
and reported as `cached`.

```php
$response = $sdk->enrichPerson(
    personId: 1001,
    includeEmail: true,
    includePhone: false,
);

$response->contactInfo?->emails; // list<string>
$response->contactInfo?->phone;  // string|null
$response->cached;               // bool — true when served from a prior reveal
$response->creditsUsed;          // int
```

Returns `EnrichPersonResponse` (`->url`, `->linkedinUrl`, `->contactInfo`
(`?ContactInfo`), `->cached`).

## Value objects

Located in `src/ValueObjects/`. Both expose `toArray()` for request bodies.

### `OrganizationInput`

Identifies an organization for `/organizations`. Named constructors:

```php
OrganizationInput::domain('laravel.com');          // by web domain
OrganizationInput::named('Acme Inc', location: 'US'); // fuzzy match by name
OrganizationInput::id(42);                          // direct Sumble id
OrganizationInput::slug('acme');                    // direct Sumble slug
```

### `EntitySelection`

A per-entity metric request for `/organizations`:

```php
new EntitySelection(
    type: EntityType::Technology,   // EntityType enum
    term: 'Laravel',                // technology name / job function / query
    metrics: ['job_post_count'],    // list<string> or 'all' (default 'all')
    granularity: null,              // 'aggregate'|'exploded' — technology_category only
    since: null,                    // 'YYYY-MM-DD' to scope counts
);
```

## Enums

Located in `src/Enums/` (string-backed).

- **`OrganizationAttribute`** — `Id`, `Slug`, `Name`, `Url`, `EmployeeCount`,
  `Industry`, `JobsCount`, `TeamsCount`, `HeadquartersCountry`, `SumbleScore`,
  `SumbleUrl`, `ParentId`, `SubsidiaryIds`, `Tags`, `AccountStatus`,
  `FundingTotalRaised`, `FundingValuation`, `FundingLastRoundRaised`,
  `FundingLastRoundType`, `FundingLastRoundDate`. (id/slug/name/url + sumble_url
  are free; the rest cost 1 credit each per matched org.)
- **`EntityType`** — `JobFunction`, `Technology`, `Project`, `AdvancedQuery`,
  `TechnologyCategory`.

## Rate limits

The connector allows **60 requests per minute** (`MemoryStore` standalone; the
Laravel binding uses a cache-backed store). On a `429` the limiter backs off for
60 seconds. `AlwaysThrowOnErrors` is enabled, so 4xx/5xx throw Saloon exceptions;
insufficient credits surface as HTTP `402`.

## Adding an endpoint

1. Add a `Request` class under `src/Requests/` (extend `Saloon\Http\Request`;
   for POST bodies `implements HasBody` + `use HasJsonBody`).
   **Avoid naming constructor-promoted properties `query`, `headers`, `config`,
   or `method`** — they collide with Saloon's base `Request` properties.
2. Add response DTO(s) under `src/Responses/` with a `fromArray()` factory.
   Guard every nested array with `is_array()` and cast scalars for PHPStan L8.
3. Expose a method on `SumbleSdk` that sends the request and returns
   `->dtoOrFail()`.
4. Cover it with `MockClient`/`MockResponse` (see below).

## Testing with the SDK

`tests/Pest.php` calls `Config::preventStrayRequests()` and provides a
`sumbleSdk(MockClient $mockClient): SumbleSdk` helper. Define reusable test
helpers there, **not** as top-level functions inside a test file (that crashes
Pest).

```php
use LaravelGtm\SumbleSdk\Requests\FindPeopleRequest;
use LaravelGtm\SumbleSdk\Responses\FindPeopleResponse;
use Saloon\Http\Faking\MockClient;
use Saloon\Http\Faking\MockResponse;

it('finds additional people at an account', function (): void {
    $mockClient = new MockClient([
        FindPeopleRequest::class => MockResponse::make([
            'id' => '660e8400-e29b-41d4-a716-446655440000',
            'credits_used' => 3,
            'credits_remaining' => 6568,
            'organization' => ['id' => 42, 'slug' => 'laravel', 'name' => 'Laravel', 'domain' => 'laravel.com'],
            'people_count' => 1,
            'people_data_url' => 'https://sumble.com/exports/people',
            'people' => [[
                'id' => 1001, 'url' => 'https://sumble.com/people/1001', 'linkedin_url' => null,
                'name' => 'Person One', 'job_title' => 'Engineer', 'job_function' => 'Engineering',
                'job_level' => 'Senior', 'location' => null, 'country' => null,
                'start_date' => null, 'country_code' => null,
            ]],
        ], 200),
    ]);

    $response = sumbleSdk($mockClient)->findPeople(domain: 'laravel.com', limit: 3);

    expect($response)->toBeInstanceOf(FindPeopleResponse::class)
        ->and($response->people[0]->id)->toBe(1001);

    $mockClient->assertSent(FindPeopleRequest::class);
});
```

## Conventions

- PHP 8.4+, `declare(strict_types=1)` in every file.
- PHPStan **level 8** must stay clean (`composer analyse`).
- Format with Pint: `composer lint` (check) / `composer format` (fix).
- Rules: `.claude/rules/saloon.md`, `.claude/rules/php-package-phpstan.md`,
  `.claude/rules/laravel-package.md`.
- Required before finishing: `composer test`, `composer analyse`, `composer lint`.
