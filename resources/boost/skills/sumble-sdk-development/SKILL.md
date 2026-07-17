---
name: sumble-sdk-development
description: Build features using the Sumble v9 API SDK (laravel-gtm/sumble-sdk) — organizations, people, jobs, teams, technology/project/title lookups, signals, intelligence briefs, lists, and support endpoints.
---

# sumble-sdk development

## When to use this skill

Use this skill when working in `laravel-gtm/sumble-sdk`, or when a consuming
app calls Sumble through this SDK. It covers every wrapped endpoint, the
composable select pattern, the async people workflow, credit-aware usage,
adding endpoints, and testing.

The SDK wraps the full Sumble REST API v9 (`https://api.sumble.com/v9`) with
Saloon 4. Auth is a Bearer token (`Authorization: Bearer <api_token>`), rate
limit 10 requests/second. When endpoint behavior, fields, or credit rules are
unclear, use the companion **sumble-docs-research** skill to query Sumble's
documentation MCP server instead of guessing.

## SDK entry point

```php
use LaravelGtm\SumbleSdk\SumbleSdk;

// Via Laravel container (recommended) — reads config/sumble-sdk.php
$sdk = app(SumbleSdk::class);

// Standalone
$sdk = SumbleSdk::make(
    baseUrl: 'https://api.sumble.com/v9', // optional; this is the default
    token: 'your-sumble-api-token',
);
```

Every top-level response DTO carries `creditsUsed` and `creditsRemaining` so
callers can implement credit-aware request handling. The connector uses
`AlwaysThrowOnErrors` — 4xx/5xx raise Saloon exceptions (`402` = insufficient
credits, checked up front before any work is done).

## The composable core-data pattern

Organizations, people, jobs, and teams follow one shape:

1. **Input** — exactly one of a *list to resolve* (match/list mode) or a
   *filter to search* (search mode).
2. **Select** — attribute enums (and, where supported, related-people /
   job-post / entity-metric selections) dictate exactly what returns. Nothing
   is mandatory; you only pay for what you request.
3. **Pagination** — `limit` (default 10, max 200) and `offset` (max 10,000),
   filter mode only.

Identifiers are free on every row (`id`/`slug`/`name`/`url` on organizations,
`person_id`/`sumble_url` on people, `job_id`/`sumble_url` on jobs,
`team_id`/`name`/`sumble_url` on teams).

Advanced query strings are passed verbatim (e.g.
`technology EQ 'kubernetes' AND country EQ 'US'`). Always resolve terms to
canonical slugs first with the lookup endpoints below.

## Resources and methods

### Organizations — `$sdk->organizations()`

```php
use LaravelGtm\SumbleSdk\Enums\{EntityType, OrganizationAttribute, OrganizationOrderBy};
use LaravelGtm\SumbleSdk\ValueObjects\{EntitySelection, OrganizationInput};

// Match mode — resolve up to 1,000 orgs by id/slug/name/url(+location)
$response = $sdk->organizations()->match(
    [OrganizationInput::domain('stripe.com'), OrganizationInput::named('Acme', 'US')],
    attributes: [OrganizationAttribute::Name, OrganizationAttribute::Industry, OrganizationAttribute::EmployeeCount],
    entities: [new EntitySelection(EntityType::Technology, 'python', ['job_post_count', 'job_post_used_count'])],
);

foreach ($response->organizations as $row) {
    $row->input;                    // ?OrganizationInput — echoed input (match mode)
    $row->attributes?->employeeCount;
    $row->entities[0]->jobPostCount;   // each count has a *_url deep link into Sumble
}

// Search mode — advanced query + optional ordering
$response = $sdk->organizations()->search(
    "technology EQ 'kubernetes' AND employee_count GT 1000",
    attributes: [OrganizationAttribute::Name, OrganizationAttribute::SumbleScore],
    limit: 50,
    orderBy: OrganizationOrderBy::JobsCount,
);
```

