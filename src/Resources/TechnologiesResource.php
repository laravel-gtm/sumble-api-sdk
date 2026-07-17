<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Resources;

use LaravelGtm\SumbleSdk\Requests\Technologies\FindTechnologiesRequest;
use LaravelGtm\SumbleSdk\Requests\Technologies\LookupTechnologiesRequest;
use LaravelGtm\SumbleSdk\Requests\Technologies\LookupTechnologyCategoriesRequest;
use LaravelGtm\SumbleSdk\Responses\Technologies\FindTechnologiesResponse;
use LaravelGtm\SumbleSdk\Responses\Technologies\LookupTechnologiesResponse;
use LaravelGtm\SumbleSdk\Responses\Technologies\LookupTechnologyCategoriesResponse;

/**
 * `POST /technologies/find`, `POST /technologies/lookup`, and
 * `POST /technologies/categories/lookup`. Use these to resolve valid
 * technology slugs before building filters for the core data endpoints.
 */
class TechnologiesResource extends Resource
{
    /**
     * Search the technology catalog by (partial) name. 1 credit per request
     * that returns at least one technology.
     */
    public function find(string $query): FindTechnologiesResponse
    {
        /** @var FindTechnologiesResponse */
        return $this->connector
            ->send(new FindTechnologiesRequest($query))
            ->dtoOrFail();
    }

    /**
     * Resolve known names/slugs/aliases to canonical technologies, one
     * result per input in input order. 1 credit per 100 matched.
     *
     * @param  list<string>  $technologies  Up to 1,000 entries.
     */
    public function lookup(array $technologies): LookupTechnologiesResponse
    {
        /** @var LookupTechnologiesResponse */
        return $this->connector
            ->send(new LookupTechnologiesRequest($technologies))
            ->dtoOrFail();
    }

    /**
     * Resolve category slugs/names to canonical categories with their
     * constituent technologies. 1 credit per 100 matched.
     *
     * @param  list<string>  $technologyCategories  Up to 1,000 entries.
     */
    public function lookupCategories(array $technologyCategories): LookupTechnologyCategoriesResponse
    {
        /** @var LookupTechnologyCategoriesResponse */
        return $this->connector
            ->send(new LookupTechnologyCategoriesRequest($technologyCategories))
            ->dtoOrFail();
    }
}
