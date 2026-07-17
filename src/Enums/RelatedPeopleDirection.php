<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Enums;

/**
 * Hierarchy direction(s) for related people on the `/people` endpoint.
 * Relationships are inferred from org structure and seniority, not actual
 * reporting lines.
 */
enum RelatedPeopleDirection: string
{
    case Managers = 'managers';
    case DirectReports = 'direct_reports';
}
