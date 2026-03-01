<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Listeners;

use Tasty\Domains\Currencies\Events\CurrencyActivatedEvent;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Jobs\UpdatePairRateJob;
use Tasty\Domains\Currencies\Repositories\PairRepository;

class UpdateCurrencyActivePairsRateListener extends AbstractListener
{
    public function __construct(
        protected PairRepository $pairRepository,
    ) {
    }

    /**
     * @throws RepositoryException
     */
    public function handle(CurrencyActivatedEvent $event): void
    {
        $pairs = $this->pairRepository->getPairsByCurrency(
            currencyCode: $event->currencyCode,
            onlyActive: true,
        );

        foreach ($pairs as $pair) {
            UpdatePairRateJob::dispatch($pair->currencyFromCode, $pair->currencyToCode);
        }
    }
}
