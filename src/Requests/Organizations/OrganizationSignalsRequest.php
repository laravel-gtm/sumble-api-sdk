<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Organizations;

use LaravelGtm\SumbleSdk\Responses\Signals\SignalsResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Recent signals for a single organization: champion movements, recent hires
 * and promotions, technology and product mentions, projects and initiatives,
 * technology and job function trends. Returns HTTP 404 when the organization
 * does not exist. 1 credit per signal returned.
 *
 * `GET /organizations/{organization_id}/signals`
 */
class OrganizationSignalsRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * @param  list<string>  $technologySlugs  Technology slugs to filter signals by. Use `POST /technologies/lookup` to resolve names to canonical slugs.
     */
    public function __construct(
        protected readonly int $organizationId,
        protected readonly array $technologySlugs = [],
    ) {}

    /**
     * The API expects `technology_slugs` as a repeated query parameter
     * (`?technology_slugs=a&technology_slugs=b`), which PHP-style array
     * serialization (`technology_slugs[0]=a`) would break — so the query
     * string is built into the endpoint.
     */
    public function resolveEndpoint(): string
    {
        $endpoint = "/organizations/{$this->organizationId}/signals";

        if ($this->technologySlugs === []) {
            return $endpoint;
        }

        $query = implode('&', array_map(
            static fn (string $slug): string => 'technology_slugs='.rawurlencode($slug),
            $this->technologySlugs,
        ));

        return "{$endpoint}?{$query}";
    }

    public function createDtoFromResponse(Response $response): SignalsResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return SignalsResponse::fromArray($data);
    }
}
