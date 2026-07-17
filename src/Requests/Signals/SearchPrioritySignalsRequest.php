<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Signals;

use LaravelGtm\SumbleSdk\Responses\Signals\PrioritySignalsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\PrioritySignalsFilter;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Search your Priority Signals digest items — AI-generated summaries of the
 * highest-priority signals in your account feed. Returns the most recent 20
 * matching the filters. 1 credit per priority signal returned.
 *
 * `POST /signals/priority`
 */
class SearchPrioritySignalsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly ?PrioritySignalsFilter $filter = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/signals/priority';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        if ($this->filter === null) {
            return [];
        }

        return ['filter' => $this->filter->toArray()];
    }

    public function createDtoFromResponse(Response $response): PrioritySignalsResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return PrioritySignalsResponse::fromArray($data);
    }
}
