<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\ContactLists;

use LaravelGtm\SumbleSdk\Responses\Lists\ContactListsResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * List your saved contact lists. 1 credit per list returned.
 *
 * `GET /contact-lists`
 */
class ListContactListsRequest extends Request
{
    protected Method $method = Method::GET;

    public function resolveEndpoint(): string
    {
        return '/contact-lists';
    }

    public function createDtoFromResponse(Response $response): ContactListsResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return ContactListsResponse::fromArray($data);
    }
}
