<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\ValueObjects;

use LaravelGtm\SumbleSdk\Enums\SignalPriority;

/**
 * Filter for `/signals` search. All fields are optional; filters are combined
 * with AND, values inside each array with OR. Only signals from the last 30
 * days are returned, except direct lookups by `signalIds`.
 */
final readonly class SignalsFilter
{
    /**
     * @param  list<int>|null  $organizationIds
     * @param  list<int>|null  $personIds
     * @param  list<int>|null  $signalIds
     * @param  list<string>|null  $technologySlugs  Canonical slugs such as `kubernetes` or `salesforce`.
     * @param  list<string>|null  $jobFunctions  Job function names such as `Engineering` or `Sales`.
     * @param  list<SignalPriority>|null  $priorities
     * @param  list<int>|null  $accountListIds  Restrict to accounts in these saved lists.
     */
    public function __construct(
        public ?array $organizationIds = null,
        public ?array $personIds = null,
        public ?array $signalIds = null,
        public ?array $technologySlugs = null,
        public ?array $jobFunctions = null,
        public ?array $priorities = null,
        public ?array $accountListIds = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->organizationIds !== null) {
            $data['organization_ids'] = $this->organizationIds;
        }

        if ($this->personIds !== null) {
            $data['person_ids'] = $this->personIds;
        }

        if ($this->signalIds !== null) {
            $data['signal_ids'] = $this->signalIds;
        }

        if ($this->technologySlugs !== null) {
            $data['technology_slugs'] = $this->technologySlugs;
        }

        if ($this->jobFunctions !== null) {
            $data['job_functions'] = $this->jobFunctions;
        }

        if ($this->priorities !== null) {
            $data['priorities'] = array_map(
                static fn (SignalPriority $priority): string => $priority->value,
                $this->priorities,
            );
        }

        if ($this->accountListIds !== null) {
            $data['account_list_ids'] = $this->accountListIds;
        }

        return $data;
    }
}
