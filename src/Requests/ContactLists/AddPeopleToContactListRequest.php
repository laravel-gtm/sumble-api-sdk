<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\ContactLists;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Responses\Lists\AddContactsResponse;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Add people to an existing contact list by their Sumble person ids. People
 * already on the list are silently skipped. Free (no credit cost).
 *
 * `POST /contact-lists/{list_id}/people`
 */
class AddPeopleToContactListRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<int>  $personIds
     */
    public function __construct(
        protected readonly int $listId,
        protected readonly array $personIds,
    ) {
        if ($personIds === []) {
            throw new InvalidArgumentException('At least one person id must be provided.');
        }
    }

    public function resolveEndpoint(): string
    {
        return "/contact-lists/{$this->listId}/people";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return ['people_ids' => $this->personIds];
    }

    public function createDtoFromResponse(Response $response): AddContactsResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return AddContactsResponse::fromArray($data);
    }
}
