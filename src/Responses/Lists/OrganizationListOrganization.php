<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * An organization inside a saved list. `sumbleUrl` is the Sumble profile;
 * `url` is the organization's own website. `accountStatus` is null when CRM
 * status is unavailable to the caller (vs 'not_in_crm' for a missing record).
 */
final readonly class OrganizationListOrganization
{
    use HydratesData;

    public function __construct(
        public ?int $id,
        public ?string $name,
        public ?string $slug,
        public ?string $sumbleUrl,
        public ?string $url,
        public ?int $employeeCount,
        public ?string $accountStatus,
        public ?string $crmUrl,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: self::intOrNull($data, 'id'),
            name: self::stringOrNull($data, 'name'),
            slug: self::stringOrNull($data, 'slug'),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
            url: self::stringOrNull($data, 'url'),
            employeeCount: self::intOrNull($data, 'employee_count'),
            accountStatus: self::stringOrNull($data, 'account_status'),
            crmUrl: self::stringOrNull($data, 'crm_url'),
        );
    }
}