- `EntitySelection` types: `technology`, `job_function`, `project`,
  `advanced_query`, `technology_category` (the last requires
  `granularity: Granularity::Aggregate|Exploded`; exploded multiplies cost by
  the category's technology count). `metrics: 'all'` expands to every valid
  metric. `since` windows the counts.
- Parameterized sorts: `OrganizationOrderBy::PeopleConcentration` /
  `PeopleCountGrowth1y` require `orderByJobFunction`;
  `JobPostConcentration` requires `orderByAdvancedQuery`.
- `$sdk->organizations()->signals($orgId, ['kubernetes'])` — recent signals for
  one org (`SignalsResponse`), optional technology-slug filter. 404 if the org
  doesn't exist.
- `$sdk->organizations()->intelligenceBrief($orgId)` — AI account brief
  (`IntelligenceBriefResponse`). `$brief->pending` is true while generating;
  retry after `$brief->retryAfterSeconds`. Completed briefs cost 50 credits;
  422 means not enough data.
- `$sdk->findAccountByDomain('acme.com', ...)` — match-by-domain shorthand.

### People — `$sdk->people()` (asynchronous)

`POST /people` starts a background job in both modes and returns immediately.

```php
use LaravelGtm\SumbleSdk\Enums\{PersonAttribute, RelatedPeopleDirection};
use LaravelGtm\SumbleSdk\ValueObjects\{PeopleFilter, PersonInput, RelatedPeopleSelection};

// 1. Kick off (list mode) — inputs resolve by person_id > linkedin_url > email
$pending = $sdk->people()->enrich(
    [PersonInput::linkedinUrl('https://www.linkedin.com/in/someone'), PersonInput::email('lou@sumble.com')],
    attributes: [PersonAttribute::Name, PersonAttribute::JobTitle, PersonAttribute::Email],
    relatedPeople: new RelatedPeopleSelection(
        direction: [RelatedPeopleDirection::Managers],
        attributes: [PersonAttribute::Name, PersonAttribute::Confidence],
    ),
);

// 2. Poll (free) or block until terminal
$result = $sdk->people()->wait($pending->requestId, timeoutSeconds: 120);

foreach ($result->people ?? [] as $person) {
    $person->matched();               // input resolved to a Sumble person?
    $person->attributes?->email;      // revealed contact info
    $person->relatedPeople?->managers; // ?list<RelatedPersonRow>
}

// Search mode — organization-scoped
$pending = $sdk->people()->search(
    new PeopleFilter(organizationIds: [42], query: "job_function EQ 'Engineering' AND job_level EQ 'Director'"),
    attributes: 'all',
    limit: 50,
);
```

Rules that matter:

- `wait()` throws `AsyncRequestFailedException` (job failed — free) or
  `AsyncRequestTimedOutException` (keep polling with the same `requestId`).
  Credits charge once, on the first `succeeded` poll.
- Contact attributes (`Email`, `Phone`) are **never** included in `'all'`;
  request them explicitly. List mode only, max 25 inputs when requesting
  contacts, related people, or email-identifier inputs.
- Costs: 1 base + 1/paid attribute + 1/related person; email reveal 10, phone
  reveal 80 (first reveal per person only), input email resolution 20.
- `PersonAttribute::PersonScore` (ICP match, 0–100) requires filter mode with
  exactly one org in scope and an ICP configured; `'all'` includes it
  opportunistically. `PersonAttribute::Confidence` exists only on related
  people.

### Jobs — `$sdk->jobs()`

```php
use LaravelGtm\SumbleSdk\Enums\JobAttribute;
use LaravelGtm\SumbleSdk\ValueObjects\{JobRelatedPeopleSelection, JobsFilter};

// List mode — up to 1,000 ids (200 with Description, 25 with related people)
$response = $sdk->jobs()->match(
    [555, 556],
    attributes: [JobAttribute::Title, JobAttribute::Description, JobAttribute::Technologies],
    relatedPeople: new JobRelatedPeopleSelection(
        attributes: [PersonAttribute::Name, PersonAttribute::Confidence],
        limit: 5,
        jobLevels: ['Director', 'VP'],       // replaces the default hiring-manager filter
        jobFunctions: ['Engineering'],       // OR within, AND across the two filters
    ),
);

// Search mode — org scope and/or query; a query alone searches the whole corpus
$response = $sdk->jobs()->search(
    new JobsFilter(organizationIds: [42], query: "technology EQ 'kubernetes' AND job_level EQ 'Senior'"),
    attributes: [JobAttribute::Title, JobAttribute::PostedDate],
);

// Job title → canonical function + level (1 credit per 100 matched)
$lookup = $sdk->jobs()->lookupTitles(['Senior Data Engineer', 'VP of Sales']);
$lookup->results[0]->jobFunction?->slug;   // 'data-engineering'
$lookup->results[0]->jobLevel?->levelRank; // IC → executive ordering
```

`JobAttributes->technologies[]->used` distinguishes technologies the team uses
from ones merely mentioned. Extracted `teams[]->teamId` feeds the teams
endpoint.

### Teams — `$sdk->teams()`

```php
use LaravelGtm\SumbleSdk\Enums\{JobPostComponent, TeamAttribute, TeamsOrderBy};
use LaravelGtm\SumbleSdk\ValueObjects\{JobPostsSelection, TeamRelatedPeopleSelection, TeamsFilter};

$response = $sdk->teams()->search(
    new TeamsFilter(organizationIds: [42], query: "technology EQ 'kubernetes'", since: '2026-01-01'),
    attributes: [TeamAttribute::Breadcrumbs, TeamAttribute::JobsCount, TeamAttribute::TechnologyList, TeamAttribute::Score],
    relatedPeople: new TeamRelatedPeopleSelection(attributes: [PersonAttribute::Name, PersonAttribute::Confidence], maxPerTeam: 10),
    jobPosts: new JobPostsSelection(components: [JobPostComponent::JobDetails, JobPostComponent::Technologies], maxPerTeam: 5),
    orderBy: TeamsOrderBy::LastActivity,
);
```

- No parent/subsidiary roll-up — pass subsidiary org ids explicitly.
- `breadcrumbs` gives the parent chain; a posting can count toward several
  teams. Team job posts never include the full description — fetch it from
  `$sdk->jobs()->match()` with the returned `jobId`s.
- Cost per team: 1 base + 1/paid attribute + 1/related person + 1/job post.

### Lookups — `$sdk->technologies()`, `$sdk->projects()`

```php
$sdk->technologies()->find('kube');                       // catalog search, ranked, ≤50 rows
$sdk->technologies()->lookup(['k8s', 'Postgres']);        // names/slugs/aliases → canonical, 1:1 with input
$sdk->technologies()->lookupCategories(['cloud data warehouse']); // category → constituent technologies
$sdk->projects()->lookup(['cloud migration']);            // project names/slugs → canonical
```

All lookups: 1 credit per 100 matched (find: 1 credit when anything matches);
unmatched inputs are free and come back with `null` matches in input order.

### Signals — `$sdk->signals()`

```php
use LaravelGtm\SumbleSdk\Enums\SignalPriority;
use LaravelGtm\SumbleSdk\ValueObjects\{PrioritySignalsFilter, SignalsFilter};

$sdk->signals()->search(new SignalsFilter(
    organizationIds: [31],
    technologySlugs: ['kubernetes'],
    priorities: [SignalPriority::High],
    accountListIds: [4],
));
$sdk->signals()->priority(new PrioritySignalsFilter(organizationIds: [31]));
```

- Filters AND across fields, OR within each array; both filters are optional.
- `search()` returns only the last 30 days unless looking up by `signalIds`.
- Job-post signals include `suggestedContacts` (ranked people, score 1–10).
- 1 credit per (priority) signal returned; empty results are free.

### Lists — `$sdk->organizationLists()`, `$sdk->contactLists()`

```php
$lists = $sdk->organizationLists()->all(includeDeleted: true);
$list = $sdk->organizationLists()->get(4);              // orgs incl. account_status/crm_url when CRM-linked
$created = $sdk->organizationLists()->create('Targets');
$sdk->organizationLists()->addOrganizations($created->id, organizationIds: [42], organizationSlugs: ['acme']);
$sdk->organizationLists()->setIncludeInSignals($created->id, false);
$sdk->organizationLists()->setDeleted($created->id, true);   // soft delete, reversible

$sdk->contactLists()->all();
$sdk->contactLists()->get(3);                            // people with revealed contact_info
$sdk->contactLists()->create('Outreach Q3');
$sdk->contactLists()->addPeople(3, [1001, 1002]);
```

Reads cost 1 credit per list/org/person returned; creates and adds are free.
Resolve names/domains to ids/slugs via `organizations()->match()` first.

### Support — `$sdk->support()`

```php
$sdk->support()->reportDataQualityIssue('Employee count for Acme looks stale', url: 'https://sumble.com/org/acme');
$sdk->support()->submitRequest('How do I update billing?');
```

Both free; replies go to the account email.

## Adding an endpoint

1. Add a `Request` under `src/Requests/<Resource>/` (extend `Saloon\Http\Request`,
   `implements HasBody` + `use HasJsonBody` for POST bodies, implement
   `createDtoFromResponse()`).
2. Add response DTOs under `src/Responses/<Resource>/` — `final readonly`
   classes with `fromArray()`, using the `HydratesData` concern for nullable
   fields and object lists (`mapObjectsOrNull` preserves the absent-vs-empty
   distinction).
3. Add inputs as value objects under `src/ValueObjects/` and attribute sets as
   enums under `src/Enums/`; validate mutual exclusivity in constructors with
   `InvalidArgumentException`.
4. Expose a method on the matching `src/Resources/*Resource.php` returning the
   DTO via `->dtoOrFail()`.
5. Cover with `MockClient`/`MockResponse` in `tests/Unit/` — assert both the
   outgoing body (`$mockClient->getLastPendingRequest()?->body()?->all()`) and
   DTO hydration.
6. Research the endpoint first with the **sumble-docs-research** skill; every
   docs page embeds the endpoint's full OpenAPI schema.

## Rate limits and errors

- 10 requests/second per user across all endpoints (429 when exceeded). The
  connector's rate-limit plugin mirrors this; on 429 it backs off 60s.
- 202 = async result pending (intelligence briefs; honor `Retry-After`).
- 400 bad request, 401 bad key, 402 insufficient credits, 422 validation.

## Testing with the SDK

```php
use LaravelGtm\SumbleSdk\Requests\Organizations\OrganizationsRequest;
use Saloon\Http\Faking\{MockClient, MockResponse};

$mockClient = new MockClient([
    OrganizationsRequest::class => MockResponse::make([
        'id' => 'uuid', 'credits_used' => 3, 'credits_remaining' => 100,
        'total' => 1, 'organizations' => [['attributes' => ['name' => 'Acme']]],
    ], 200),
]);

$connector = new SumbleConnector('https://api.sumble.com/v9', 'test-token');
$connector->withMockClient($mockClient);
$connector->useRateLimitPlugin(false); // MemoryStore is static — always disable in tests

$sdk = new SumbleSdk($connector);
```

`tests/Pest.php` provides a `sumbleSdk(MockClient $mockClient)` helper that
does exactly this. `Config::preventStrayRequests()` is enabled globally.

Required checks before finishing work: `composer test`, `composer analyse`
(PHPStan level 8), `composer lint` (run `composer format` to fix).
