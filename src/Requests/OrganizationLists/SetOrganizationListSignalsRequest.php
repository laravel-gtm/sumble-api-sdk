<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\OrganizationLists;

use LaravelGtm\SumbleSdk\Responses\Lists\OrganizationListSignalsSetting;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Include or exclude an organization list's accounts from future Signals
 * delivery. Lists are included by default. Free (no credit cost).
 *
 * `POST /organization-lists/{list_id}/signals`
 */
class SetOrganizationListSignalsRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected readonly int $listId,
        protected readonly bool $includeInSignals,
    ) {}

    public function resolveEndpoint(): string
    {
        return "/organization-lists/{$this->listId}/signals";
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return ['include_in_signals' => $this->includeInSignals];
    }

    public function createDtoFromResponse(Response $response): OrganizationListSignalsSetting
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return OrganizationListSignalsSetting::fromArray($data);
    }
}
