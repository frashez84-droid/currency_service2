<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Repositories;

use Illuminate\Database\UniqueConstraintViolationException;
use RuntimeException;
use Tasty\Domains\Currencies\Entities\CurrencyEntity;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Exceptions\CurrencyAlreadyExistsException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\CurrencyModel;
use Throwable;

class CurrencyRepository extends AbstractRepository
{
    /**
     * @return CurrencyEntity[]
     * @throws RepositoryException
     */
    public function getCurrencies(): array
    {
        try {
            $currencyModels = CurrencyModel::query()
                ->orderBy('code')
                ->get();
        } catch (Throwable $exception) {
            $this->logger->error('Failed to get currencies', [
                'exception' => $exception,
            ]);
            throw new RepositoryException('Failed to get currencies', previous: $exception);
        }

        return $currencyModels
            ->map(fn (CurrencyModel $currencyModel) => $this->convertCurrencyModelToEntity($currencyModel))
            ->all();
    }

    /**
     * @throws RepositoryException
     */
    public function getCurrency(string $code, bool $withDeleted = false): ?CurrencyEntity
    {
        try {
            $currencyModel = CurrencyModel::query()
                ->withTrashed($withDeleted)
                ->find($code);
        } catch (Throwable $exception) {
            $this->logger->error('Failed to get a currency', [
                'exception' => $exception,
                'code' => $code,
                'withDeleted' => $withDeleted,
            ]);
            throw new RepositoryException('Failed to get a currency', previous: $exception);
        }

        if (! $currencyModel) {
            return null;
        }

        return $this->convertCurrencyModelToEntity($currencyModel);
    }

    /**
     * @throws CurrencyAlreadyExistsException
     * @throws RepositoryException
     */
    public function createCurrency(string $code, CurrencyTypeEnum $type): void
    {
        $model = new CurrencyModel();

        $model->code = $code;
        $model->type = $type;

        try {
            if ($model->save() === false) {
                throw new RuntimeException('Model saving failed');
            }
        } catch (UniqueConstraintViolationException $exception) {
            throw new CurrencyAlreadyExistsException('Currency already exists', previous: $exception);
        } catch (Throwable $exception) {
            $this->logger->error('Failed to create a currency', [
                'exception' => $exception,
                'code' => $code,
                'type' => $type,
            ]);
            throw new RepositoryException('Failed to create a currency', previous: $exception);
        }
    }

    /**
     * @throws RepositoryException
     */
    public function deleteCurrency(string $code): void
    {
        try {
            CurrencyModel::query()
                ->whereKey($code)
                ->delete();
        } catch (Throwable $exception) {
            $this->logger->error('Failed to delete a currency', [
                'exception' => $exception,
                'code' => $code,
            ]);
            throw new RepositoryException('Failed to delete a currency', previous: $exception);
        }
    }

    /**
     * @throws RepositoryException
     */
    public function restoreCurrency(string $code): void
    {
        try {
            CurrencyModel::query()
                ->whereKey($code)
                ->restore();
        } catch (Throwable $exception) {
            $this->logger->error('Failed to restore a currency', [
                'exception' => $exception,
                'code' => $code,
            ]);
            throw new RepositoryException('Failed to restore a currency', previous: $exception);
        }
    }

    /**
     * @throws RepositoryException
     */
    public function updateCurrencyActivity(string $code, bool $active): void
    {
        try {
            CurrencyModel::query()
                ->whereKey($code)
                ->update(['active' => $active]);
        } catch (Throwable $exception) {
            $this->logger->error('Failed to update currency activity', [
                'exception' => $exception,
                'code' => $code,
                'active' => $active,
            ]);
            throw new RepositoryException('Failed to update currency activity', previous: $exception);
        }
    }

    protected function convertCurrencyModelToEntity(CurrencyModel $model): CurrencyEntity
    {
        return new CurrencyEntity(
            code: $model->code,
            type: $model->type,
            active: $model->active,
            deletedAt: $model->deleted_at,
        );
    }
}
