<?php

declare(strict_types=1);

namespace Tests\Tasty\Functional\Repositories\CurrencyRepository;

use Exception;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\CurrencyModel;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;

class UpdateCurrencyActivityTest extends CurrencyRepositoryTestCase
{
    use WithFaker;

    public static function dataProvider(): array
    {
        return [
            'Activate inactive' => [
                'activityValues' => [true],
                'currencyFactory' => fn () => CurrencyModel::factory()->inactive()->create(),
                'otherCurrenciesFactory' => fn () => CurrencyModel::factory(4)->create(),
            ],
            'Deactivate active' => [
                'activityValues' => [false],
                'currencyFactory' => fn () => CurrencyModel::factory()->active()->create(),
                'otherCurrenciesFactory' => fn () => CurrencyModel::factory(4)->create(),
            ],
            'Activate active' => [
                'activityValues' => [true],
                'currencyFactory' => fn () => CurrencyModel::factory()->active()->create(),
                'otherCurrenciesFactory' => fn () => CurrencyModel::factory(4)->create(),
            ],
            'Deactivate inactive' => [
                'activityValues' => [false],
                'currencyFactory' => fn () => CurrencyModel::factory()->inactive()->create(),
                'otherCurrenciesFactory' => fn () => CurrencyModel::factory(4)->create(),
            ],
            'Activate and deactivate' => [
                'activityValues' => [true, false],
                'currencyFactory' => fn () => CurrencyModel::factory()->inactive()->create(),
                'otherCurrenciesFactory' => fn () => CurrencyModel::factory(4)->create(),
            ],
            'Deactivate and activate' => [
                'activityValues' => [false, true],
                'currencyFactory' => fn () => CurrencyModel::factory()->active()->create(),
                'otherCurrenciesFactory' => fn () => CurrencyModel::factory(4)->create(),
            ],
        ];
    }

    #[DataProvider('dataProvider')]
    public function test(array $activityValues, callable $currencyFactory, callable $otherCurrenciesFactory): void
    {
        /** @var CurrencyModel $currencyModel */
        $currencyModel = $currencyFactory();

        /** @var CurrencyModel[] $otherCurrencyModels */
        $otherCurrencyModels = $otherCurrenciesFactory();

        $repository = resolve(CurrencyRepository::class);

        foreach ($activityValues as $activity) {
            $repository->updateCurrencyActivity($currencyModel->code, active: $activity);

            $this->assertDatabaseHas($this->currenciesTable, [
                'code' => $currencyModel->code,
                'active' => $activity,
            ]);

            foreach ($otherCurrencyModels as $otherCurrencyModel) {
                $this->assertDatabaseHas($this->currenciesTable, [
                    'code' => $otherCurrencyModel->code,
                    'active' => $otherCurrencyModel->active,
                ]);
            }
        }
    }

    public function testRepositoryException(): void
    {
        DB::listen(fn () => throw new Exception());

        $repository = resolve(CurrencyRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->updateCurrencyActivity(
            code: fake()->currencyCode(),
            active: fake()->boolean(),
        );
    }
}
