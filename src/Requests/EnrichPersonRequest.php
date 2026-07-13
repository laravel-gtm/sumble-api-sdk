<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests;

use LaravelGtm\SumbleSdk\Responses\EnrichPersonResponse;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Enrich a person with contact information (email and/or phone).
 *
 * Contact reveals are billed once per person: email costs 10 credits on first
 * reveal, phone 80 credits — repeat reveals of the same person are free.
 *
 * `POST /people/enrich`
 */
class EnrichPersonRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly int $personId,
        protected readonly bool $includeEmail = false,
        protected readonly bool $includePhone = false,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/people/enrich';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return [
            'person_id' => $this->personId,
            'include_email' => $this->includeEmail,
            'include_phone' => $this->includePhone,
        ];
    }

    public function createDtoFromResponse(Response $response): EnrichPersonResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return EnrichPersonResponse::fromArray($data);
    }
}
