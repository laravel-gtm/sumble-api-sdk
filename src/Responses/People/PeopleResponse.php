<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\People;

use LaravelGtm\SumbleSdk\Enums\AsyncRequestStatus;
use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Response from `POST /people`.
 *
 * The endpoint is asynchronous: the kickoff call returns `requestId` with
 * `status` pending and no result; poll with the request id until `status` is
 * terminal. On `succeeded`, `people` and `total` are populated. Credits are
 * charged once, on the first poll that returns `succeeded`.
 */
final readonly class PeopleResponse
{
    use HydratesData;

    /**
     * @param  list<PersonRow>|null  $people
     * @param  int|null  $matchedCount  List mode only: how many inputs resolved to a Sumble person.
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public ?string $requestId,
        public ?AsyncRequestStatus $status,
        public ?array $people,
        public ?int $matchedCount,
        public ?int $total,
        public ?string $sourceDataUrl,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $status = self::stringOrNull($data, 'status');

        return new self(
            id: (string) ($data['id'] ?? ''),
            creditsUsed: (int) ($data['credits_used'] ?? 0),
            creditsRemaining: (int) ($data['credits_remaining'] ?? 0),
            requestId: self::stringOrNull($data, 'request_id'),
            status: $status !== null ? AsyncRequestStatus::tryFrom($status) : null,
            people: self::mapObjectsOrNull($data['people'] ?? null, PersonRow::fromArray(...)),
            matchedCount: self::intOrNull($data, 'matched_count'),
            total: self::intOrNull($data, 'total'),
            sourceDataUrl: self::stringOrNull($data, 'source_data_url'),
        );
    }

    public function isTerminal(): bool
    {
        return $this->status !== null && $this->status->isTerminal();
    }

    public function succeeded(): bool
    {
        return $this->status === AsyncRequestStatus::Succeeded;
    }
}
