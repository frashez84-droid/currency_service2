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

class RestorePairTest extends PairRepositoryTestCase
{
    public static function dataProvider(): array
    {
        return [
            'Deleted' => [
                'factory' => fn (string $fromCode, string $toCode) => PairModel::factory()
                    ->trashed()
                    ->for(CurrencyModel::factory()->state(['code' => $fromCode]), 'currencyFrom')
                    ->for(CurrencyModel::factory()->state(['code' => $toCode]), 'currencyTo')
                    ->create(),
            ],
            'Not deleted' => [
                'factory' => fn (string $fromCode, string $toCode) => PairModel::factory()
                    ->for(CurrencyModel::factory()->state(['code' => $fromCode]), 'currencyFrom')
                    ->for(CurrencyModel::factory()->state(['code' => $toCode]), 'currencyTo')
                    ->create(),
            ],
        ];
    }

    #[DataProvider('dataProvider')]
    public function test(callable $factories): void
    {
        $fromCode = fake()->unique()->currencyCode();
        $toCode = fake()->unique()->currencyCode();
        $factories($fromCode, $toCode);

        $repository = resolve(PairRepository::class);
        $repository->restorePair(
            currencyFromCode: $fromCode,
            currencyToCode: $toCode,
        );

        $this->assertNotSoftDeleted($this->pairsTable, [
            'currency_from_code' => $fromCode,
            'currency_to_code' => $toCode,
        ]);
    }

    public function testRepositoryException(): void
    {
        DB::listen(fn () => throw new Exception());

        $repository = resolve(PairRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->restorePair(
            currencyFromCode: fake()->currencyCode(),
            currencyToCode: fake()->currencyCode(),
        );
    }
}
