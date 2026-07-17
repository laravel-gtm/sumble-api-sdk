<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Support;

/**
 * Response from the support endpoints (`POST /support` and
 * `POST /support/data-quality`).
 */
final readonly class SupportRequestResponse
{
    public function __construct(
        public string $message,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            message: (string) ($data['message'] ?? ''),
        );
    }
}
