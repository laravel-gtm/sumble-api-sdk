<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Enums\OrganizationAttribute;
use LaravelGtm\SumbleSdk\Responses\OrganizationsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\EntitySelection;
use LaravelGtm\SumbleSdk\ValueObjects\OrganizationInput;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Resolve and enrich accounts (list mode).
 *
 * `POST /organizations`
 */
class GetOrganizationsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<OrganizationInput>  $organizations  Organizations to resolve (1–1000).
     * @param  list<OrganizationAttribute>  $attributes  Baseline attributes to return.
     * @param  list<EntitySelection>  $entities  Per-entity metric selections.
     */
    public function __construct(
        protected readonly array $organizations,
        protected readonly array $attributes = [],
        protected readonly array $entities = [],
        protected readonly int $limit = 10,
        protected readonly int $offset = 0,
    ) {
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
        return [
            'organizations' => array_map(
                static fn (OrganizationInput $organization): array => $organization->toArray(),
                $this->organizations,
            ),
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
    }

    public function createDtoFromResponse(Response $response): OrganizationsResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return OrganizationsResponse::fromArray($data);
    }
}
