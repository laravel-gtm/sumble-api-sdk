<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\OrganizationLists;

use LaravelGtm\SumbleSdk\Responses\Lists\CreatedList;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Create a new, empty organization list. Free (no credit cost).
 *
 * `POST /organization-lists`
 */
class CreateOrganizationListRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly string $name,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/organization-lists';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return ['name' => $this->name];
    }

    public function createDtoFromResponse(Response $response): CreatedList
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return CreatedList::fromArray($data);
    }
}
