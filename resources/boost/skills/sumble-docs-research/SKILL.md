---
name: sumble-docs-research
description: Research the Sumble REST API through Sumble's documentation MCP server (https://docs.sumble.com/~gitbook/mcp) — endpoint schemas, request/response fields, credit costs, and usage patterns — before writing or changing SDK/integration code.
---

# Researching the Sumble API via the docs MCP

## When to use this skill

Use this skill **before** writing or changing code that calls the Sumble API,
whenever any of these are unclear:

- which endpoint gets the intended result (and whether one call can do it)
- exact request fields, enums, limits, or mutual-exclusivity rules
- response shapes (every docs endpoint page embeds the full OpenAPI schema)
- credit costs and how to minimize them
- async semantics (people jobs, intelligence briefs), rate limits, error codes

Do not guess field names or invent endpoints — the docs MCP makes verification
cheap. This SDK targets **v9**; older versions (v8 and earlier) differ in both
paths and semantics, so always confirm against current docs.

## Connecting to the MCP server

Sumble's documentation is served by a GitBook MCP server:

```
https://docs.sumble.com/~gitbook/mcp
```

**Option A — register it as an MCP server (preferred when available):**

```bash
claude mcp add --transport http sumble-docs https://docs.sumble.com/~gitbook/mcp
```

Then call its tools directly: `searchDocumentation` (query string) and
`getPage` (full markdown of a page URL). There is also `sendFeedback` for
reporting documentation problems.

**Option B — call it over plain HTTP (works from any agent with curl):**

The server is a stateless streamable-HTTP MCP endpoint speaking JSON-RPC.
Responses arrive as `text/event-stream`; strip the `data: ` prefix.

```bash
# Search the docs
curl -sS -X POST https://docs.sumble.com/~gitbook/mcp \
  -H 'Content-Type: application/json' -H 'Accept: application/json, text/event-stream' \
  -d '{"jsonrpc":"2.0","id":1,"method":"tools/call","params":{"name":"searchDocumentation","arguments":{"query":"people endpoint async request_id"}}}' \
  | sed -n 's/^data: //p' | jq -r '.result.content[0].text'

# Fetch a full page
curl -sS -X POST https://docs.sumble.com/~gitbook/mcp \
  -H 'Content-Type: application/json' -H 'Accept: application/json, text/event-stream' \
  -d '{"jsonrpc":"2.0","id":2,"method":"tools/call","params":{"name":"getPage","arguments":{"url":"https://docs.sumble.com/api/core-data/people"}}}' \
  | sed -n 's/^data: //p' | jq -r '.result.content[0].text'
```

## Map of the API reference

Start from `https://docs.sumble.com/api/api` (overview: auth, base URL, credit
table, rate limits, error codes). Endpoint pages — each embeds its complete
OpenAPI schema in a JSON code block:

| Page | Covers |
| --- | --- |
| `/api/core-data/organizations` | `POST /v9/organizations` (unified match/search + select) |
| `/api/core-data/organizations/organization-signals` | `GET /v9/organizations/{id}/signals` |
| `/api/core-data/people` | `POST /v9/people` (async kickoff/poll, contacts, related people) |
| `/api/core-data/jobs` | `POST /v9/jobs` (descriptions, extracted entities, related people) |
| `/api/core-data/teams` | `POST /v9/teams` (breadcrumbs, ICP score, related people, job posts) |
| `/api/lookups/technologies` | `POST /v9/technologies/find`, `/lookup`, `/categories/lookup` |
| `/api/lookups/projects` | `POST /v9/projects/lookup` |
| `/api/lookups/job-title-lookup` | `POST /v9/jobs/title-lookup` |
| `/api/intelligence/signals` | `POST /v9/signals`, `POST /v9/signals/priority` |
| `/api/intelligence/intelligence-briefs` | `GET /v9/organizations/{id}/intelligence-brief` |
| `/api/lists/organization-lists` | `/v9/organization-lists` CRUD + signals/deleted toggles |
| `/api/lists/contact-lists` | `/v9/contact-lists` CRUD |
| `/api/support` | `POST /v9/support`, `POST /v9/support/data-quality` |
| `/api/mcp` | Sumble's own data MCP server (for AI clients querying live data) |

## Research workflow for "how do I get X?"

1. **Search first, then read the whole page.** `searchDocumentation` returns
   partial content — follow up with `getPage` on the winning page and read its
   embedded OpenAPI JSON for exact field names, enums, required fields,
   maxima, and response schemas.
2. **Identify the mode.** Core-data endpoints are unified: a *list* input
   (resolve things you already have) vs a *filter* input (search). Provide
   exactly one. Check the page for per-mode input caps (e.g. 25-person cap
   with contact attributes).
3. **Compose the select block deliberately.** Only requested attributes
   return, and each paid attribute costs credits. Check the page's "Credit
   cost" section and prefer explicit attribute lists over `"all"`.
4. **Resolve slugs before filtering.** Advanced queries and entity selections
   want canonical slugs — verify terms via `/technologies/lookup`,
   `/technologies/find`, `/projects/lookup`, or `/jobs/title-lookup` rather
   than guessing.
5. **Check async/retry semantics.** `/people` is kickoff + poll by
   `request_id` (charged once on first `succeeded` poll); intelligence briefs
   return 202 + `Retry-After` while generating. Never busy-loop faster than
   the documented guidance; global limit is 10 req/s (429 on excess).
6. **Cross-check the SDK.** After confirming the REST contract, verify the
   SDK's request/DTO classes (`src/Requests`, `src/Responses`) match. If the
   docs show fields the SDK lacks, extend the SDK (see the
   `sumble-sdk-development` skill) rather than bypassing it.
7. **Report doc problems.** If a page is wrong or incomplete, call the
   `sendFeedback` tool with the page URL so Sumble's team can fix it.

## Answer-shaping tips

- Deep links: most counts/metrics come with `*_url` fields linking into the
  Sumble web app — surface them to users for verification.
- Cost estimates: compute worst-case credits before large jobs (the API 402s
  up front if unaffordable). The overview page has the authoritative table.
- The "advanced query" is an opaque string filter; the docs list allowed
  fields per endpoint (e.g. technology, technology_category, job_function,
  project, job_level, country). If you can't find syntax details, search the
  web-app docs sections via `searchDocumentation` — the filter bar and API
  accept the same language.
