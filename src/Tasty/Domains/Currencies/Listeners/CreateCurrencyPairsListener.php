<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Listeners;

use Illuminate\Support\Arr;
use Tasty\Domains\Currencies\Entities\CurrencyEntity;
use Tasty\Domains\Currencies\Events\CurrencyCreatedEvent;
use Tasty\Domains\Currencies\Events\CurrencyRestoredEvent;
use Tasty\Domains\Currencies\Events\PairCreatedEvent;
use Tasty\Domains\Currencies\Events\PairRestoredEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\PairAlreadyExistsException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Tasty\Domains\Currencies\Repositories\PairRepository;

class CreateCurrencyPairsListener extends AbstractListener
{
    public function __construct(
        protected CurrencyRepository $currencyRepository,
        protected PairRepository $pairRepository,
    ) {
    }

    /**
     * @throws CurrencyNotFoundException
     * @throws PairAlreadyExistsException
     * @throws RepositoryException
     */
    public function handle(CurrencyCreatedEvent | CurrencyRestoredEvent $event): void
    {
        $currencyEntities = $this->currencyRepository->getCurrencies();

        $sourceCurrencyEntity = $this->getSourceCurrencyEntity($currencyEntities, $event->currencyCode);

        $codePairs = $this->makeCodePairs($sourceCurrencyEntity, $currencyEntities);

        foreach ($codePairs as $codePair) {
            $this->createOrRestorePairIfNeeded(...$codePair);
        }
    }

    /**
     * @param CurrencyEntity[] $currencyEntities
     *
     * @throws CurrencyNotFoundException
     */
    public function getSourceCurrencyEntity(array $currencyEntities, string $currencyCode): CurrencyEntity
    {
        $sourceCurrencyEntity = Arr::first(
            $currencyEntities,
            fn (CurrencyEntity $currencyEntity) => $currencyEntity->code === $currencyCode,
        );

        if (! $sourceCurrencyEntity) {
            throw new CurrencyNotFoundException("Currency $currencyCode not found");
        }

        return $sourceCurrencyEntity;
    }

    /**
     * @param CurrencyEntity[] $currencyEntities
     * @return array<int, array{0: string, 1: string}>
     */
    protected function makeCodePairs(CurrencyEntity $sourceCurrencyEntity, array $currencyEntities): array
    {
        $pairs = [];

        foreach ($currencyEntities as $targetCurrencyEntity) {
            if ($targetCurrencyEntity->code === $sourceCurrencyEntity->code) {
                continue;
            }

            $pairs[] = [
                $sourceCurrencyEntity->code,
                $targetCurrencyEntity->code,
            ];
        }

        return $pairs;
    }

    protected function createOrRestorePairIfNeeded(string $fromCode, string $toCode): void
    {
        $pairEntity = $this->pairRepository->getPair(
            currencyFromCode: $fromCode,
            currencyToCode: $toCode,
            withDeleted: true,
        ) ?? $this->pairRepository->getPair(
            currencyFromCode: $toCode,
            currencyToCode: $fromCode,
            withDeleted: true,
        );

        if (! $pairEntity) {
            $this->createPair($fromCode, $toCode);
        } elseif ($pairEntity->deletedAt) {
            $this->restorePair($pairEntity->currencyFromCode, $pairEntity->currencyToCode);
        }
    }

    /**
     * @throws PairAlreadyExistsException
     * @throws CurrencyNotFoundException
     * @throws RepositoryException
     */
    protected function createPair(string $fromCode, string $toCode): void
    {
        $this->pairRepository->createPair(
            currencyFromCode: $fromCode,
            currencyToCode: $toCode,
        );

        PairCreatedEvent::dispatch(
            $fromCode,
            $toCode,
        );
    }

    /**
     * @throws RepositoryException
     */
    protected function restorePair(string $fromCode, string $toCode): void
    {
        $this->pairRepository->restorePair(
            currencyFromCode: $fromCode,
            currencyToCode: $toCode,
        );

        PairRestoredEvent::dispatch(
            $fromCode,
            $toCode,
        );
    }
}
