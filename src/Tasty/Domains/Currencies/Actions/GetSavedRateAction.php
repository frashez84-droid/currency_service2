<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Actions;

use Illuminate\Support\Facades\Log;
use Tasty\Core\Entities\RateEntity;
use Tasty\Core\Exceptions\EntityValidationException;
use Tasty\Core\Exceptions\RateException;
use Tasty\Core\Services\MathService;
use Tasty\Domains\Currencies\Entities\CurrencyEntity;
use Tasty\Domains\Currencies\Entities\PairEntity;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Exceptions\CurrenciesIdenticalException;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotActiveException;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\PairNotFoundException;
use Tasty\Domains\Currencies\Exceptions\RateNullException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Tasty\Domains\Currencies\Repositories\PairRepository;

class GetSavedRateAction extends AbstractAction
{
    public function __construct(
        protected CurrencyRepository $currencyRepository,
        protected PairRepository $pairRepository,
    ) {
        parent::__construct();
    }

    /**
     * @throws RepositoryException
     * @throws CurrencyNotFoundException
     * @throws CurrenciesIdenticalException
     * @throws CurrencyNotActiveException
     * @throws PairNotFoundException
     * @throws RateNullException
     */
    public function execute(string $currencyFromCode, string $currencyToCode): RateEntity
    {
        $currencyFromEntity = $this->getCurrencyEntity($currencyFromCode);
        $currencyToEntity = $this->getCurrencyEntity($currencyToCode);

        $this->areCurrenciesEqual($currencyFromCode, $currencyToCode);

        $this->checkCurrencyActivity($currencyFromEntity);
        $this->checkCurrencyActivity($currencyToEntity);

        $pairEntity = $this->pairRepository->getPair($currencyFromCode, $currencyToCode)
            ?? $this->pairRepository->getPair($currencyToCode, $currencyFromCode);

        if ($pairEntity === null) {
            throw new PairNotFoundException("Pair $currencyFromCode-$currencyToCode not found");
        }

        $this->validateRate($pairEntity);

        $isReversePair = $pairEntity->currencyFromCode === $currencyToCode;

        /** @var string $rate */
        $rate = $isReversePair
            ? $this->getReverseRate($pairEntity)
            : $pairEntity->rate;

        $roundedRate = $this->roundRate($rate, $currencyToEntity);

        try {
            return new RateEntity(
                currencyFromCode: $currencyFromCode,
                currencyToCode: $currencyToCode,
                rate: $roundedRate,
                updatedAt: $pairEntity->updatedAt,
                deletedAt: $pairEntity->deletedAt
            );
        } catch (EntityValidationException | RateException $e) {
            Log::error('Ошибка при создании RateEntity: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * @throws CurrencyNotFoundException
     * @throws RepositoryException
     */
    private function getCurrencyEntity(string $currencyCode): CurrencyEntity
    {
        $currencyEntity = $this->currencyRepository->getCurrency($currencyCode);

        if (! $currencyEntity) {
            throw new CurrencyNotFoundException("Currency $currencyCode not found");
        }

        return $currencyEntity;
    }

    /**
     * @throws CurrenciesIdenticalException
     */
    private function areCurrenciesEqual(string $currencyFromCode, string $currencyToCode): void
    {
        if ($currencyFromCode === $currencyToCode) {
            throw new CurrenciesIdenticalException(
                "Currencies $currencyFromCode and $currencyToCode are identical"
            );
        }
    }

    /**
     * @throws CurrencyNotActiveException
     */
    private function checkCurrencyActivity(CurrencyEntity $currencyEntity): void
    {
        if ($currencyEntity->active === false) {
            throw new CurrencyNotActiveException("Currency $currencyEntity->code is not active");
        }
    }

    /**
     * @throws RateNullException
     */
    private function validateRate(PairEntity $pairEntity): void
    {
        if ($pairEntity->rate === null) {
            throw new RateNullException(
                "Rate for pair $pairEntity->currencyFromCode-$pairEntity->currencyToCode is empty"
            );
        }
    }

    private function getReverseRate(PairEntity $reversePairEntity): string
    {
        /** @var string $rate */
        $rate = $reversePairEntity->rate;

        return MathService::div('1', $rate);
    }

    private function roundRate(string $rate, CurrencyEntity $currencyEntity): string
    {
        return match ($currencyEntity->type) {
            CurrencyTypeEnum::Fiat => MathService::round(
                $rate,
                config('tasty.currencies.fiat.precision.external')
            ),
            CurrencyTypeEnum::Crypto => MathService::round(
                $rate,
                config('tasty.currencies.crypto.precision.external')
            ),
            CurrencyTypeEnum::Virtual => MathService::round(
                $rate,
                config('tasty.currencies.virtual.precision.external')
            ),
        };
    }
}
