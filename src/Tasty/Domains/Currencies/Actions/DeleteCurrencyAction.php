<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Actions;

use Tasty\Domains\Currencies\Events\CurrencyDeletedEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\InvalidStateTransitionException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;

class DeleteCurrencyAction extends AbstractAction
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
        );

        if (! $currencyEntity) {
            throw new CurrencyNotFoundException("Currency $currencyCode not found");
        }

        if ($currencyEntity->active) {
            throw new InvalidStateTransitionException("Cannot delete currency $currencyCode while it is active");
        }

        $this->currencyRepository->deleteCurrency(
            code: $currencyCode,
        );

        CurrencyDeletedEvent::dispatch($currencyCode);
    }
}
