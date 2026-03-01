<?php

declare(strict_types=1);

namespace Tests\Mocks;

use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;
use Tasty\Domains\Currencies\Exceptions\UnexpectedResponseException;
use Tasty\Domains\Currencies\Services\RateProviders\CurrateRuRateProvider;

class CurrateRuRateProviderMock extends CurrateRuRateProvider
{
    /**
     * @throws RateUnavailableException
     */
    public function callGetActualRate(string $currencyFromCode, string $currencyToCode): string
    {
        return $this->getActualRate($currencyFromCode, $currencyToCode);
    }

    /**
     * @throws UnexpectedResponseException
     * @throws \JsonException
     */
    public function callGetRates(string $pairs): array
    {
        return $this->getRates($pairs);
    }

    /**
     * @throws UnexpectedResponseException
     * @throws \JsonException
     */
    public function callRequestRates(string $pairs): array
    {
        return $this->requestRates($pairs);
    }
}
