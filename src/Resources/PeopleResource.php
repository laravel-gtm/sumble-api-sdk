<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Resources;

use LaravelGtm\SumbleSdk\Enums\OrderDirection;
use LaravelGtm\SumbleSdk\Enums\PeopleOrderBy;
use LaravelGtm\SumbleSdk\Enums\PersonAttribute;
use LaravelGtm\SumbleSdk\Exceptions\AsyncRequestFailedException;
use LaravelGtm\SumbleSdk\Exceptions\AsyncRequestTimedOutException;
use LaravelGtm\SumbleSdk\Requests\People\PeopleRequest;
use LaravelGtm\SumbleSdk\Responses\People\PeopleResponse;
use LaravelGtm\SumbleSdk\ValueObjects\PeopleFilter;
use LaravelGtm\SumbleSdk\ValueObjects\PersonInput;
use LaravelGtm\SumbleSdk\ValueObjects\RelatedPeopleSelection;

/**
 * `POST /people` — asynchronous in both modes: `enrich()`/`search()` start a
 * background job and return a pending response with a `requestId`; `poll()`
 * retrieves the status/result, and `wait()` blocks until the job finishes.
 */
class PeopleResource extends Resource
{
    /**
     * Resolve and enrich a list of people (list mode). Starts an async job.
     *
     * Cost (charged on success): per matched person, 1 base credit + 1 per
     * paid attribute + 1 per related person returned. Contact reveals cost
     * extra (10/email, 80/phone, first reveal only); input emails cost 20
     * per unique email that resolves.
     *
     * @param  list<PersonInput>  $people  Up to 1,000 (25 when requesting contact attributes, related people, or email identifiers).
     * @param  list<PersonAttribute>|'all'  $attributes  'all' never includes email/phone — request those explicitly.
     */
    public function enrich(
        array $people,
        array|string $attributes = [],
        ?RelatedPeopleSelection $relatedPeople = null,
    ): PeopleResponse {
        /** @var PeopleResponse */
        return $this->connector
            ->send(new PeopleRequest(
                people: $people,
                attributes: $attributes,
                relatedPeople: $relatedPeople,
            ))
            ->dtoOrFail();
    }

    /**
     * Search people within organizations (filter mode). Starts an async job.
     *
     * @param  list<PersonAttribute>|'all'  $attributes
     */
    public function search(
        PeopleFilter $filter,
        array|string $attributes = [],
        int $limit = 10,
        int $offset = 0,
        ?PeopleOrderBy $orderBy = null,
        ?OrderDirection $orderDirection = null,
    ): PeopleResponse {
        /** @var PeopleResponse */
        return $this->connector
            ->send(new PeopleRequest(
                filter: $filter,
                attributes: $attributes,
                limit: $limit,
                offset: $offset,
                orderByColumn: $orderBy,
                orderByDirection: $orderDirection,
            ))
            ->dtoOrFail();
    }

    /**
     * Poll a previously started async request. Polling is free; credits are
     * charged once, on the first poll that returns `succeeded`.
     */
    public function poll(string $requestId): PeopleResponse
    {
        /** @var PeopleResponse */
        return $this->connector
            ->send(new PeopleRequest(requestId: $requestId))
            ->dtoOrFail();
    }

    /**
     * Poll a request until it reaches a terminal status.
     *
     * @param  int  $timeoutSeconds  Give up after this many seconds.
     * @param  int  $intervalSeconds  Delay between polls.
     *
     * @throws AsyncRequestFailedException When the job finishes as `failed`.
     * @throws AsyncRequestTimedOutException When the timeout elapses first.
     */
    public function wait(string $requestId, int $timeoutSeconds = 120, int $intervalSeconds = 2): PeopleResponse
    {
        $deadline = time() + $timeoutSeconds;

        while (true) {
            $response = $this->poll($requestId);

            if ($response->succeeded()) {
                return $response;
            }

            if ($response->isTerminal()) {
                throw new AsyncRequestFailedException($requestId);
            }

            if (time() >= $deadline) {
                throw new AsyncRequestTimedOutException($requestId, $timeoutSeconds);
            }

            sleep($intervalSeconds);
        }
    }
}
