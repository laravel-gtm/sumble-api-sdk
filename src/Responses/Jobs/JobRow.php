<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Jobs;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;
use LaravelGtm\SumbleSdk\Responses\People\RelatedPersonRow;

/**
 * A single job result: the echoed input (list mode only), the job id and
 * Sumble URL, the requested attributes, and any requested related people
 * (scored hiring managers / team members).
 */
final readonly class JobRow
{
    use HydratesData;

    /**
     * @param  int|null  $inputJobId  The input entry this row corresponds to (list mode only).
     * @param  list<RelatedPersonRow>|null  $relatedPeople  Present (possibly empty) when requested and the job matched.
     */
    public function __construct(
        public ?int $inputJobId,
        public ?int $jobId,
        public ?string $sumbleUrl,
        public ?JobAttributes $attributes,
        public ?array $relatedPeople,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $input = self::nestedOrNull($data, 'input');
        $attributes = self::nestedOrNull($data, 'attributes');

        return new self(
            inputJobId: $input !== null && isset($input['job_id']) ? (int) $input['job_id'] : null,
            jobId: self::intOrNull($data, 'job_id'),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
            attributes: $attributes !== null ? JobAttributes::fromArray($attributes) : null,
            relatedPeople: self::mapObjectsOrNull($data['related_people'] ?? null, RelatedPersonRow::fromArray(...)),
        );
    }

    /**
     * Whether the input entry matched a Sumble job.
     */
    public function matched(): bool
    {
        return $this->jobId !== null;
    }
}
