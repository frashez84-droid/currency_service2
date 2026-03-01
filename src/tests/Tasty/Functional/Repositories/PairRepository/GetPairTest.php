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

class GetPairTest extends PairRepositoryTestCase
{
    public static function dataProvider(): array
    {
        return [
            'Simple' => [
                'withDeleted' => false,
                'expectFound' => true,
                'factories' => fn (string $fromCode, string $toCode) => [
                    PairModel::factory()
                        ->for(CurrencyModel::factory()->state(['code' => $fromCode]), 'currencyFrom')
                        ->for(CurrencyModel::factory()->state(['code' => $toCode]), 'currencyTo')
                        ->create(),
                    PairModel::factory(4),
                ],
            ],
            'Not found' => [
                'withDeleted' => false,
                'expectFound' => false,
                'factories' => function (string $fromCode, string $toCode) {
                    $fromCurrency = CurrencyModel::factory()->state(['code' => $fromCode])->create();
                    $toCurrency = CurrencyModel::factory()->state(['code' => $toCode])->create();

                    return [
                        PairModel::factory()
                            ->for($toCurrency, 'currencyFrom')
                            ->for($fromCurrency, 'currencyTo')
                            ->create(),
                        PairModel::factory(2)
                            ->for($fromCurrency, 'currencyFrom')
                            ->create(),
                        PairModel::factory(2)
                            ->for($toCurrency, 'currencyFrom')
                            ->create(),
                        PairModel::factory(2)
                            ->for($toCurrency, 'currencyTo')
                            ->create(),
                        PairModel::factory(2)
                            ->for($fromCurrency, 'currencyTo')
                            ->create(),
                        PairModel::factory(2)->create(),
                    ];
                },
            ],
            'Empty' => [
                'withDeleted' => false,
                'expectFound' => false,
                'factories' => fn (string $fromCode, string $toCode) => null,
            ],
            'Deleted' => [
                'withDeleted' => true,
                'expectFound' => true,
                'factories' => fn (string $fromCode, string $toCode) => PairModel::factory()
                    ->for(CurrencyModel::factory()->state(['code' => $fromCode]), 'currencyFrom')
                    ->for(CurrencyModel::factory()->state(['code' => $toCode]), 'currencyTo')
                    ->trashed()
                    ->create(),
            ],
        ];
    }

    #[DataProvider('dataProvider')]
    public function test(
        bool $withDeleted,
        bool $expectFound,
        callable $factories,
    ): void {
        $fromCode = fake()->unique()->currencyCode();
        $toCode = fake()->unique()->currencyCode();
        $factories($fromCode, $toCode);

        $repository = resolve(PairRepository::class);
        $result = $repository->getPair(
            currencyFromCode: $fromCode,
            currencyToCode: $toCode,
            withDeleted: $withDeleted,
        );

        if (! $expectFound) {
            $this->assertNull($result);
        } else {
            $this->assertInstanceOf(PairEntity::class, $result);
            $this->assertEquals($fromCode, $result->currencyFromCode);
            $this->assertEquals($toCode, $result->currencyToCode);

            if (! $withDeleted) {
                $this->assertNotSoftDeleted($this->pairsTable, [
                    'currency_from_code' => $fromCode,
                    'currency_to_code' => $toCode,
                ]);
            }
        }
    }

    public function testRepositoryException(): void
    {
        DB::listen(fn () => throw new Exception());

        $repository = resolve(PairRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->getPair(
            currencyFromCode: fake()->currencyCode(),
            currencyToCode: fake()->currencyCode(),
        );
    }
}
