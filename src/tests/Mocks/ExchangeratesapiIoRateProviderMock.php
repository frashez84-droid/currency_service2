<?php

declare(strict_types=1);

namespace Tests\Mocks;

use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;
use Tasty\Domains\Currencies\Exceptions\UnexpectedResponseException;
use Tasty\Domains\Currencies\Services\RateProviders\ExchangeratesapiIoRateProvider;

class ExchangeratesapiIoRateProviderMock extends ExchangeratesapiIoRateProvider
{
    /**
     * @throws RateUnavailableException
     */
    public function callGetActualRate(string $currencyFromCode, string $currencyToCode): string
    {
        return $this->getActualRate($currencyFromCode, $currencyToCode);
    }

    /**
     * @throws RateUnavailableException
     */
    public function callGetLatest(string $base): array
    {
        return $this->getLatest($base);
    }

    /**
     * @throws UnexpectedResponseException
     * @throws \JsonException
     */
    public function callRequestLatest(string $base): array
    {
        return $this->requestLatest($base);
    }
}
