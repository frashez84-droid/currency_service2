<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Services\RateProviders;

use RuntimeException;
use Tasty\Domains\Currencies\Exceptions\PairNotFoundException;
use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;
use Tasty\Domains\Currencies\Interfaces\RateProviderSupportCryptoTypeInterface;
use Tasty\Domains\Currencies\Interfaces\RateProviderSupportFiatTypeInterface;
use Tasty\Domains\Currencies\Interfaces\RateProviderSupportVirtualTypeInterface;
use Tasty\Domains\Currencies\Repositories\StaticPairRepository;
use Throwable;

class StaticRateProvider extends AbstractRateProvider implements
    ActualRateProviderContract,
    RateProviderSupportCryptoTypeInterface,
    RateProviderSupportFiatTypeInterface,
    RateProviderSupportVirtualTypeInterface
{
    /**
     * @throws RateUnavailableException
     */
    public function getActualRate(string $currencyFromCode, string $currencyToCode): string
    {
        try {
            $staticPairRepository = new StaticPairRepository();
            $pairEntity = $staticPairRepository->getPair($currencyFromCode, $currencyToCode);

            if ($pairEntity === null) {
                throw new PairNotFoundException("Pair $currencyFromCode-$currencyToCode not found");
            }

            if ($pairEntity->rate === null) {
                throw new RuntimeException('Rate not found');
            }

            if (! is_string($pairEntity->rate)) {
                throw new RuntimeException('Rate is not a string');
            }

            if (! is_numeric($pairEntity->rate)) {
                throw new RuntimeException('Rate is not numeric');
            }

            return $pairEntity->rate;
        } catch (Throwable $exception) {
            throw new RateUnavailableException(
                message: $exception->getMessage(),
                previous: $exception,
            );
        }
    }
}
