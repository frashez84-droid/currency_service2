<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Services;

use RuntimeException;
use Tasty\Domains\Currencies\DataTransferObjects\ActualRateData;
use Tasty\Domains\Currencies\Entities\CurrencyEntity;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;
use Tasty\Domains\Currencies\Interfaces\RateProviderSupportCryptoTypeInterface;
use Tasty\Domains\Currencies\Interfaces\RateProviderSupportFiatTypeInterface;
use Tasty\Domains\Currencies\Interfaces\RateProviderSupportVirtualTypeInterface;
use Tasty\Domains\Currencies\Services\RateProviders\ActualRateProviderContract;

class ActualRateService
{
    /** @var ActualRateProviderContract[] */
    protected array $providers;

    /**
     * @param class-string<ActualRateProviderContract>[] $providerClasses
     */
    public function __construct(
        array $providerClasses,
    ) {
        $this->providers = [];

        foreach ($providerClasses as $providerClass) {
            $provider = resolve($providerClass);

            if (! $provider instanceof ActualRateProviderContract) {
                throw new RuntimeException("Invalid provider: $providerClass");
            }

            $this->providers[] = $provider;
        }
    }

    /**
     * @throws RateUnavailableException
     */
    public function getActualRate(CurrencyEntity $currencyFrom, CurrencyEntity $currencyTo): ActualRateData
    {
        $rate = null;

        foreach ($this->providers as $provider) {
            try {
                $rate = $this->getRateFromProvider($currencyFrom, $currencyTo, $provider);
            } catch (RateUnavailableException) {
                continue;
            }

            break;
        }

        if ($rate === null) {
            throw new RateUnavailableException();
        }

        return new ActualRateData(
            rate: $rate,
        );
    }

    /**
     * @throws RateUnavailableException
     */
    protected function getRateFromProvider(
        CurrencyEntity $currencyFrom,
        CurrencyEntity $currencyTo,
        ActualRateProviderContract $provider,
    ): string {
        if (! $this->isProviderSupportCurrencyType($provider, $currencyFrom->type)) {
            throw new RateUnavailableException("Provider does not support {$currencyFrom->type->name}");
        }

        if (! $this->isProviderSupportCurrencyType($provider, $currencyTo->type)) {
            throw new RateUnavailableException("Provider does not support {$currencyTo->type->name}");
        }

        return $provider->getActualRate($currencyFrom->code, $currencyTo->code);
    }

    protected function isProviderSupportCurrencyType(ActualRateProviderContract $provider, CurrencyTypeEnum $type): bool
    {
        return match ($type) {
            CurrencyTypeEnum::Fiat => $provider instanceof RateProviderSupportFiatTypeInterface,
            CurrencyTypeEnum::Crypto => $provider instanceof RateProviderSupportCryptoTypeInterface,
            CurrencyTypeEnum::Virtual => $provider instanceof RateProviderSupportVirtualTypeInterface,
        };
    }
}
