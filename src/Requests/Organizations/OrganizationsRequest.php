<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Organizations;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Enums\OrderDirection;
use LaravelGtm\SumbleSdk\Enums\OrganizationAttribute;
use LaravelGtm\SumbleSdk\Enums\OrganizationOrderBy;
use LaravelGtm\SumbleSdk\Responses\Organizations\OrganizationsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\EntitySelection;
use LaravelGtm\SumbleSdk\ValueObjects\OrganizationInput;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Unified organizations endpoint: resolve a list of organizations (match
 * mode) or search by an advanced query filter (search mode), and compose
 * exactly which attributes and per-entity metrics come back.
 *
 * `POST /organizations`
 */
class OrganizationsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<OrganizationInput>|null  $organizations  Organizations to resolve (1–1000). Mutually exclusive with `$filterQuery`.
     * @param  string|null  $filterQuery  Advanced query selecting the organizations to return. Mutually exclusive with `$organizations`.
     * @param  list<OrganizationAttribute>  $attributes  Baseline attributes to return.
     * @param  list<EntitySelection>  $entities  Per-entity metric selections.
     * @param  string|null  $orderByJobFunction  Required with people_concentration / people_count_growth_1y sorts.
     * @param  string|null  $orderByAdvancedQuery  Required with the job_post_concentration sort.
     */
    public function __construct(
        protected readonly ?array $organizations = null,
        protected readonly ?string $filterQuery = null,
        protected readonly array $attributes = [],
        protected readonly array $entities = [],
        protected readonly int $limit = 10,
        protected readonly int $offset = 0,
        protected readonly ?OrganizationOrderBy $orderByColumn = null,
        protected readonly ?OrderDirection $orderByDirection = null,
        protected readonly ?string $orderByJobFunction = null,
        protected readonly ?string $orderByAdvancedQuery = null,
    ) {
        if (($organizations === null) === ($filterQuery === null)) {
            throw new InvalidArgumentException('Provide exactly one of organizations or filterQuery.');
        }

        if ($organizations === []) {
            throw new InvalidArgumentException('At least one organization must be provided.');
        }
    }

    public function resolveEndpoint(): string
    {
        return '/organizations';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        $body = [
            'select' => [
                'attributes' => array_map(
                    static fn (OrganizationAttribute $attribute): string => $attribute->value,
                    $this->attributes,
                ),
                'entities' => array_map(
                    static fn (EntitySelection $entity): array => $entity->toArray(),
                    $this->entities,
                ),
            ],
            'limit' => $this->limit,
            'offset' => $this->offset,
        ];

        if ($this->organizations !== null) {
            $body['organizations'] = array_map(
                static fn (OrganizationInput $organization): array => $organization->toArray(),
                $this->organizations,
            );
        }

        if ($this->filterQuery !== null) {
            $body['filter'] = ['query' => $this->filterQuery];
        }

        if ($this->orderByColumn !== null) {
            $body['order_by_column'] = $this->orderByColumn->value;
        }

        if ($this->orderByDirection !== null) {
            $body['order_by_direction'] = $this->orderByDirection->value;
        }

        if ($this->orderByJobFunction !== null) {
            $body['order_by_job_function'] = $this->orderByJobFunction;
        }

        if ($this->orderByAdvancedQuery !== null) {
            $body['order_by_advanced_query'] = $this->orderByAdvancedQuery;
        }

        return $body;
    }

    public function createDtoFromResponse(Response $response): OrganizationsResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return OrganizationsResponse::fromArray($data);
    }
}
