<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Actions;

use Tasty\Domains\Currencies\Events\CurrencyRestoredEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\InvalidStateTransitionException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;

class RestoreCurrencyAction extends AbstractAction
{
    public function __construct(
        protected CurrencyRepository $currencyRepository,
    ) {
        parent::__construct();
    }

    /**
     * @throws CurrencyNotFoundException
     * @throws InvalidStateTransitionException
     * @throws RepositoryException
     */
    public function execute(string $currencyCode): void
    {
        $currencyEntity = $this->currencyRepository->getCurrency(
            code: $currencyCode,
            withDeleted: true,
        );

        if (! $currencyEntity) {
            throw new CurrencyNotFoundException("Currency $currencyCode not found");
        }

        if (! $currencyEntity->deletedAt) {
            throw new InvalidStateTransitionException("Currency $currencyCode is not deleted");
        }

        $this->currencyRepository->restoreCurrency(
            code: $currencyCode,
        );

        CurrencyRestoredEvent::dispatch($currencyCode);
    }
}
