<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses;

/**
 * Contact information revealed by `POST /people/enrich`.
 */
final readonly class ContactInfo
{
    /**
     * @param  list<string>  $emails
     */
    public function __construct(
        public array $emails,
        public ?string $phone,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $emails = [];

        if (isset($data['emails']) && is_array($data['emails'])) {
            foreach ($data['emails'] as $email) {
                $emails[] = (string) $email;
            }
        }

        return new self(
            emails: $emails,
            phone: isset($data['phone']) ? (string) $data['phone'] : null,
        );
    }
}
