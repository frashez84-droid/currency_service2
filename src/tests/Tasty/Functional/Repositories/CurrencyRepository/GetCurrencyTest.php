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

class GetCurrencyTest extends CurrencyRepositoryTestCase
{
    public static function dataProvider(): array
    {
        return [
            'Simple' => [
                'withDeleted' => false,
                'expectFound' => true,
                'factories' => fn (string $code) => CurrencyModel::factory()->create(['code' => $code]),
            ],
            'Active' => [
                'withDeleted' => false,
                'expectFound' => true,
                'factories' => fn (string $code) => CurrencyModel::factory()->active()->create(['code' => $code]),
            ],
            'Inactive' => [
                'withDeleted' => false,
                'expectFound' => true,
                'factories' => fn (string $code) => CurrencyModel::factory()->inactive()->create(['code' => $code]),
            ],
            'Empty' => [
                'withDeleted' => false,
                'expectFound' => false,
                'factories' => fn (string $code) => null,
            ],
            'Not found' => [
                'withDeleted' => false,
                'expectFound' => false,
                'factories' => fn (string $code) => CurrencyModel::factory(5)->create(),
            ],
            'Deleted' => [
                'withDeleted' => true,
                'expectFound' => true,
                'factories' => fn (string $code) => CurrencyModel::factory()->trashed()->create(['code' => $code]),
            ],
            'Ignore deleted' => [
                'withDeleted' => false,
                'expectFound' => false,
                'factories' => fn (string $code) => CurrencyModel::factory()->trashed()->create(['code' => $code]),
            ],
        ];
    }

    #[DataProvider('dataProvider')]
    public function test(bool $withDeleted, bool $expectFound, callable $factories): void
    {
        $code = fake()->unique()->currencyCode();

        $factories($code);

        $repository = resolve(CurrencyRepository::class);
        $result = $repository->getCurrency(
            code: $code,
            withDeleted: $withDeleted,
        );

        if (! $expectFound) {
            $this->assertNull($result);
        } else {
            $this->assertInstanceOf(CurrencyEntity::class, $result);
            $this->assertEquals($code, $result->code);
        }
    }

    public function testRepositoryException(): void
    {
        DB::listen(fn () => throw new Exception());

        $repository = resolve(CurrencyRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->getCurrency(fake()->currencyCode());
    }
}
