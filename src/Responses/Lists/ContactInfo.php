<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * Contact information for a person in a contact list, plus which reveals
 * have been requested for them.
 */
final readonly class ContactInfo
{
    use HydratesData;

    /**
     * @param  list<string>  $emails
     */
    public function __construct(
        public array $emails,
        public ?string $phone,
        public bool $emailRequested,
        public bool $phoneRequested,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $requested = self::nestedOrNull($data, 'requested') ?? [];

        return new self(
            emails: self::stringList($data['emails'] ?? null),
            phone: self::stringOrNull($data, 'phone'),
            emailRequested: (bool) ($requested['email'] ?? false),
            phoneRequested: (bool) ($requested['phone'] ?? false),
        );
    }
}
