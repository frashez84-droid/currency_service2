<?php

declare(strict_types=1);

namespace Tests\Tasty\Functional\Repositories\PairRepository;

use Exception;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\CurrencyModel;
use Tasty\Domains\Currencies\Models\PairModel;
use Tasty\Domains\Currencies\Repositories\PairRepository;

class UpdatePairRateTest extends PairRepositoryTestCase
{
    public static function dataProvider(): array
    {
        return [
            'Simple' => [
                'rate' => (string) fake()->randomFloat(),
                'factories' => fn (string $codeFrom, string $codeTo) => [
                    PairModel::factory()
                        ->for(CurrencyModel::factory()->create(['code' => $codeFrom]), 'currencyFrom')
                        ->for(CurrencyModel::factory()->create(['code' => $codeTo]), 'currencyTo')
                        ->create(),
                    ...PairModel::factory(4)
                        ->create(),
                ],
            ],
            'With similar pairs' => [
                'rate' => (string) fake()->randomFloat(),
                'factories' => function (string $codeFrom, string $codeTo) {
                    $currencyFrom = CurrencyModel::factory()->create(['code' => $codeFrom]);
                    $currencyTo = CurrencyModel::factory()->create(['code' => $codeTo]);

                    return [
                        PairModel::factory()
                            ->for($currencyFrom, 'currencyFrom')
                            ->for($currencyTo, 'currencyTo')
                            ->create(),
                        PairModel::factory()
                            ->for($currencyTo, 'currencyFrom')
                            ->for($currencyFrom, 'currencyTo')
                            ->create(),
                        PairModel::factory()
                            ->for($currencyFrom, 'currencyFrom')
                            ->create(),
                        PairModel::factory()
                            ->for($currencyTo, 'currencyTo')
                            ->create(),
                    ];
                },
            ],
            'Empty' => [
                'rate' => (string) fake()->randomFloat(),
                'factories' => function (string $codeFrom, string $codeTo) {
                    CurrencyModel::factory()->create(['code' => $codeFrom]);
                    CurrencyModel::factory()->create(['code' => $codeTo]);

                    return [];
                },
            ],
            'Rate null' => [
                'rate' => null,
                'factories' => fn (string $codeFrom, string $codeTo) => [
                    PairModel::factory()
                        ->for(CurrencyModel::factory()->create(['code' => $codeFrom]), 'currencyFrom')
                        ->for(CurrencyModel::factory()->create(['code' => $codeTo]), 'currencyTo')
                        ->create(),
                    ...PairModel::factory(4)
                        ->create(),
                ],
            ],
        ];
    }

    #[DataProvider('dataProvider')]
    public function testUpdatePairRate(?string $rate, callable $factories): void
    {
        $codeFrom = fake()->unique()->currencyCode();
        $codeTo = fake()->unique()->currencyCode();
        /** @var PairModel[] $pairs */
        $pairs = $factories($codeFrom, $codeTo);

        $repository = resolve(PairRepository::class);
        $repository->updatePairRate(
            currencyFromCode: $codeFrom,
            currencyToCode: $codeTo,
            rate: $rate,
        );
        $roundRate = $repository->getRoundRate($rate, $codeTo);

        foreach ($pairs as $pair) {
            $this->assertDatabaseHas($this->pairsTable, [
                'currency_from_code' => $pair->currency_from_code,
                'currency_to_code' => $pair->currency_to_code,
                'rate' => $pair->currency_from_code === $codeFrom
                && $pair->currency_to_code === $codeTo
                    ? $roundRate
                    : $pair->rate,
            ]);
        }
    }

    public function testRepositoryException(): void
    {
        DB::listen(fn () => throw new Exception());

        $repository = resolve(PairRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->updatePairRate(
            currencyFromCode: fake()->currencyCode(),
            currencyToCode: fake()->currencyCode(),
            rate: fake()->boolean() ? (string) fake()->randomFloat() : null,
        );
    }
}
