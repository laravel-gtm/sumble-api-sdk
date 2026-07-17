<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Requests\Technologies;

use InvalidArgumentException;
use LaravelGtm\SumbleSdk\Responses\Technologies\LookupTechnologyCategoriesResponse;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Resolve a list of technology category slugs or names to their canonical
 * Sumble categories, each with the technologies it contains (most-mentioned
 * first). 1 credit per 100 matched categories; unmatched inputs are free.
 *
 * `POST /technologies/categories/lookup`
 */
class LookupTechnologyCategoriesRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    /**
     * @param  list<string>  $technologyCategories  Category slugs or names to look up (1–1000).
     */
    public function __construct(
        protected readonly array $technologyCategories,
    ) {
        if ($technologyCategories === []) {
            throw new InvalidArgumentException('At least one technology category must be provided.');
        }
    }

    public function resolveEndpoint(): string
    {
        return '/technologies/categories/lookup';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return ['technology_categories' => $this->technologyCategories];
    }

    public function createDtoFromResponse(Response $response): LookupTechnologyCategoriesResponse
    {
        /** @var array<string, mixed> $data */
        $data = $response->json();

        return LookupTechnologyCategoriesResponse::fromArray($data);
    }
}
