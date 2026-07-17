<?php

declare(strict_types=1);

namespace LaravelGtm\SumbleSdk\Resources;

use LaravelGtm\SumbleSdk\Requests\Support\CreateDataQualityReportRequest;
use LaravelGtm\SumbleSdk\Requests\Support\CreateSupportRequestRequest;
use LaravelGtm\SumbleSdk\Responses\Support\SupportRequestResponse;

/**
 * `/support` endpoints. Both are free and reply to your account email.
 */
class SupportResource extends Resource
{
    /**
     * Report incorrect, missing, or stale Sumble data.
     */
    public function reportDataQualityIssue(string $message, ?string $url = null, ?string $pageTitle = null): SupportRequestResponse
    {
        /** @var SupportRequestResponse */
        return $this->connector
            ->send(new CreateDataQualityReportRequest($message, $url, $pageTitle))
            ->dtoOrFail();
    }

    /**
     * Submit an account, billing, or product question.
     */
    public function submitRequest(string $message, ?string $url = null): SupportRequestResponse
    {
        /** @var SupportRequestResponse */
        return $this->connector
            ->send(new CreateSupportRequestRequest($message, $url))
            ->dtoOrFail();
    }
}
