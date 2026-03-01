<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Actions;

use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Jobs\UpdatePairRateJob;
use Tasty\Domains\Currencies\Repositories\PairRepository;

class UpdateActivePairsRateAction extends AbstractAction
{
    public function __construct(
        protected PairRepository $pairRepository,
    ) {
        parent::__construct();
    }

    /**
     * @throws RepositoryException
     */
    public function execute(): void
    {
        $pairs = $this->pairRepository->getPairs(onlyActive: true);

        foreach ($pairs as $pair) {
            UpdatePairRateJob::dispatch($pair->currencyFromCode, $pair->currencyToCode);
        }
    }
}
