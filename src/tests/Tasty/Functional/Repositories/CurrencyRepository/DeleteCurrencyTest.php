<?php

declare(strict_types=1);

namespace Tests\Tasty\Functional\Repositories\CurrencyRepository;

use Exception;
use Illuminate\Support\Facades\DB;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\CurrencyModel;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;

class DeleteCurrencyTest extends CurrencyRepositoryTestCase
{
    public function testOk(): void
    {
        $currency = CurrencyModel::factory()->create();

        $repository = resolve(CurrencyRepository::class);
        $repository->deleteCurrency($currency->code);

        $this->assertSoftDeleted($currency);
    }

    public function testNonexistent(): void
    {
        $code = fake()->unique()->currencyCode();

        $repository = resolve(CurrencyRepository::class);
        $repository->deleteCurrency($code);

        $this->assertDatabaseMissing($this->currenciesTable, [
            'code' => $code,
        ]);
    }

    public function testRepositoryException(): void
    {
        DB::listen(fn () => throw new Exception());

        $repository = resolve(CurrencyRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->deleteCurrency(fake()->currencyCode());
    }
}
