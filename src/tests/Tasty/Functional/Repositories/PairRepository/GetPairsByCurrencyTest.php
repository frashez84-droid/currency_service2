<?php

declare(strict_types=1);

namespace Tests\Tasty\Functional\Repositories\PairRepository;

use Exception;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Domains\Currencies\Entities\PairEntity;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\CurrencyModel;
use Tasty\Domains\Currencies\Models\PairModel;
use Tasty\Domains\Currencies\Repositories\PairRepository;

class GetPairsByCurrencyTest extends PairRepositoryTestCase
{
    public static function dataProvider(): array
    {
        return [
            'Simple' => self::dataProviderSimple(),
            'Not found' => self::dataProviderNotFound(),
            'Find only active' => self::dataProviderFindOnlyActive(),
            'Active not found' => self::dataProviderActiveNotFound(),
            'With deleted' => self::dataProviderWithDeleted(),
            'Without deleted' => self::dataProviderWithoutDeleted(),
        ];
    }

    #[DataProvider('dataProvider')]
    public function test(
        int $expectedCount,
        bool $onlyActive,
        bool $withDeleted,
        callable $factories,
    ): void {
        $currencyCode = fake()->unique()->currencyCode();
        $factories($currencyCode);

        $repository = resolve(PairRepository::class);
        $result = $repository->getPairsByCurrency(
            currencyCode: $currencyCode,
            onlyActive: $onlyActive,
            withDeleted: $withDeleted,
        );

        $this->assertIsArray($result);
        $this->assertCount($expectedCount, $result);
        $this->assertContainsOnlyInstancesOf(PairEntity::class, $result);

        foreach ($result as $pair) {
            $this->assertPairEntityRelatedToCurrencyCode($pair, $currencyCode);

            if ($onlyActive) {
                $this->assertPairEntityActive($pair);
            }

            if (! $withDeleted) {
                $this->assertNull($pair->deletedAt);
            }
        }
    }

    public function testRepositoryException(): void
    {
        DB::listen(fn () => throw new Exception());

        $repository = resolve(PairRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->getPairsByCurrency(
            currencyCode: fake()->currencyCode(),
        );
    }

    protected static function dataProviderNotFound(): array
    {
        return [
            'expectedCount' => 0,
            'onlyActive' => false,
            'withDeleted' => false,
            'factories' => fn (string $currencyCode) => PairModel::factory(2),
        ];
    }

    protected static function dataProviderFindOnlyActive(): array
    {
        return [
            'expectedCount' => 2,
            'onlyActive' => true,
            'withDeleted' => false,
            'factories' => function (string $currencyCode) {
                $currencyModel = CurrencyModel::factory()->active()->state(['code' => $currencyCode])->create();

                return [
                    PairModel::factory()
                        ->for($currencyModel, 'currencyFrom')
                        ->for(CurrencyModel::factory()->active(), 'currencyTo')
                        ->create(),
                    PairModel::factory()
                        ->for($currencyModel, 'currencyFrom')
                        ->for(CurrencyModel::factory()->inactive(), 'currencyTo')
                        ->create(),
                    PairModel::factory()
                        ->for(CurrencyModel::factory()->active(), 'currencyFrom')
                        ->for($currencyModel, 'currencyTo')
                        ->create(),
                    PairModel::factory()
                        ->for(CurrencyModel::factory()->inactive(), 'currencyFrom')
                        ->for($currencyModel, 'currencyTo')
                        ->create(),
                    PairModel::factory(4),
                ];
            },
        ];
    }

    protected static function dataProviderActiveNotFound(): array
    {
        return [
            'expectedCount' => 0,
            'onlyActive' => true,
            'withDeleted' => false,
            'factories' => function (string $currencyCode) {
                $currencyModel = CurrencyModel::factory()->inactive()->state(['code' => $currencyCode])->create();

                return [
                    PairModel::factory()
                        ->for($currencyModel, 'currencyFrom')
                        ->for(CurrencyModel::factory()->active(), 'currencyTo')
                        ->create(),
                    PairModel::factory()
                        ->for($currencyModel, 'currencyFrom')
                        ->for(CurrencyModel::factory()->inactive(), 'currencyTo')
                        ->create(),
                    PairModel::factory()
                        ->for(CurrencyModel::factory()->active(), 'currencyFrom')
                        ->for($currencyModel, 'currencyTo')
                        ->create(),
                    PairModel::factory()
                        ->for(CurrencyModel::factory()->inactive(), 'currencyFrom')
                        ->for($currencyModel, 'currencyTo')
                        ->create(),
                    PairModel::factory(4),
                ];
            },
        ];
    }

    protected static function dataProviderWithDeleted(): array
    {
        return [
            'expectedCount' => 4,
            'onlyActive' => false,
            'withDeleted' => true,
            'factories' => function (string $currencyCode) {
                $currencyModel = CurrencyModel::factory()->state(['code' => $currencyCode])->create();

                return [
                    PairModel::factory()
                        ->for($currencyModel, 'currencyFrom')
                        ->create(),
                    PairModel::factory()
                        ->for($currencyModel, 'currencyTo')
                        ->create(),
                    PairModel::factory()
                        ->trashed()
                        ->for($currencyModel, 'currencyFrom')
                        ->create(),
                    PairModel::factory()
                        ->trashed()
                        ->for($currencyModel, 'currencyTo')
                        ->create(),
                    PairModel::factory(4),
                ];
            },
        ];
    }

    protected static function dataProviderWithoutDeleted(): array
    {
        return [
            'expectedCount' => 2,
            'onlyActive' => false,
            'withDeleted' => false,
            'factories' => function (string $currencyCode) {
                $currencyModel = CurrencyModel::factory()->state(['code' => $currencyCode])->create();

                return [
                    PairModel::factory()
                        ->for($currencyModel, 'currencyFrom')
                        ->create(),
                    PairModel::factory()
                        ->for($currencyModel, 'currencyTo')
                        ->create(),
                    PairModel::factory()
                        ->trashed()
                        ->for($currencyModel, 'currencyFrom')
                        ->create(),
                    PairModel::factory()
                        ->trashed()
                        ->for($currencyModel, 'currencyTo')
                        ->create(),
                    PairModel::factory(4),
                ];
            },
        ];
    }

    protected static function dataProviderSimple(): array
    {
        return [
            'expectedCount' => 2,
            'onlyActive' => false,
            'withDeleted' => false,
            'factories' => function (string $currencyCode) {
                $currencyModel = CurrencyModel::factory()->state(['code' => $currencyCode])->create();

                return [
                    PairModel::factory()
                        ->for($currencyModel, 'currencyFrom')
                        ->create(),
                    PairModel::factory()
                        ->for($currencyModel, 'currencyTo')
                        ->create(),
                    PairModel::factory(2),
                ];
            },
        ];
    }
}
