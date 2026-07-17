<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\ContactLists;

use LaravelGtm\SumbleSdk\Responses\Lists\ContactListResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Get one contact list and the people currently in it, with enriched profile
 * data and any revealed contact information. 1 credit per person returned.
 *
 * `GET /contact-lists/{list_id}`
 */
class GetContactListRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $listId,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/contact-lists/{$this->listId}";
    }

    public function createDtoFromResponse(Response $response): ContactListResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return ContactListResponse::fromArray($data);
    }
}
