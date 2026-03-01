<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Actions;

use Tasty\Core\Entities\CurrencyEntity;
use Tasty\Core\Exceptions\EntityValidationException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;

class GetCurrenciesAction extends AbstractAction
{
    public function __construct(
        protected CurrencyRepository $currencyRepository,
    ) {
        parent::__construct();
    }

    /**
     * @throws RepositoryException
     * @throws EntityValidationException
     */
    public function execute(): array
    {
        $currencyEntities = $this->currencyRepository->getCurrencies();

        $currencyDataArray = [];

        foreach ($currencyEntities as $currencyEntity) {
            $currencyData = new CurrencyEntity(
                code: $currencyEntity->code,
                type: $currencyEntity->type->value,
                active: $currencyEntity->active,
            );

            $currencyDataArray[] = $currencyData;
        }

        return $currencyDataArray;
    }
}
