<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\OrganizationLists;

use LaravelGtm\SumbleSdk\Responses\Lists\OrganizationListResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Get one organization list and the organizations currently in it.
 * 1 credit per organization returned.
 *
 * `GET /organization-lists/{list_id}`
 */
class GetOrganizationListRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $listId,
        protected readonly bool $includeDeleted = false,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/organization-lists/{$this->listId}";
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

    public function createDtoFromResponse(Response $response): OrganizationListResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return OrganizationListResponse::fromArray($data);
    }
}
