<?php

declare(strict_types=1);

namespace Tests\Tasty\Functional\Repositories\PairRepository;

use Exception;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\PairAlreadyExistsException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\CurrencyModel;
use Tasty\Domains\Currencies\Models\PairModel;
use Tasty\Domains\Currencies\Repositories\PairRepository;

class CreatePairTest extends PairRepositoryTestCase
{
    public static function dataProviderForCreatePairForNonexistentCurrency(): array
    {
        return [
            'Both currencies not exist' => [
                'factories' => fn (string $fromCode, string $toCode) => null,
            ],
            'Currency from not exist' => [
                'factories' => fn (string $fromCode, string $toCode) => CurrencyModel::factory()
                    ->create(['code' => $toCode]),
            ],
            'Currency to not exist' => [
                'factories' => fn (string $fromCode, string $toCode) => CurrencyModel::factory()
                    ->create(['code' => $fromCode]),
            ],
        ];
    }

    public static function dataProviderForAlreadyExistError(): array
    {
        return [
            'Existent' => [
                'factory' => fn () => PairModel::factory()->create(),
            ],
            'Soft deleted' => [
                'factory' => fn () => PairModel::factory()->trashed()->create(),
            ],
        ];
    }

    public function testOk(): void
    {
        $currencyFrom = CurrencyModel::factory()->create();
        $currencyTo = CurrencyModel::factory()->create();

        $repository = resolve(PairRepository::class);
        $repository->createPair(
            currencyFromCode: $currencyFrom->code,
            currencyToCode: $currencyTo->code,
        );

        $this->assertDatabaseHas($this->pairsTable, [
            'currency_from_code' => $currencyFrom->code,
            'currency_to_code' => $currencyTo->code,
            'deleted_at' => null,
        ]);
    }

    #[DataProvider('dataProviderForAlreadyExistError')]
    public function testPairAlreadyExistsException(callable $factory): void
    {
        $pairModel = $factory();

        $repository = resolve(PairRepository::class);

        $this->expectException(PairAlreadyExistsException::class);

        $repository->createPair(
            currencyFromCode: $pairModel->currency_from_code,
            currencyToCode: $pairModel->currency_to_code,
        );
    }

    #[DataProvider('dataProviderForCreatePairForNonexistentCurrency')]
    public function testCurrencyNotFoundException(callable $factories): void
    {
        $fromCode = fake()->unique()->currencyCode();
        $toCode = fake()->unique()->currencyCode();
        $factories($fromCode, $toCode);

        $repository = resolve(PairRepository::class);

        $this->expectException(CurrencyNotFoundException::class);

        $repository->createPair(
            currencyFromCode: $fromCode,
            currencyToCode: $toCode,
        );
    }

    public function testRepositoryException(): void
    {
        $pairModel = PairModel::factory()->make();

        DB::listen(fn () => throw new Exception());

        $repository = resolve(PairRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->createPair(
            currencyFromCode: $pairModel->currency_from_code,
            currencyToCode: $pairModel->currency_to_code,
        );
    }

    public function testModelSavingFailure(): void
    {
        $pairModel = PairModel::factory()->make();

        PairModel::saving(fn () => false);

        $repository = resolve(PairRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->createPair(
            currencyFromCode: $pairModel->currency_from_code,
            currencyToCode: $pairModel->currency_to_code,
        );
    }
}
