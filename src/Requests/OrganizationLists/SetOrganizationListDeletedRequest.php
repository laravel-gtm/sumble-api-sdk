<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\OrganizationLists;

use LaravelGtm\SumbleSdk\Responses\Lists\OrganizationListDeletedStatus;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Soft-delete an organization list or restore a previously deleted one.
 * Reversible; deleting a list preserves its organizations. Free (no credit
 * cost).
 *
 * `POST /organization-lists/{list_id}/deleted`
 */
class SetOrganizationListDeletedRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly int $listId,
        protected readonly bool $deleted,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/organization-lists/{$this->listId}/deleted";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return ['deleted' => $this->deleted];
    }

    public function createDtoFromResponse(Response $response): OrganizationListDeletedStatus
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return OrganizationListDeletedStatus::fromArray($data);
    }
}
