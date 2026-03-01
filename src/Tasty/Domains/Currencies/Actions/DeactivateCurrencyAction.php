<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Actions;

use Tasty\Domains\Currencies\Events\CurrencyDeactivatedEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;

class DeactivateCurrencyAction extends AbstractAction
{
    public function __construct(
        protected CurrencyRepository $currencyRepository,
    ) {
        parent::__construct();
    }

    /**
     * @throws CurrencyNotFoundException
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

        if (! $currencyEntity->active) {
            $this->logger->debug("Currency $currencyCode is already inactive");

            return;
        }

        $this->currencyRepository->updateCurrencyActivity(
            code: $currencyCode,
            active: false,
        );

        CurrencyDeactivatedEvent::dispatch($currencyCode);
    }
}
