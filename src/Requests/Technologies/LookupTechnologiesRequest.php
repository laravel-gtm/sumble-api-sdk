<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Technologies;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Responses\Technologies\LookupTechnologiesResponse;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Resolve a list of technology names, slugs, or aliases to their canonical
 * Sumble technologies. One result per input, in input order. 1 credit per
 * 100 matched technologies; unmatched inputs are free.
 *
 * `POST /technologies/lookup`
 */
class LookupTechnologiesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<string>  $technologies  Names, slugs, or aliases to look up (1–1000).
     */
    public function __construct(
        protected readonly array $technologies,
    ) {
        if ($technologies === []) {
            throw new InvalidArgumentException('At least one technology must be provided.');
        }
    }

    public function resolveEndpoint(): string
    {
        return '/technologies/lookup';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return ['technologies' => $this->technologies];
    }

    public function createDtoFromResponse(Response $response): LookupTechnologiesResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return LookupTechnologiesResponse::fromArray($data);
    }
}
