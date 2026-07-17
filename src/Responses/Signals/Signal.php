<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Signals;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A sales-relevant event: champion movements, recent hires and promotions,
 * technology and product mentions, projects and initiatives, or technology /
 * job-function trends.
 */
final readonly class Signal
{
    use HydratesData;

    /**
     * @param  list<SignalTechnology>|null  $matchedTechnologies
     * @param  string|null  $priority  'high', 'medium', or 'low'.
     * @param  SuggestedContacts|null  $suggestedContacts  Job-post signals only: the top contacts to consider reaching out to.
     * @param  string|null  $accountStatus  'customer', 'prospect', or 'not_in_crm'; only populated with a linked CRM seat.
     */
    public function __construct(
        public ?int $signalId,
        public string $title,
        public ?string $subtitle,
        public ?string $explanation,
        public ?string $salesAngle,
        public string $date,
        public ?string $sumbleUrl,
        public string $displayType,
        public ?string $type,
        public ?array $matchedTechnologies,
        public ?string $organizationName,
        public ?int $organizationId,
        public ?int $jobPostId,
        public ?int $personId,
        public ?string $linkedinUrl,
        public ?string $location,
        public ?string $jobFunction,
        public ?string $priority,
        public ?SuggestedContacts $suggestedContacts,
        public ?string $accountStatus,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $suggestedContacts = self::nestedOrNull($data, 'suggested_contacts');

        return new self(
            signalId: self::intOrNull($data, 'signal_id'),
            title: (string) ($data['title'] ?? ''),
            subtitle: self::stringOrNull($data, 'subtitle'),
            explanation: self::stringOrNull($data, 'explanation'),
            salesAngle: self::stringOrNull($data, 'sales_angle'),
            date: (string) ($data['date'] ?? ''),
            sumbleUrl: self::stringOrNull($data, 'sumble_url'),
            displayType: (string) ($data['display_type'] ?? ''),
            type: self::stringOrNull($data, 'type'),
            matchedTechnologies: self::mapObjectsOrNull($data['matched_technologies'] ?? null, SignalTechnology::fromArray(...)),
            organizationName: self::stringOrNull($data, 'organization_name'),
            organizationId: self::intOrNull($data, 'organization_id'),
            jobPostId: self::intOrNull($data, 'job_post_id'),
            personId: self::intOrNull($data, 'person_id'),
            linkedinUrl: self::stringOrNull($data, 'linkedin_url'),
            location: self::stringOrNull($data, 'location'),
            jobFunction: self::stringOrNull($data, 'job_function'),
            priority: self::stringOrNull($data, 'priority'),
            suggestedContacts: $suggestedContacts !== null ? SuggestedContacts::fromArray($suggestedContacts) : null,
            accountStatus: self::stringOrNull($data, 'account_status'),
        );
    }
}
