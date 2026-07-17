<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Jobs;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Enums\JobAttribute;
use LaravelGtm\SumbleSdk\Responses\Jobs\JobsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\JobRelatedPeopleSelection;
use LaravelGtm\SumbleSdk\ValueObjects\JobsFilter;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Unified jobs endpoint: resolve a list of job ids (list mode) or search by
 * an advanced query filter (search mode), and compose exactly which
 * attributes come back.
 *
 * `POST /jobs`
 */
class JobsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<int>|null  $jobIds  Sumble job ids to enrich (1–1000; 200 when requesting descriptions, 25 when requesting related people). Mutually exclusive with `$filter`.
     * @param  JobsFilter|null  $filter  Query selecting the jobs to return. Mutually exclusive with `$jobIds`.
     * @param  list<JobAttribute>|'all'  $attributes  Job attributes to include, or 'all' (includes the full description).
     * @param  JobRelatedPeopleSelection|null  $relatedPeople  Also return scored hiring managers / team members per job.
     */
    public function __construct(
        protected readonly ?array $jobIds = null,
        protected readonly ?JobsFilter $filter = null,
        protected readonly array|string $attributes = [],
        protected readonly ?JobRelatedPeopleSelection $relatedPeople = null,
        protected readonly int $limit = 10,
        protected readonly int $offset = 0,
    ) {
        if (($jobIds === null) === ($filter === null)) {
            throw new InvalidArgumentException('Provide exactly one of jobIds or filter.');
        }

        if ($jobIds === []) {
            throw new InvalidArgumentException('At least one job id must be provided.');
        }
    }

    public function resolveEndpoint(): string
    {
        return '/jobs';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        $select = [
            'attributes' => is_string($this->attributes) ? $this->attributes : array_map(
                static fn (JobAttribute $attribute): string => $attribute->value,
                $this->attributes,
            ),
        ];

        if ($this->relatedPeople !== null) {
            $select['related_people'] = $this->relatedPeople->toArray();
        }

        $body = ['select' => $select];

        if ($this->jobIds !== null) {
            $body['jobs'] = array_map(
                static fn (int $jobId): array => ['job_id' => $jobId],
                $this->jobIds,
            );
        }

        if ($this->filter !== null) {
            $body['filter'] = $this->filter->toArray();
            $body['limit'] = $this->limit;
            $body['offset'] = $this->offset;
        }

        return $body;
    }

    public function createDtoFromResponse(Response $response): JobsResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return JobsResponse::fromArray($data);
    }
}
