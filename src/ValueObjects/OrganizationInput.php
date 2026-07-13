<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\ValueObjects;

/**
 * An organization to resolve/enrich on the `/organizations` endpoint.
 *
 * Provide `id` or `slug` to identify a Sumble org directly (bypassing matching),
 * or `name`/`url` (optionally with `location`) to fuzzy-match one.
 */
final readonly class OrganizationInput
{
    public function __construct(
        public ?string $name = null,
        public ?string $url = null,
        public ?string $location = null,
        public ?int $id = null,
        public ?string $slug = null,
    ) {}

    public static function domain(string $domain, ?string $location = null): self
    {
        return new self(url: $domain, location: $location);
    }

    public static function named(string $name, ?string $location = null): self
    {
        return new self(name: $name, location: $location);
    }

    public static function id(int $id): self
    {
        return new self(id: $id);
    }

    public static function slug(string $slug): self
    {
        return new self(slug: $slug);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: isset($data['name']) ? (string) $data['name'] : null,
            url: isset($data['url']) ? (string) $data['url'] : null,
            location: isset($data['location']) ? (string) $data['location'] : null,
            id: isset($data['id']) ? (int) $data['id'] : null,
            slug: isset($data['slug']) ? (string) $data['slug'] : null,
        );
    }

    /**
     * @return array<string, string|int>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->name !== null) {
            $data['name'] = $this->name;
        }

        if ($this->url !== null) {
            $data['url'] = $this->url;
        }

        if ($this->location !== null) {
            $data['location'] = $this->location;
        }

        if ($this->id !== null) {
            $data['id'] = $this->id;
        }

        if ($this->slug !== null) {
            $data['slug'] = $this->slug;
        }

        return $data;
    }
}
