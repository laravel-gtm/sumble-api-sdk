<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\OrganizationLists;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Responses\Lists\AddOrganizationsResponse;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Add organizations to an existing list by Sumble ids or slugs. Free (no
 * credit cost). Organizations already in the list are silently skipped. Use
 * `POST /organizations` first to resolve names or domains to ids/slugs.
 *
 * `POST /organization-lists/{list_id}/organizations`
 */
class AddOrganizationsToListRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<int>  $organizationIds
     * @param  list<string>  $organizationSlugs
     */
    public function __construct(
        protected readonly int $listId,
        protected readonly array $organizationIds = [],
        protected readonly array $organizationSlugs = [],
    ) {
        if ($organizationIds === [] && $organizationSlugs === []) {
            throw new InvalidArgumentException('Provide at least one organization id or slug.');
        }
    }

    public function resolveEndpoint(): string
    {
        return "/organization-lists/{$this->listId}/organizations";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return [
            'organization_ids' => $this->organizationIds,
            'organization_slugs' => $this->organizationSlugs,
        ];
    }

    public function createDtoFromResponse(Response $response): AddOrganizationsResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return AddOrganizationsResponse::fromArray($data);
    }
}
