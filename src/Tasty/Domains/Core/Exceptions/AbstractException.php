<?php

declare(strict_types=1);

namespace Tasty\Domains\Core\Exceptions;

use Modules\ErrorHandler\Contracts\Handleable;
use Tasty\Core\Exceptions\AbstractException as BaseException;

abstract class AbstractException extends BaseException implements Handleable
{
    protected string $errorMessage = "unpredicted_exception";
    protected array $substitutionData = [];

    protected bool $shouldNotReport = false;
    protected bool $externalLogTrackerReportDisabled = false;

    public function getHandlerKey(): string
    {
        return $this->errorMessage;
    }

    public function getHandlerContext(): array
    {
        return $this->substitutionData;
    }

    public function shouldNotReport(): bool
    {
        return $this->shouldNotReport;
    }

    public function externalLogTrackerReportDisabled(): bool
    {
        return $this->externalLogTrackerReportDisabled;
    }
}
