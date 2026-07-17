<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Signals;

use LaravelGtm\SumbleSdk\Responses\Signals\SignalsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\SignalsFilter;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Search Sumble Signals across the accounts available to your API key.
 * Returns only signals from the last 30 days, except direct lookups by
 * signal id. 1 credit per signal returned.
 *
 * `POST /signals`
 */
class SearchSignalsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly ?SignalsFilter $filter = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/signals';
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

    public function createDtoFromResponse(Response $response): SignalsResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return SignalsResponse::fromArray($data);
    }
}
