<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\People;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Person-level attributes. Every field is nullable — only the attributes
 * requested via the `select` block are populated.
 */
final readonly class PersonAttributes
{
    use HydratesData;

    /**
     * @param  list<PersonTechnology>|null  $technologies  Technologies from the person's LinkedIn skills, normalized to Sumble's catalog.
     */
    public function __construct(
        public ?string $name,
        public ?string $email,
        public ?string $phone,
        public ?string $linkedinUrl,
        public ?string $jobTitle,
        public ?string $jobFunction,
        public ?string $jobLevel,
        public ?string $location,
        public ?string $country,
        public ?CurrentEmployer $currentEmployer,
        public ?array $technologies,
        public ?PersonScore $personScore,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $currentEmployer = self::nestedOrNull($data, 'current_employer');
        $personScore = self::nestedOrNull($data, 'person_score');

        return new self(
            name: self::stringOrNull($data, 'name'),
            email: self::stringOrNull($data, 'email'),
            phone: self::stringOrNull($data, 'phone'),
            linkedinUrl: self::stringOrNull($data, 'linkedin_url'),
            jobTitle: self::stringOrNull($data, 'job_title'),
            jobFunction: self::stringOrNull($data, 'job_function'),
            jobLevel: self::stringOrNull($data, 'job_level'),
            location: self::stringOrNull($data, 'location'),
            country: self::stringOrNull($data, 'country'),
            currentEmployer: $currentEmployer !== null ? CurrentEmployer::fromArray($currentEmployer) : null,
            technologies: self::mapObjectsOrNull($data['technologies'] ?? null, PersonTechnology::fromArray(...)),
            personScore: $personScore !== null ? PersonScore::fromArray($personScore) : null,
        );
    }
}
