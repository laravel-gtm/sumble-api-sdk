<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Signals;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A suggested contact on a job-post signal, with a relevance score from 1 to
 * 10 (higher is a stronger match).
 */
final readonly class SuggestedContact
{
    use HydratesData;

    public function __construct(
        public ?int $personId,
        public ?string $name,
        public ?string $title,
        public ?string $linkedinUrl,
        public ?float $score,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            personId: self::intOrNull($data, 'person_id'),
            name: self::stringOrNull($data, 'name'),
            title: self::stringOrNull($data, 'title'),
            linkedinUrl: self::stringOrNull($data, 'linkedin_url'),
            score: self::floatOrNull($data, 'score'),
        );
    }
}
