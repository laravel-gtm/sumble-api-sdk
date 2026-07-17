<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Technologies;

use LaravelGtm\SumbleSdk\Responses\Technologies\FindTechnologiesResponse;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Search Sumble's technology catalog by name. Returns up to 50 technologies
 * ranked by exact-name match first, then by organization mention count.
 * 1 credit per request that returns at least one technology.
 *
 * `POST /technologies/find`
 */
class FindTechnologiesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly string $searchQuery,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/technologies/find';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return ['query' => $this->searchQuery];
    }

    public function createDtoFromResponse(Response $response): FindTechnologiesResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return FindTechnologiesResponse::fromArray($data);
    }
}
