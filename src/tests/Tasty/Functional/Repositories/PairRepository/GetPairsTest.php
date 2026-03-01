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

class GetPairsTest extends PairRepositoryTestCase
{
    public static function dataProvider(): array
    {
        return [
            'Simple' => [
                'expectedCount' => 2,
                'onlyActive' => false,
                'factories' => fn () => PairModel::factory(2)->create(),
            ],
            'Activity combinations' => [
                'expectedCount' => 1,
                'onlyActive' => true,
                'factories' => fn () => [
                    PairModel::factory()
                        ->for(CurrencyModel::factory()->active(), 'currencyFrom')
                        ->for(CurrencyModel::factory()->active(), 'currencyTo')
                        ->create(),
                    PairModel::factory()
                        ->for(CurrencyModel::factory()->active(), 'currencyFrom')
                        ->for(CurrencyModel::factory()->inactive(), 'currencyTo')
                        ->create(),
                    PairModel::factory()
                        ->for(CurrencyModel::factory()->inactive(), 'currencyFrom')
                        ->for(CurrencyModel::factory()->active(), 'currencyTo')
                        ->create(),
                    PairModel::factory()
                        ->for(CurrencyModel::factory()->inactive(), 'currencyFrom')
                        ->for(CurrencyModel::factory()->inactive(), 'currencyTo')
                        ->create(),
                ],
            ],
            'With deleted' => [
                'expectedCount' => 0,
                'onlyActive' => false,
                'factories' => fn () => PairModel::factory()->trashed()->create(),
            ],
            'With deleted active' => [
                'expectedCount' => 1,
                'onlyActive' => true,
                'factories' => fn () => [
                    PairModel::factory()
                        ->for(CurrencyModel::factory()->active(), 'currencyFrom')
                        ->for(CurrencyModel::factory()->active(), 'currencyTo')
                        ->create(),
                    PairModel::factory()
                        ->trashed()
                        ->for(CurrencyModel::factory()->active(), 'currencyFrom')
                        ->for(CurrencyModel::factory()->active(), 'currencyTo')
                        ->create(),
                ],
            ],
        ];
    }

    #[DataProvider('dataProvider')]
    public function test(int $expectedCount, bool $onlyActive, callable $factories): void
    {
        $factories();

        $repository = resolve(PairRepository::class);
        $result = $repository->getPairs(onlyActive: $onlyActive);

        $this->assertIsArray($result);
        $this->assertCount($expectedCount, $result);
        $this->assertContainsOnlyInstancesOf(PairEntity::class, $result);

        if ($onlyActive) {
            foreach ($result as $pair) {
                $this->assertPairEntityActive($pair);
            }
        }
    }

    public function testRepositoryException(): void
    {
        DB::listen(fn () => throw new Exception());

        $repository = resolve(PairRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->getPairs();
    }
}
