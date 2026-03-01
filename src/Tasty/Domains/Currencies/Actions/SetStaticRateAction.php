<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Actions;

use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Repositories\StaticPairRepository;

class SetStaticRateAction extends AbstractAction
{
    public function __construct(
        protected StaticPairRepository $staticPairRepository,
    ) {
        parent::__construct();
    }

    /**
     * @throws RepositoryException
     */
    public function execute(string $currencyFromCode, string $currencyToCode, ?string $rate): void
    {
        $this->staticPairRepository->setPairRate($currencyFromCode, $currencyToCode, $rate);
    }
}
