<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Repositories;

use Illuminate\Support\Facades\DB;
use Tasty\Domains\Currencies\Entities\PairEntity;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\StaticPairModel;
use Throwable;

class StaticPairRepository extends AbstractRepository
{
    /**
     * @throws RepositoryException
     */
    public function setPairRate(string $currencyFromCode, string $currencyToCode, ?string $rate): void
    {
        try {
            DB::table(StaticPairModel::$tableName)
                ->updateOrInsert(
                    ['currency_from_code' => $currencyFromCode, 'currency_to_code' => $currencyToCode],
                    ['rate' => $rate]
                );
        } catch (Throwable $exception) {
            $this->logger->error('Failed to set pair rate', [
                'exception' => $exception,
                'currencyFromCode' => $currencyFromCode,
                'currencyToCode' => $currencyToCode,
                'rate' => $rate,
            ]);
            throw new RepositoryException('Failed to set pair rate', previous: $exception);
        }
    }

    /**
     * @throws RepositoryException
     */
    public function getPair(string $currencyFromCode, string $currencyToCode, bool $withDeleted = false): ?PairEntity
    {
        try {
            $model = StaticPairModel::query()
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

    protected function convertPairModelToEntity(StaticPairModel $model): PairEntity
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
