<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\ValueObjects;

use LaravelGtm\SumbleSdk\Enums\EntityType;
use LaravelGtm\SumbleSdk\Enums\Granularity;

/**
 * A per-entity metric selection for the `/organizations` endpoint.
 *
 * Example — surface an account's Laravel hiring footprint:
 *   new EntitySelection(EntityType::Technology, 'Laravel', ['job_post_count', 'job_post_used_count'])
 */
final readonly class EntitySelection
{
    /**
     * @param  list<string>|'all'|null  $metrics  Metric names valid for the type, or "all".
     * @param  Granularity|null  $granularity  Required for (and only valid on) `technology_category`.
     * @param  string|null  $since  Scope counts to activity since this date (YYYY-MM-DD).
     */
    public function __construct(
        public EntityType $type,
        public string $term,
        public array|string|null $metrics = 'all',
        public ?Granularity $granularity = null,
        public ?string $since = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'type' => $this->type->value,
            'term' => $this->term,
        ];

        if ($this->metrics !== null) {
            $data['metrics'] = $this->metrics;
        }

        if ($this->granularity !== null) {
            $data['granularity'] = $this->granularity->value;
        }

        if ($this->since !== null) {
            $data['since'] = $this->since;
        }

        return $data;
    }
}
