<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Person-level attributes selectable on the `/people` endpoint (and for
 * related people on the people, jobs, and teams endpoints).
 *
 * `person_id` and `sumble_url` are always included for free. Contact
 * attributes (`email`, `phone`) must be requested explicitly — never part of
 * "all" — and are only available in list mode for up to 25 people. `confidence`
 * is only available on related people; `person_score` only in filter mode with
 * exactly one organization in scope and an ICP configured.
 */
enum PersonAttribute: string
{
    case Name = 'name';
    case Email = 'email';
    case Phone = 'phone';
    case LinkedinUrl = 'linkedin_url';
    case JobTitle = 'job_title';
    case JobFunction = 'job_function';
    case JobLevel = 'job_level';
    case Location = 'location';
    case Country = 'country';
    case CurrentEmployer = 'current_employer';
    case Technologies = 'technologies';
    case PersonScore = 'person_score';
    case Confidence = 'confidence';
}
