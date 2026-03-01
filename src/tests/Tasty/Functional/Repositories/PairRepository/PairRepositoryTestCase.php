<?php

declare(strict_types=1);

namespace Tests\Tasty\Functional\Repositories\PairRepository;

use Tasty\Domains\Currencies\Entities\PairEntity;
use Tasty\Domains\Currencies\Models\CurrencyModel;
use Tasty\Domains\Currencies\Models\PairModel;
use Tests\Tasty\Functional\Repositories\RepositoryTestCase;

class PairRepositoryTestCase extends RepositoryTestCase
{
    protected string $pairsTable;

    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->pairsTable = (new PairModel())->getTable();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertDatabaseEmpty($this->pairsTable);
    }

    protected function assertPairEntityActive(PairEntity $pairEntity): void
    {
        $this->assertTrue(CurrencyModel::find($pairEntity->currencyFromCode)?->active);
        $this->assertTrue(CurrencyModel::find($pairEntity->currencyToCode)?->active);
    }

    protected function assertPairEntityRelatedToCurrencyCode(PairEntity $pairEntity, string $currencyCode): void
    {
        $this->assertContains($currencyCode, [
            $pairEntity->currencyFromCode,
            $pairEntity->currencyToCode,
        ]);
    }
}
