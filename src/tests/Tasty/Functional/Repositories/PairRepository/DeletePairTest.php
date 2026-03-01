<?php

declare(strict_types=1);

namespace Tests\Tasty\Functional\Repositories\PairRepository;

use Exception;
use Illuminate\Support\Facades\DB;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Models\PairModel;
use Tasty\Domains\Currencies\Repositories\PairRepository;

class DeletePairTest extends PairRepositoryTestCase
{
    public function testOk(): void
    {
        $pair = PairModel::factory()->create();

        $repository = resolve(PairRepository::class);
        $repository->deletePair(
            currencyFromCode: $pair->currency_from_code,
            currencyToCode: $pair->currency_to_code,
        );

        $this->assertSoftDeleted($this->pairsTable, [
            'currency_from_code' => $pair->currency_from_code,
            'currency_to_code' => $pair->currency_to_code,
        ]);
    }

    public function testNonexistent(): void
    {
        $fromCode = fake()->unique()->currencyCode();
        $toCode = fake()->unique()->currencyCode();

        $repository = resolve(PairRepository::class);

        $repository->deletePair(
            currencyFromCode: $fromCode,
            currencyToCode: $toCode,
        );

        $this->assertDatabaseMissing($this->pairsTable, [
            'currency_from_code' => $fromCode,
            'currency_to_code' => $toCode,
        ]);
    }

    public function testRepositoryException(): void
    {
        DB::listen(fn () => throw new Exception());

        $repository = resolve(PairRepository::class);

        $this->expectException(RepositoryException::class);

        $repository->deletePair(
            currencyFromCode: fake()->currencyCode(),
            currencyToCode: fake()->currencyCode(),
        );
    }
}
