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
 * Report incorrect, missing, or stale Sumble data. Routed to the Sumble data
 * team for triage; replies go to your account email. Free (no credit cost).
 *
 * `POST /support/data-quality`
 */
class CreateDataQualityReportRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  string  $message  Description of the issue (max 5,000 characters).
     * @param  string|null  $url  The Sumble URL the issue relates to, if any.
     * @param  string|null  $pageTitle  The title of the Sumble page the issue relates to.
     */
    public function __construct(
        protected readonly string $message,
        protected readonly ?string $url = null,
        protected readonly ?string $pageTitle = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/support/data-quality';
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

        if ($this->pageTitle !== null) {
            $body['page_title'] = $this->pageTitle;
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
