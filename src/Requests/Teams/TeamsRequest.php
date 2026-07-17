<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Teams;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Enums\OrderDirection;
use LaravelGtm\SumbleSdk\Enums\TeamAttribute;
use LaravelGtm\SumbleSdk\Enums\TeamsOrderBy;
use LaravelGtm\SumbleSdk\Responses\Teams\TeamsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\JobPostsSelection;
use LaravelGtm\SumbleSdk\ValueObjects\TeamRelatedPeopleSelection;
use LaravelGtm\SumbleSdk\ValueObjects\TeamsFilter;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Unified teams endpoint: resolve a list of team ids (list mode) or search
 * within organizations (search mode), and compose exactly which attributes,
 * related people, and job posts come back per team.
 *
 * `POST /teams`
 */
class TeamsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<int>|null  $teamIds  Sumble team ids to retrieve (1–1000). Mutually exclusive with `$filter`.
     * @param  TeamsFilter|null  $filter  Query selecting the teams to return. Mutually exclusive with `$teamIds`.
     * @param  list<TeamAttribute>|'all'  $attributes  Team attributes to include.
     * @param  TeamRelatedPeopleSelection|null  $relatedPeople  Also return the people associated with each team (max 25 teams per request).
     * @param  JobPostsSelection|null  $jobPosts  Also return the job postings mentioning each team.
     */
    public function __construct(
        protected readonly ?array $teamIds = null,
        protected readonly ?TeamsFilter $filter = null,
        protected readonly array|string $attributes = [],
        protected readonly ?TeamRelatedPeopleSelection $relatedPeople = null,
        protected readonly ?JobPostsSelection $jobPosts = null,
        protected readonly int $limit = 10,
        protected readonly int $offset = 0,
        protected readonly ?TeamsOrderBy $orderByColumn = null,
        protected readonly ?OrderDirection $orderByDirection = null,
    ) {
        if (($teamIds === null) === ($filter === null)) {
            throw new InvalidArgumentException('Provide exactly one of teamIds or filter.');
        }

        if ($teamIds === []) {
            throw new InvalidArgumentException('At least one team id must be provided.');
        }
    }

    public function resolveEndpoint(): string
    {
        return '/teams';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        $select = [
            'attributes' => is_string($this->attributes) ? $this->attributes : array_map(
                static fn (TeamAttribute $attribute): string => $attribute->value,
                $this->attributes,
            ),
        ];

        if ($this->relatedPeople !== null) {
            $select['related_people'] = $this->relatedPeople->toArray();
        }

        if ($this->jobPosts !== null) {
            $select['job_posts'] = $this->jobPosts->toArray();
        }

        $body = ['select' => $select];

        if ($this->teamIds !== null) {
            $body['teams'] = $this->teamIds;
        }

        if ($this->filter !== null) {
            $body['filter'] = $this->filter->toArray();
            $body['limit'] = $this->limit;
            $body['offset'] = $this->offset;
        }

        if ($this->orderByColumn !== null) {
            $body['order_by_column'] = $this->orderByColumn->value;
        }

        if ($this->orderByDirection !== null) {
            $body['order_by_direction'] = $this->orderByDirection->value;
        }

        return $body;
    }

    public function createDtoFromResponse(Response $response): TeamsResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return TeamsResponse::fromArray($data);
    }
}
