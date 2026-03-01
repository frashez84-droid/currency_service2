<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use RuntimeException;
use Tasty\Domains\Currencies\Entities\PairEntity;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\PairAlreadyExistsException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\PairModel;
use Throwable;

class PairRepository extends AbstractRepository
{
    /**
     * @return PairEntity[]
     * @throws RepositoryException
     */
    public function getPairs(bool $onlyActive = false): array
    {
        try {
            $pairModels = PairModel::query()
                ->when($onlyActive, fn ($query) => $query->onlyActive())
                ->get();
        } catch (Throwable $exception) {
            $this->logger->error('Failed to get pairs', [
                'exception' => $exception,
                'onlyActive' => $onlyActive,
            ]);
            throw new RepositoryException('Failed to get pairs', previous: $exception);
        }

        return $pairModels
            ->map(fn (PairModel $model) => $this->convertPairModelToEntity($model))
            ->all();
    }

    /**
     * @throws RepositoryException
     */
    public function getPair(string $currencyFromCode, string $currencyToCode, bool $withDeleted = false): ?PairEntity
    {
        try {
            $model = PairModel::query()
                ->where('currency_from_code', $currencyFromCode)
                ->where('currency_to_code', $currencyToCode)
                ->withTrashed($withDeleted)
                ->first();
        } catch (Throwable $exception) {
            $this->logger->error('Failed to get a pair', [
                'exception' => $exception,
                'currencyFromCode' => $currencyFromCode,
                'currencyToCode' => $currencyToCode,
                'withDeleted' => $withDeleted,
            ]);
            throw new RepositoryException('Failed to get a pair', previous: $exception);
        }

        if (! $model) {
            return null;
        }

        return $this->convertPairModelToEntity($model);
    }

    /**
     * @return PairEntity[]
     * @throws RepositoryException
     */
    public function getPairsByCurrency(string $currencyCode, bool $onlyActive = false, bool $withDeleted = false): array
    {
        try {
            $pairModels = PairModel::query()
                ->where(fn (Builder $query) => $query
                    ->where('currency_from_code', $currencyCode)
                    ->orWhere('currency_to_code', $currencyCode))
                ->when($onlyActive, fn ($query) => $query->onlyActive())
                ->withTrashed($withDeleted)
                ->get();
        } catch (Throwable $exception) {
            $this->logger->error('Failed to get pairs', [
                'exception' => $exception,
                'currencyCode' => $currencyCode,
                'onlyActive' => $onlyActive,
                'withDeleted' => $withDeleted,
            ]);
            throw new RepositoryException('Failed to get pairs', previous: $exception);
        }

        return $pairModels
            ->map(fn (PairModel $model) => $this->convertPairModelToEntity($model))
            ->all();
    }

    /**
     * @throws PairAlreadyExistsException
     * @throws CurrencyNotFoundException
     * @throws RepositoryException
     */
    public function createPair(string $currencyFromCode, string $currencyToCode): void
    {
        $model = new PairModel();

        $model->currency_from_code = $currencyFromCode;
        $model->currency_to_code = $currencyToCode;

        try {
            if ($model->save() === false) {
                throw new RuntimeException('Model saving failed');
            }
        } catch (UniqueConstraintViolationException $exception) {
            throw new PairAlreadyExistsException('Pair already exists', previous: $exception);
        } catch (QueryException $exception) {
            throw new CurrencyNotFoundException('Currency not found', previous: $exception);
        } catch (Throwable $exception) {
            $this->logger->error('Failed to create a pair', [
                'exception' => $exception,
                'currencyFromCode' => $currencyFromCode,
                'currencyToCode' => $currencyToCode,
            ]);
            throw new RepositoryException('Failed to create a pair', previous: $exception);
        }
    }

    /**
     * @throws RepositoryException
     */
    public function deletePair(string $currencyFromCode, string $currencyToCode): void
    {
        try {
            PairModel::query()
                ->where('currency_from_code', $currencyFromCode)
                ->where('currency_to_code', $currencyToCode)
                ->delete();
        } catch (Throwable $exception) {
            $this->logger->error('Failed to delete a pair', [
                'exception' => $exception,
                'currencyFromCode' => $currencyFromCode,
                'currencyToCode' => $currencyToCode,
            ]);
            throw new RepositoryException('Failed to delete a pair', previous: $exception);
        }
    }

    /**
     * @throws RepositoryException
     */
    public function restorePair(string $currencyFromCode, string $currencyToCode): void
    {
        try {
            PairModel::query()
                ->where('currency_from_code', $currencyFromCode)
                ->where('currency_to_code', $currencyToCode)
                ->restore();
        } catch (Throwable $exception) {
            $this->logger->error('Failed to restore a pair', [
                'exception' => $exception,
                'currencyFromCode' => $currencyFromCode,
                'currencyToCode' => $currencyToCode,
            ]);
            throw new RepositoryException('Failed to restore a pair', previous: $exception);
        }
    }

    /**
     * @throws RepositoryException
     */
    public function updatePairRate(
        string $currencyFromCode,
        string $currencyToCode,
        ?string $rate,
        bool $withDeleted = false,
    ): void {
        try {
            PairModel::query()
                ->where('currency_from_code', $currencyFromCode)
                ->where('currency_to_code', $currencyToCode)
                ->withTrashed($withDeleted)
                ->update(['rate' => $this->getRoundRate($rate, $currencyToCode)]);
        } catch (Throwable $exception) {
            $this->logger->error('Failed to update pair rate', [
                'exception' => $exception,
                'currencyFromCode' => $currencyFromCode,
                'currencyToCode' => $currencyToCode,
                'rate' => $rate,
            ]);
            throw new RepositoryException('Failed to update pair rate', previous: $exception);
        }
    }

    protected function convertPairModelToEntity(PairModel $model): PairEntity
    {
        return new PairEntity(
            currencyFromCode: $model->currency_from_code,
            currencyToCode: $model->currency_to_code,
            rate: $model->rate,
            updatedAt: $model->updated_at,
            deletedAt: $model->deleted_at,
        );
    }
}
