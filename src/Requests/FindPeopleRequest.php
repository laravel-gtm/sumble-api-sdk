<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Responses\FindPeopleResponse;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;
use stdClass;

/**
 * Find people at an organization ("additional contacts from the same account").
 *
 * Identify the organization by exactly one of domain, Sumble id, slug, or
 * LinkedIn URL. `filters`/`query` are optional refinements.
 *
 * `POST /people/find`
 */
class FindPeopleRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<string>  $jobFunctions  Filter by job function (e.g. Engineer, Executive).
     * @param  list<string>  $jobLevels  Filter by job level (e.g. Senior, Manager).
     * @param  list<string>  $countries  Filter by country code (e.g. US, CA).
     * @param  string|null  $since  Only consider data since this date (YYYY-MM-DD).
     * @param  string|null  $advancedQuery  Advanced query string (mutually exclusive with the filter arrays).
     */
    public function __construct(
        protected readonly ?string $domain = null,
        protected readonly ?int $organizationId = null,
        protected readonly ?string $slug = null,
        protected readonly ?string $linkedinUrl = null,
        protected readonly int $limit = 10,
        protected readonly int $offset = 0,
        protected readonly array $jobFunctions = [],
        protected readonly array $jobLevels = [],
        protected readonly array $countries = [],
        protected readonly ?string $since = null,
        protected readonly ?string $advancedQuery = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/people/find';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        $filters = $this->resolveFilters();

        return [
            'organization' => $this->resolveOrganization(),
            'filters' => $filters === [] ? new stdClass : $filters,
            'limit' => $this->limit,
            'offset' => $this->offset,
        ];
    }

    /**
     * @return array<string, string|int>
     */
    protected function resolveOrganization(): array
    {
        return match (true) {
            $this->organizationId !== null => ['id' => $this->organizationId],
            $this->slug !== null => ['slug' => $this->slug],
            $this->linkedinUrl !== null => ['linkedin_url' => $this->linkedinUrl],
            $this->domain !== null => ['domain' => $this->domain],
            default => throw new InvalidArgumentException(
                'One of domain, organizationId, slug, or linkedinUrl must be provided.',
            ),
        };
    }

    /**
     * @return array<string, mixed>
     */
    protected function resolveFilters(): array
    {
        if ($this->advancedQuery !== null) {
            return ['query' => $this->advancedQuery];
        }

        $filters = [];

        if ($this->jobFunctions !== []) {
            $filters['job_functions'] = $this->jobFunctions;
        }

        if ($this->jobLevels !== []) {
            $filters['job_levels'] = $this->jobLevels;
        }

        if ($this->countries !== []) {
            $filters['countries'] = $this->countries;
        }

        if ($this->since !== null) {
            $filters['since'] = $this->since;
        }

        return $filters;
    }

    public function createDtoFromResponse(Response $response): FindPeopleResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return FindPeopleResponse::fromArray($data);
    }
}
