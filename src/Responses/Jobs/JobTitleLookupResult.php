<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Jobs;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A job-title classification: the original input paired with its canonical
 * job function and level. Either may be null when no confident match is
 * available.
 */
final readonly class JobTitleLookupResult
{
    use HydratesData;

    public function __construct(
        public string $input,
        public ?MatchedJobFunction $jobFunction,
        public ?MatchedJobLevel $jobLevel,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $jobFunction = self::nestedOrNull($data, 'job_function');
        $jobLevel = self::nestedOrNull($data, 'job_level');

        return new self(
            input: (string) ($data['input'] ?? ''),
            jobFunction: $jobFunction !== null ? MatchedJobFunction::fromArray($jobFunction) : null,
            jobLevel: $jobLevel !== null ? MatchedJobLevel::fromArray($jobLevel) : null,
        );
    }
}
