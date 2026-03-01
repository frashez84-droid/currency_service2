<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Listeners;

use Tasty\Domains\Currencies\Events\CurrencyDeletedEvent;
use Tasty\Domains\Currencies\Events\PairDeletedEvent;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Repositories\PairRepository;

class DeleteCurrencyPairsListener extends AbstractListener
{
    public function __construct(
        protected PairRepository $pairRepository,
    ) {
    }

    /**
     * @throws RepositoryException
     */
    public function handle(CurrencyDeletedEvent $event): void
    {
        $pairEntities = $this->pairRepository->getPairsByCurrency(
            currencyCode: $event->currencyCode,
        );

        foreach ($pairEntities as $pairEntity) {
            if ($pairEntity->deletedAt) {
                continue;
            }

            $this->pairRepository->deletePair(
                currencyFromCode: $pairEntity->currencyFromCode,
                currencyToCode: $pairEntity->currencyToCode,
            );

            PairDeletedEvent::dispatch(
                $pairEntity->currencyFromCode,
                $pairEntity->currencyToCode,
            );
        }
    }
}
