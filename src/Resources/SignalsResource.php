<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Resources;

use LaravelGtm\SumbleSdk\Requests\Signals\SearchPrioritySignalsRequest;
use LaravelGtm\SumbleSdk\Requests\Signals\SearchSignalsRequest;
use LaravelGtm\SumbleSdk\Responses\Signals\PrioritySignalsResponse;
use LaravelGtm\SumbleSdk\Responses\Signals\SignalsResponse;
use LaravelGtm\SumbleSdk\ValueObjects\PrioritySignalsFilter;
use LaravelGtm\SumbleSdk\ValueObjects\SignalsFilter;

/**
 * `POST /signals` and `POST /signals/priority`.
 */
class SignalsResource extends Resource
{
    /**
     * Search signals across the accounts available to your API key. Only
     * signals from the last 30 days are returned (except direct lookups by
     * signal id). 1 credit per signal returned.
     */
    public function search(?SignalsFilter $filter = null): SignalsResponse
    {
        /** @var SignalsResponse */
        return $this->connector
            ->send(new SearchSignalsRequest($filter))
            ->dtoOrFail();
    }

    /**
     * Search your Priority Signals digest items (the most recent 20 matching
     * the filters). 1 credit per priority signal returned.
     */
    public function priority(?PrioritySignalsFilter $filter = null): PrioritySignalsResponse
    {
        /** @var PrioritySignalsResponse */
        return $this->connector
            ->send(new SearchPrioritySignalsRequest($filter))
            ->dtoOrFail();
    }
}
