## sumble-sdk (`laravel-gtm/sumble-sdk`)

Saloon 4 SDK for the Sumble v9 API (`https://api.sumble.com/v9`) — technology
adoption, people, job-post, team, and signal data for organizations. The SDK
wraps every documented v9 endpoint.

### Setup

```
composer require laravel-gtm/sumble-sdk
php artisan vendor:publish --tag=sumble-sdk-config
```

Environment:

```
SUMBLE_TOKEN=your-sumble-api-token
SUMBLE_BASE_URL=https://api.sumble.com/v9   # optional; this is the default
```

Auth is a Bearer token (`Authorization: Bearer <SUMBLE_TOKEN>`). The connector
throws on 4xx/5xx (`AlwaysThrowOnErrors`) and rate limits to 10 requests/second
(matching the API). HTTP 402 means insufficient credits — the API pre-checks
affordability before doing any work.

### Entry point and resources

Resolve `LaravelGtm\SumbleSdk\SumbleSdk` from the container (`app(SumbleSdk::class)`)
or build it standalone (`SumbleSdk::make(token: '...')`). Endpoints are grouped
into resources:

| Resource | Methods | Endpoints |
| --- | --- | --- |
| `$sdk->organizations()` | `match()`, `search()`, `signals()`, `intelligenceBrief()` | `POST /organizations`, `GET /organizations/{id}/signals`, `GET /organizations/{id}/intelligence-brief` |
| `$sdk->people()` | `enrich()`, `search()`, `poll()`, `wait()` | `POST /people` (asynchronous — kickoff + poll) |
| `$sdk->jobs()` | `match()`, `search()`, `lookupTitles()` | `POST /jobs`, `POST /jobs/title-lookup` |
| `$sdk->teams()` | `match()`, `search()` | `POST /teams` |
| `$sdk->technologies()` | `find()`, `lookup()`, `lookupCategories()` | `POST /technologies/find`, `/technologies/lookup`, `/technologies/categories/lookup` |
| `$sdk->projects()` | `lookup()` | `POST /projects/lookup` |
| `$sdk->signals()` | `search()`, `priority()` | `POST /signals`, `POST /signals/priority` |
| `$sdk->organizationLists()` | `all()`, `get()`, `create()`, `addOrganizations()`, `setIncludeInSignals()`, `setDeleted()` | `/organization-lists...` |
| `$sdk->contactLists()` | `all()`, `get()`, `create()`, `addPeople()` | `/contact-lists...` |
| `$sdk->support()` | `reportDataQualityIssue()`, `submitRequest()` | `POST /support/data-quality`, `POST /support` |

`$sdk->findAccountByDomain('acme.com', ...)` is a convenience wrapper around
`organizations()->match()` with `limit: 1`.

### The composable core-data pattern

Organizations, people, jobs, and teams share one shape: provide **either** a
list to resolve (match/list mode) **or** a filter to search (search mode), then
a select block chooses exactly which attributes come back — you only pay for
what you request. Attribute enums (`OrganizationAttribute`, `PersonAttribute`,
`JobAttribute`, `TeamAttribute`) enumerate the valid selections; filters and
nested selections are value objects under `LaravelGtm\SumbleSdk\ValueObjects`.

```php
$response = $sdk->organizations()->match(
    [OrganizationInput::domain('stripe.com')],
    attributes: [OrganizationAttribute::Name, OrganizationAttribute::EmployeeCount],
    entities: [new EntitySelection(EntityType::Technology, 'python', ['job_post_count'])],
);
```

Advanced query strings (e.g. `technology EQ 'kubernetes' AND country EQ 'US'`)
are passed verbatim in filters. Resolve technology/project/job-title terms to
canonical slugs first via `$sdk->technologies()`, `$sdk->projects()`, and
`$sdk->jobs()->lookupTitles()`.

### The asynchronous people endpoint

`POST /people` is async in both modes. `enrich()`/`search()` validate, pre-check
credits, and return a pending `PeopleResponse` with `requestId`. Poll with
`$sdk->people()->poll($requestId)` or block with `wait($requestId)` (throws
`AsyncRequestFailedException` / `AsyncRequestTimedOutException`). Credits are
charged once, on the first `succeeded` poll. Contact attributes (`email`,
`phone`) are never part of `attributes: 'all'` — request them explicitly, list
mode only, max 25 people per request.

### Credit awareness

Every response DTO exposes `creditsUsed` and `creditsRemaining`. Notable costs:
email reveal 10 credits, phone reveal 80 (first reveal only), input-email
resolution 20, intelligence brief 50, signals 1 per signal returned. Unmatched
inputs are free. Prefer selecting only needed attributes over `'all'` — `'all'`
grows (and its cost grows) as Sumble adds attributes.

### Testing

Use Saloon's `MockClient` keyed by request class with `MockResponse::make()`;
`Config::preventStrayRequests()` is enabled in `tests/Pest.php`. Disable the
rate-limit plugin in tests (`$connector->useRateLimitPlugin(false)`) — the
in-memory store is static and trips across tests.

### Researching the API

When behavior, fields, or credit rules are unclear, do not guess: use the
`sumble-docs-research` skill to query Sumble's documentation MCP server
(`https://docs.sumble.com/~gitbook/mcp`) — every endpoint page embeds the full
OpenAPI schema.
