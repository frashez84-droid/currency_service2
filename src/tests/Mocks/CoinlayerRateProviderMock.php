<?php

declare(strict_types=1);

namespace Tests\Mocks;

use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;
use Tasty\Domains\Currencies\Exceptions\UnexpectedResponseException;
use Tasty\Domains\Currencies\Services\RateProviders\CoinlayerRateProvider;

class CoinlayerRateProviderMock extends CoinlayerRateProvider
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
    public function callGetLive(string $base): array
    {
        return $this->getLive($base);
    }

    /**
     * @throws UnexpectedResponseException
     * @throws \JsonException
     */
    public function callRequestLive(string $target): array
    {
        return $this->requestLive($target);
    }
}
