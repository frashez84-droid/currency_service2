<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Exceptions;

class RateUnavailableException extends AbstractException
{
    protected string $errorMessage = 'rate_unavailable';
}
