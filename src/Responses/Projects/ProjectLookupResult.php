<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Responses\Projects;

use LaravelGtm\SumbleSdk\Responses\Concerns\HydratesData;

/**
 * A single project lookup result: the original input paired with the matched
 * project, or null when nothing matches.
 */
final readonly class ProjectLookupResult
{
    use HydratesData;

    public function __construct(
        public string $input,
        public ?Project $project,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $project = self::nestedOrNull($data, 'project');

        return new self(
            input: (string) ($data['input'] ?? ''),
            project: $project !== null ? Project::fromArray($project) : null,
        );
    }
}
