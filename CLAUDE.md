# Project instructions

Guidance for agents working in this repository. Detailed rules live under [`.claude/rules/`](.claude/rules/) (Saloon 4, PHPStan level 8, Laravel package conventions). Cursor loads the same content from [`.cursor/rules/`](.cursor/rules/). Laravel Boost-style guidelines and skills live under [`resources/boost/`](resources/boost/): the **sumble-sdk-development** skill documents every resource/method, and the **sumble-docs-research** skill explains how to research the Sumble REST API through Sumble's documentation MCP server (`https://docs.sumble.com/~gitbook/mcp`) before writing code.

## Commands

```bash
composer test                              # Pest
composer test -- tests/Unit/SomeTest.php   # Single file
composer lint                              # Pint (check)
composer format                            # Pint (fix)
composer analyse                           # PHPStan (level 8)
```

## Required checks before finishing work

```bash
composer test
composer analyse
composer lint
```

If `composer lint` fails, run `composer format` and rerun `composer lint`.

## Architecture

This is a **Laravel package**: a Saloon 4 HTTP SDK covering the full Sumble v9 API (`https://api.sumble.com/v9`), with an optional Laravel service provider.

```
SumbleSdk → Resources/* → SumbleConnector → Requests/<Resource>/* → Responses/<Resource>/* DTOs
```

- **`SumbleConnector`** — v9 base URL, JSON headers, Bearer `TokenAuthenticator`, 10 req/s rate limit (matching the API), timeouts, `AlwaysThrowOnErrors`.
- **`SumbleSdk`** — Public entrypoint; `make()` for standalone use; resource accessors: `organizations()`, `people()`, `jobs()`, `teams()`, `technologies()`, `projects()`, `signals()`, `organizationLists()`, `contactLists()`, `support()`.
- **`src/Resources/`** — One class per endpoint group; methods send requests and return DTOs via `->dtoOrFail()`.
- **`src/Requests/<Resource>/`** — One class per endpoint, extending `Saloon\Http\Request`. Unified core-data requests enforce list-vs-filter mutual exclusivity in their constructors.
- **`src/Responses/<Resource>/`** — `final readonly` DTOs with `fromArray()`, sharing the `Concerns\HydratesData` helpers (`mapObjectsOrNull` preserves the API's absent-vs-empty distinction).
- **`src/ValueObjects/`** — Inputs, filters, and nested select blocks (`OrganizationInput`, `PersonInput`, `PeopleFilter`, `EntitySelection`, `RelatedPeopleSelection`, ...).
- **`src/Enums/`** — Attribute sets, order-by columns, and other closed vocabularies from the OpenAPI schemas.
- **`src/Laravel/SumbleServiceProvider`** — Binds connector (with `LaravelCacheStore` rate limiting) and SDK; publishes config (`sumble-sdk-config` tag).

Domain notes worth knowing:

- `POST /people` is **asynchronous**: `enrich()`/`search()` return a pending response with `requestId`; `poll()`/`wait()` retrieve the result. Credits charge once, on the first `succeeded` poll.
- Contact attributes (`email`, `phone`) are never part of `attributes: 'all'` and are list-mode-only (max 25 inputs).
- Intelligence briefs return HTTP 202 + `Retry-After` while generating; the DTO carries `pending`/`retryAfterSeconds`.
- Advanced query strings expect canonical slugs — resolve via the lookup endpoints.

## Adding an endpoint

1. Research the endpoint via the **sumble-docs-research** boost skill (the docs MCP embeds full OpenAPI schemas per page).
2. Add a `Request` under `src/Requests/<Resource>/` and DTOs under `src/Responses/<Resource>/`.
3. Expose a method on the matching `src/Resources/*Resource.php`.
4. Cover with `MockClient`/`MockResponse` in `tests/Unit/` — assert the outgoing body (`$mockClient->getLastPendingRequest()?->body()?->all()`) and DTO hydration. `tests/Pest.php` enables `Config::preventStrayRequests()` and provides the `sumbleSdk($mockClient)` helper (rate limiting disabled — the memory store is static across tests).
5. Update `resources/boost/skills/sumble-sdk-development/SKILL.md` and `resources/boost/guidelines/core.blade.php` if the public surface changed.

## Conventions

- PHP 8.4+, `declare(strict_types=1)` in all PHP files.
- Prefer explicit types; PHPStan level 8 must stay clean.
- `laravel/pint` runs from `require-dev` via Composer scripts.
