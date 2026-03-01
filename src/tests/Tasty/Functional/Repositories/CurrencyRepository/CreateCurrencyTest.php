<?php

declare(strict_types=1);

namespace Tests\Tasty\Functional\Repositories\CurrencyRepository;

use Exception;
use Generator;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Exceptions\CurrencyAlreadyExistsException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\CurrencyModel;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;

class CreateCurrencyTest extends CurrencyRepositoryTestCase
{
    public static function dataProvider(): Generator
    {
        foreach (CurrencyTypeEnum::cases() as $currencyType) {
            yield $currencyType->name => [
                'code' => fake()->unique()->currencyCode(),
                'type' => $currencyType,
            ];
        }
    }

    #[DataProvider('dataProvider')]
    public function testOk(string $code, CurrencyTypeEnum $type): void
    {
        $repository = resolve(CurrencyRepository::class);
        $repository->createCurrency(
            code: $code,
            type: $type,
        );

        $this->assertDatabaseCount($this->currenciesTable, 1);
        $this->assertDatabaseHas($this->currenciesTable, [
            'code' => $code,
            'type' => $type,
            'active' => true,
            'deleted_at' => null,
        ]);
    }

    public function testCurrencyAlreadyExistsException(): void
    {
        $code = fake()->unique()->currencyCode();
        CurrencyModel::factory()->create(['code' => $code]);

        $repository = resolve(CurrencyRepository::class);

        $this->expectException(CurrencyAlreadyExistsException::class);

        $repository->createCurrency(
            code: $code,
            type: fake()->randomElement(CurrencyTypeEnum::cases()),
        );
    }

    public function testRepositoryException(): void
    {
        DB::listen(fn () => throw new Exception());

        $repository = resolve(CurrencyRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->createCurrency(
            code: fake()->currencyCode(),
            type: fake()->randomElement(CurrencyTypeEnum::cases()),
        );
    }

    public function testModelSavingFailure(): void
    {
        CurrencyModel::saving(fn () => false);

        $repository = resolve(CurrencyRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->createCurrency(
            code: fake()->currencyCode(),
            type: fake()->randomElement(CurrencyTypeEnum::cases()),
        );
    }
}
