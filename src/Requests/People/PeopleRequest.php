<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\People;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Enums\OrderDirection;
use LaravelGtm\SumbleSdk\Enums\PeopleOrderBy;
use LaravelGtm\SumbleSdk\Enums\PersonAttribute;
use LaravelGtm\SumbleSdk\Responses\People\PeopleResponse;
use LaravelGtm\SumbleSdk\ValueObjects\PeopleFilter;
use LaravelGtm\SumbleSdk\ValueObjects\PersonInput;
use LaravelGtm\SumbleSdk\ValueObjects\RelatedPeopleSelection;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Unified people endpoint: resolve a list of people (list mode) or search by
 * an organization-scoped filter (search mode), and compose exactly which
 * attributes come back.
 *
 * The endpoint is **asynchronous**: a `people`/`filter` body starts a
 * background job and returns a `request_id` with `status: "pending"`; poll by
 * constructing this request with only `$requestId` until the status is
 * terminal. Credits are charged once, on the first `succeeded` poll.
 *
 * `POST /people`
 */
class PeopleRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<PersonInput>|null  $people  People to resolve (1–1000; 25 when requesting contact attributes, related people, or email identifiers). Mutually exclusive with `$filter`.
     * @param  PeopleFilter|null  $filter  Query selecting the people to return. Mutually exclusive with `$people`.
     * @param  list<PersonAttribute>|'all'  $attributes  Person attributes to include. 'all' excludes contact attributes (email, phone).
     * @param  RelatedPeopleSelection|null  $relatedPeople  Also return inferred managers/direct reports (list mode only).
     * @param  string|null  $requestId  Id of a previously started async request. Provide this **alone** to poll.
     */
    public function __construct(
        protected readonly ?array $people = null,
        protected readonly ?PeopleFilter $filter = null,
        protected readonly array|string $attributes = [],
        protected readonly ?RelatedPeopleSelection $relatedPeople = null,
        protected readonly int $limit = 10,
        protected readonly int $offset = 0,
        protected readonly ?PeopleOrderBy $orderByColumn = null,
        protected readonly ?OrderDirection $orderByDirection = null,
        protected readonly ?string $requestId = null,
    ) {
        if ($requestId === null && ($people === null) === ($filter === null)) {
            throw new InvalidArgumentException('Provide exactly one of people or filter (or a requestId to poll).');
        }

        if ($requestId !== null && ($people !== null || $filter !== null)) {
            throw new InvalidArgumentException('Provide requestId alone when polling — without people or filter.');
        }

        if ($people === []) {
            throw new InvalidArgumentException('At least one person must be provided.');
        }
    }

    public function resolveEndpoint(): string
    {
        return '/people';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        if ($this->requestId !== null) {
            return ['request_id' => $this->requestId];
        }

        $select = [
            'attributes' => is_string($this->attributes) ? $this->attributes : array_map(
                static fn (PersonAttribute $attribute): string => $attribute->value,
                $this->attributes,
            ),
        ];

        if ($this->relatedPeople !== null) {
            $select['related_people'] = $this->relatedPeople->toArray();
        }

        $body = ['select' => $select];

        if ($this->people !== null) {
            $body['people'] = array_map(
                static fn (PersonInput $person): array => $person->toArray(),
                $this->people,
            );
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

    public function createDtoFromResponse(Response $response): PeopleResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return PeopleResponse::fromArray($data);
    }
}
