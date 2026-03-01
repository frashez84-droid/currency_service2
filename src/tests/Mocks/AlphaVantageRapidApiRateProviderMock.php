<?php

declare(strict_types=1);

namespace Tests\Mocks;

use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;
use Tasty\Domains\Currencies\Exceptions\UnexpectedResponseException;
use Tasty\Domains\Currencies\Services\RateProviders\AlphaVantageRapidApiRateProvider;

class AlphaVantageRapidApiRateProviderMock extends AlphaVantageRapidApiRateProvider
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
    public function callGetCurrencyExchangeRate(string $fromCurrency, string $toCurrency): array
    {
        return $this->getCurrencyExchangeRate($fromCurrency, $toCurrency);
    }

    /**
     * @throws UnexpectedResponseException
     * @throws \JsonException
     */
    public function callRequestCurrencyExchangeRate(string $fromCurrency, string $toCurrency): array
    {
        return $this->requestCurrencyExchangeRate($fromCurrency, $toCurrency);
    }
}
