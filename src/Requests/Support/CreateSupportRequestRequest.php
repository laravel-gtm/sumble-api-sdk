<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Support;

use LaravelGtm\SumbleSdk\Responses\Support\SupportRequestResponse;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Submit an account, billing, or product question. Routed to the Sumble
 * support inbox; replies go to your account email. Free (no credit cost).
 *
 * `POST /support`
 */
class CreateSupportRequestRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $message  Description of the request (max 5,000 characters).
     * @param  string|null  $url  The Sumble URL the request relates to, if any.
     */
    public function __construct(
        protected readonly string $message,
        protected readonly ?string $url = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/support';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        $body = ['message' => $this->message];

        if ($this->url !== null) {
            $body['url'] = $this->url;
        }

        return $body;
    }

    public function createDtoFromResponse(Response $response): SupportRequestResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return SupportRequestResponse::fromArray($data);
    }
}
