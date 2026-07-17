<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Lists;

/**
 * Response from `POST /contact-lists/{list_id}/people`. People already on
 * the list are silently skipped.
 */
final readonly class AddContactsResponse
{
    public function __construct(
        public string $url,
        public int $added,
        public int $alreadyOnList,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            url: (string) ($data['url'] ?? ''),
            added: (int) ($data['added'] ?? 0),
            alreadyOnList: (int) ($data['already_on_list'] ?? 0),
        );
    }
}
