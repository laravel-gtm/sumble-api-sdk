<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A person inside a contact list, with enriched profile data and any revealed
 * contact information.
 */
final readonly class ContactListPerson
{
    use HydratesData;

    /**
     * @param  int|string  $id  Sumble person id (may be a string identifier for some entries).
     */
    public function __construct(
        public int|string $id,
        public string $url,
        public string $name,
        public ?string $jobTitle,
        public ?string $jobFunctionName,
        public ?string $jobFunctionSlug,
        public ?string $linkedinUrl,
        public ?int $organizationId,
        public ?string $organizationName,
        public ?string $organizationSlug,
        public ?ContactInfo $contactInfo,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $id = $data['id'] ?? 0;
        $contactInfo = self::nestedOrNull($data, 'contact_info');

        return new self(
            id: is_int($id) ? $id : (string) (is_scalar($id) ? $id : 0),
            url: (string) ($data['url'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            jobTitle: self::stringOrNull($data, 'job_title'),
            jobFunctionName: self::stringOrNull($data, 'job_function_name'),
            jobFunctionSlug: self::stringOrNull($data, 'job_function_slug'),
            linkedinUrl: self::stringOrNull($data, 'linkedin_url'),
            organizationId: self::intOrNull($data, 'organization_id'),
            organizationName: self::stringOrNull($data, 'organization_name'),
            organizationSlug: self::stringOrNull($data, 'organization_slug'),
            contactInfo: $contactInfo !== null ? ContactInfo::fromArray($contactInfo) : null,
        );
    }
}
