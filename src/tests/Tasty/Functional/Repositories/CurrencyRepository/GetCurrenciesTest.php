<?php

declare(strict_types=1);

namespace Tests\Tasty\Functional\Repositories\CurrencyRepository;

use Exception;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Domains\Currencies\Entities\CurrencyEntity;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\CurrencyModel;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;

class GetCurrenciesTest extends CurrencyRepositoryTestCase
{
    public static function dataProvider(): array
    {
        return [
            'Simple' => [
                'expectedCount' => 1,
                'factories' => fn () => CurrencyModel::factory()->create(),
            ],
            'With deleted' => [
                'expectedCount' => 2,
                'factories' => fn () => [
                    CurrencyModel::factory(2)->create(),
                    CurrencyModel::factory()->trashed()->create(),
                ],
            ],
            'Ignore activity' => [
                'expectedCount' => 2,
                'factories' => fn () => [
                    CurrencyModel::factory()->active()->create(),
                    CurrencyModel::factory()->inactive()->create(),
                ],
            ],
            'Empty' => [
                'expectedCount' => 0,
                'factories' => fn () => null,
            ],
        ];
    }

    #[DataProvider('dataProvider')]
    public function test(int $expectedCount, callable $factories): void
    {
        $factories();

        $repository = resolve(CurrencyRepository::class);
        $result = $repository->getCurrencies();

        $this->assertIsArray($result);
        $this->assertCount($expectedCount, $result);
        $this->assertContainsOnlyInstancesOf(CurrencyEntity::class, $result);

        foreach ($result as $currency) {
            $this->assertNotSoftDeleted($this->currenciesTable, [
                'code' => $currency->code,
            ]);
        }
    }

    public function testRepositoryException(): void
    {
        DB::listen(fn () => throw new Exception());

        $repository = resolve(CurrencyRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->getCurrencies();
    }
}
