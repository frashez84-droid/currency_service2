<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Services\RateProviders;

use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;

interface ActualRateProviderContract
{
    /**
     * @return string Rate
     *
     * @throws RateUnavailableException
     */
    public function getActualRate(string $currencyFromCode, string $currencyToCode): string;
}
