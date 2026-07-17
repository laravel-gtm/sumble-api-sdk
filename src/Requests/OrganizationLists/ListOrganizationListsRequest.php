<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\OrganizationLists;

use LaravelGtm\SumbleSdk\Responses\Lists\OrganizationListsResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * List your saved organization lists. 1 credit per list returned.
 *
 * `GET /organization-lists`
 */
class ListOrganizationListsRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly bool $includeDeleted = false,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/organization-lists';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultQuery(): array
    {
        if (! $this->includeDeleted) {
            return [];
        }

        return ['include_deleted' => 'true'];
    }

    public function createDtoFromResponse(Response $response): OrganizationListsResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return OrganizationListsResponse::fromArray($data);
    }
}
