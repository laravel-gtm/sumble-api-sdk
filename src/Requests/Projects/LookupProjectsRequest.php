<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Projects;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Responses\Projects\LookupProjectsResponse;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Resolve a list of project names or slugs to their canonical Sumble
 * projects. One result per input, in input order. 1 credit per 100 matched
 * projects; unmatched inputs are free.
 *
 * `POST /projects/lookup`
 */
class LookupProjectsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<string>  $projects  Project names or slugs to look up (1–1000).
     */
    public function __construct(
        protected readonly array $projects,
    ) {
        if ($projects === []) {
            throw new InvalidArgumentException('At least one project must be provided.');
        }
    }

    public function resolveEndpoint(): string
    {
        return '/projects/lookup';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return ['projects' => $this->projects];
    }

    public function createDtoFromResponse(Response $response): LookupProjectsResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return LookupProjectsResponse::fromArray($data);
    }
}
