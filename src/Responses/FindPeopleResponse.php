<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses;

/**
 * Response from `POST /people/find`.
 */
final readonly class FindPeopleResponse
{
    /**
     * @param  list<Person>  $people
     */
    public function __construct(
        public string $id,
        public int $creditsUsed,
        public int $creditsRemaining,
        public MatchedOrganization $organization,
        public int $peopleCount,
        public string $peopleDataUrl,
        public array $people,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        /** @var array<string, mixed> $organizationData */
        $organizationData = isset($data['organization']) && is_array($data['organization'])
            ? $data['organization']
            : [];

        $people = [];

        if (isset($data['people']) && is_array($data['people'])) {
            foreach ($data['people'] as $person) {
                if (is_array($person)) {
                    /** @var array<string, mixed> $person */
                    $people[] = Person::fromArray($person);
                }
            }
        }

        return new self(
            id: (string) ($data['id'] ?? ''),
            creditsUsed: (int) ($data['credits_used'] ?? 0),
            creditsRemaining: (int) ($data['credits_remaining'] ?? 0),
            organization: MatchedOrganization::fromArray($organizationData),
            peopleCount: (int) ($data['people_count'] ?? 0),
            peopleDataUrl: (string) ($data['people_data_url'] ?? ''),
            people: $people,
        );
    }
}
