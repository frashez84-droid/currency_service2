<?php

declare(strict_types=1);

namespace Tests\Tasty\Functional\Repositories\CurrencyRepository;

use Exception;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\CurrencyModel;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;

class RestoreCurrencyTest extends CurrencyRepositoryTestCase
{
    public static function dataProvider(): array
    {
        return [
            'Deleted' => [
                'factory' => fn (string $code) => CurrencyModel::factory()
                    ->trashed()
                    ->create(['code' => $code]),
            ],
            'Not deleted' => [
                'factory' => fn (string $code) => CurrencyModel::factory()
                    ->create(['code' => $code]),
            ],
        ];
    }

    #[DataProvider('dataProvider')]
    public function test(callable $factories): void
    {
        $code = fake()->unique()->currencyCode();
        $factories($code);

        $repository = resolve(CurrencyRepository::class);
        $repository->restoreCurrency($code);

        $this->assertNotSoftDeleted($this->currenciesTable, [
            'code' => $code,
        ]);
    }

    public function testRepositoryException(): void
    {
        DB::listen(fn () => throw new Exception());

        $repository = resolve(CurrencyRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->restoreCurrency(fake()->currencyCode());
    }
}
