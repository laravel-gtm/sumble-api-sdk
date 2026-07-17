<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Jobs;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Responses\Jobs\JobTitleLookupResponse;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Resolve a list of job titles to their canonical Sumble job function and
 * level. 1 credit per 100 matched titles; unmatched titles are free.
 *
 * `POST /jobs/title-lookup`
 */
class JobTitleLookupRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<string>  $titles  Job titles to look up (1–1000).
     */
    public function __construct(
        protected readonly array $titles,
    ) {
        if ($titles === []) {
            throw new InvalidArgumentException('At least one title must be provided.');
        }
    }

    public function resolveEndpoint(): string
    {
        return '/jobs/title-lookup';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return ['titles' => $this->titles];
    }

    public function createDtoFromResponse(Response $response): JobTitleLookupResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return JobTitleLookupResponse::fromArray($data);
    }
}
