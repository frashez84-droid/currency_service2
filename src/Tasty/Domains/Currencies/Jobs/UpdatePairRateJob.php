<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Jobs;

use Illuminate\Contracts\Queue\ShouldBeUnique;
use Tasty\Domains\Currencies\Entities\CurrencyEntity;
use Tasty\Domains\Currencies\Events\PairUpdatedEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotActiveException;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\PairNotFoundException;
use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Tasty\Domains\Currencies\Repositories\PairRepository;
use Tasty\Domains\Currencies\Services\ActualRateService;

/**
 * @method static void dispatch(string $currencyFromCode, string $currencyToCode)
 */
class UpdatePairRateJob extends AbstractJob implements ShouldBeUnique
{
    /**
     * The number of seconds after which the job's unique lock will be released.
     */
    public int $uniqueFor = 3600;

    public function __construct(
        public string $currencyFromCode,
        public string $currencyToCode,
    ) {
    }

    /**
     * Get the unique ID for the job.
     */
    public function uniqueId(): string
    {
        return $this->currencyFromCode . ':' . $this->currencyToCode;
    }

    /**
     * @throws PairNotFoundException
     * @throws CurrencyNotFoundException
     * @throws CurrencyNotActiveException
     * @throws RepositoryException
     * @throws RateUnavailableException
     */
    public function handle(
        PairRepository $pairRepository,
        CurrencyRepository $currencyRepository,
        ActualRateService $actualRateService,
    ): void {
        $this->checkPair($pairRepository, $this->currencyFromCode, $this->currencyToCode);

        $currencyEntities = $this->getCurrencyEntities(
            $currencyRepository,
            [$this->currencyFromCode, $this->currencyToCode],
        );

        $actualRateData = $actualRateService->getActualRate(
            currencyFrom: $currencyEntities[$this->currencyFromCode],
            currencyTo: $currencyEntities[$this->currencyToCode],
        );

        $pairRepository->updatePairRate(
            currencyFromCode: $this->currencyFromCode,
            currencyToCode: $this->currencyToCode,
            rate: $actualRateData->rate,
        );

        PairUpdatedEvent::dispatch($this->currencyFromCode, $this->currencyToCode);
    }

    /**
     * @throws PairNotFoundException
     * @throws RepositoryException
     */
    protected function checkPair(PairRepository $pairRepository, string $currencyFromCode, string $currencyToCode): void
    {
        $pair = $pairRepository->getPair($currencyFromCode, $currencyToCode);

        if (! $pair) {
            throw new PairNotFoundException("Pair $currencyFromCode/$currencyToCode not found");
        }
    }

    /**
     * @param string[] $currencyCodes
     * @return array<string, CurrencyEntity>
     *
     * @throws CurrencyNotFoundException
     * @throws CurrencyNotActiveException
     */
    protected function getCurrencyEntities(CurrencyRepository $currencyRepository, array $currencyCodes): array
    {
        $currencyEntities = [];

        foreach ($currencyCodes as $currencyCode) {
            $currencyEntity = $currencyRepository->getCurrency($currencyCode);

            if (! $currencyEntity) {
                throw new CurrencyNotFoundException("Currency $currencyCode not found");
            }

            if (! $currencyEntity->active) {
                throw new CurrencyNotActiveException("Currency $currencyCode is not active");
            }

            $currencyEntities[$currencyCode] = $currencyEntity;
        }

        return $currencyEntities;
    }
}
