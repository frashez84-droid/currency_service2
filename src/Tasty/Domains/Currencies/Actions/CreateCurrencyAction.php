<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Actions;

use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Events\CurrencyCreatedEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyAlreadyExistsException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;

class CreateCurrencyAction extends AbstractAction
{
    public function __construct(
        protected CurrencyRepository $currencyRepository,
    ) {
        parent::__construct();
    }

    /**
     * @throws CurrencyAlreadyExistsException
     * @throws RepositoryException
     */
    public function execute(string $currencyCode, CurrencyTypeEnum $currencyType): void
    {
        $this->currencyRepository->createCurrency(
            code: $currencyCode,
            type: $currencyType,
        );

        CurrencyCreatedEvent::dispatch($currencyCode);
    }
}
