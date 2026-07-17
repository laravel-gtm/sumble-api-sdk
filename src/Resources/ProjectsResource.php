<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Resources;

use LaravelGtm\SumbleSdk\Requests\Projects\LookupProjectsRequest;
use LaravelGtm\SumbleSdk\Responses\Projects\LookupProjectsResponse;

/**
 * `POST /projects/lookup`.
 */
class ProjectsResource extends Resource
{
    /**
     * Resolve project names or slugs to canonical Sumble projects, one
     * result per input in input order. 1 credit per 100 matched.
     *
     * @param  list<string>  $projects  Up to 1,000 entries.
     */
    public function lookup(array $projects): LookupProjectsResponse
    {
        /** @var LookupProjectsResponse */
        return $this->connector
            ->send(new LookupProjectsRequest($projects))
            ->dtoOrFail();
    }
}
