<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Listeners;

use Tasty\Domains\Currencies\Events\CurrencyDeactivatedEvent;
use Tasty\Domains\Currencies\Events\PairUpdatedEvent;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Repositories\PairRepository;

class ClearCurrencyPairsRateListener extends AbstractListener
{
    public function __construct(
        protected PairRepository $pairRepository,
    ) {
    }

    /**
     * @throws RepositoryException
     */
    public function handle(CurrencyDeactivatedEvent $event): void
    {
        $pairs = $this->pairRepository->getPairsByCurrency(
            currencyCode: $event->currencyCode,
            withDeleted: true,
        );

        foreach ($pairs as $pair) {
            $this->pairRepository->updatePairRate(
                currencyFromCode: $pair->currencyFromCode,
                currencyToCode: $pair->currencyToCode,
                rate: null,
                withDeleted: true,
            );

            PairUpdatedEvent::dispatch($pair->currencyFromCode, $pair->currencyToCode);
        }
    }
}
