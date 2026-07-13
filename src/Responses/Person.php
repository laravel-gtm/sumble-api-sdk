<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses;

use LaravelGtm\SumbleSdk\Requests\EnrichPersonRequest;

/**
 * A person returned by `POST /people/find`.
 *
 * Use `id` (the Sumble person id) with {@see EnrichPersonRequest}
 * to reveal contact information.
 */
final readonly class Person
{
    public function __construct(
        public int $id,
        public string $url,
        public ?string $linkedinUrl,
        public string $name,
        public ?string $jobTitle,
        public ?string $jobFunction,
        public ?string $jobLevel,
        public ?string $location,
        public ?string $country,
        public ?string $startDate,
        public ?string $countryCode,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) ($data['id'] ?? 0),
            url: (string) ($data['url'] ?? ''),
            linkedinUrl: isset($data['linkedin_url']) ? (string) $data['linkedin_url'] : null,
            name: (string) ($data['name'] ?? ''),
            jobTitle: isset($data['job_title']) ? (string) $data['job_title'] : null,
            jobFunction: isset($data['job_function']) ? (string) $data['job_function'] : null,
            jobLevel: isset($data['job_level']) ? (string) $data['job_level'] : null,
            location: isset($data['location']) ? (string) $data['location'] : null,
            country: isset($data['country']) ? (string) $data['country'] : null,
            startDate: isset($data['start_date']) ? (string) $data['start_date'] : null,
            countryCode: isset($data['country_code']) ? (string) $data['country_code'] : null,
        );
    }
}
