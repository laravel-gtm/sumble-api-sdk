<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Organizations;

use LaravelGtm\SumbleSdk\Responses\Intelligence\IntelligenceBriefResponse;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;

/**
 * Retrieve the AI-generated intelligence brief for an organization. Briefs
 * are generated asynchronously: while pending, the API returns HTTP 202 with
 * a Retry-After header (no credits consumed); retry the same URL after that
 * interval. A completed brief costs 50 credits. HTTP 422 means the
 * organization does not have enough data for a brief.
 *
 * `GET /organizations/{organization_id}/intelligence-brief`
 */
class IntelligenceBriefRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(
        protected readonly int $organizationId,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/organizations/{$this->organizationId}/intelligence-brief";
    }

    public function createDtoFromResponse(Response $response): IntelligenceBriefResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        $retryAfter = $response->header('Retry-After');

        return IntelligenceBriefResponse::fromArray(
            $data,
            pending: $response->status() === 202,
            retryAfterSeconds: is_numeric($retryAfter) ? (int) $retryAfter : null,
        );
    }
}
