<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\ValueObjects;

use InvalidArgumentException;

/**
 * A person to resolve/enrich on the `/people` endpoint (list mode).
 *
 * Identified by Sumble `person_id`, `linkedin_url`, or work `email` — used in
 * that order of precedence. Resolving an input email costs 20 extra credits
 * when it resolves; emails that don't resolve come back unmatched, free.
 */
final readonly class PersonInput
{
    public function __construct(
        public ?int $personId = null,
        public ?string $linkedinUrl = null,
        public ?string $email = null,
    ) {
        if ($personId === null && $linkedinUrl === null && $email === null) {
            throw new InvalidArgumentException('One of personId, linkedinUrl, or email must be provided.');
        }
    }

    public static function id(int $personId): self
    {
        return new self(personId: $personId);
    }

    public static function linkedinUrl(string $linkedinUrl): self
    {
        return new self(linkedinUrl: $linkedinUrl);
    }

    public static function email(string $email): self
    {
        return new self(email: $email);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            personId: isset($data['person_id']) ? (int) $data['person_id'] : null,
            linkedinUrl: isset($data['linkedin_url']) ? (string) $data['linkedin_url'] : null,
            email: isset($data['email']) ? (string) $data['email'] : null,
        );
    }

    /**
     * @return array<string, string|int>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->personId !== null) {
            $data['person_id'] = $this->personId;
        }

        if ($this->linkedinUrl !== null) {
            $data['linkedin_url'] = $this->linkedinUrl;
        }

        if ($this->email !== null) {
            $data['email'] = $this->email;
        }

        return $data;
    }
}
