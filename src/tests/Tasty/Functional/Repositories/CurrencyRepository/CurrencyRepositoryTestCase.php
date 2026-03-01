<?php

declare(strict_types=1);

namespace Tests\Tasty\Functional\Repositories\CurrencyRepository;

use Tasty\Domains\Currencies\Models\CurrencyModel;
use Tests\Tasty\Functional\Repositories\RepositoryTestCase;

class CurrencyRepositoryTestCase extends RepositoryTestCase
{
    protected string $currenciesTable;

    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->currenciesTable = (new CurrencyModel())->getTable();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertDatabaseEmpty($this->currenciesTable);
    }
}
