<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses;

/**
 * Response from `POST /people/enrich`.
 *
 * `cached` is true when the reveal was served from a prior lookup (no new
 * credits charged).
 */
final readonly class EnrichPersonResponse
{
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public string $url,
        public ?string $linkedinUrl,
        public ?ContactInfo $contactInfo,
        public bool $cached,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $contactInfo = null;

        if (isset($data['contact_info']) && is_array($data['contact_info'])) {
            /** @var array<string, mixed> $contactData */
            $contactData = $data['contact_info'];
            $contactInfo = ContactInfo::fromArray($contactData);
        }

        return new self(
            id: (string) ($data['id'] ?? ''),
            creditsUsed: (int) ($data['credits_used'] ?? 0),
            creditsRemaining: (int) ($data['credits_remaining'] ?? 0),
            url: (string) ($data['url'] ?? ''),
            linkedinUrl: isset($data['linkedin_url']) ? (string) $data['linkedin_url'] : null,
            contactInfo: $contactInfo,
            cached: (bool) ($data['cached'] ?? false),
        );
    }
}
