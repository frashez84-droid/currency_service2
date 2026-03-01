<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Factories\CurrencyEntityFactory;
use Tasty\Domains\Currencies\Factories\PairEntityFactory;
use Tests\Tasty\TastyTestCase;

abstract class UnitTastyTestCase extends TastyTestCase
{
    use RefreshDatabase;

    protected CurrencyEntityFactory $currencyEntityFactory;

    protected PairEntityFactory $pairEntityFactory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->currencyEntityFactory = new CurrencyEntityFactory();
        $this->pairEntityFactory = new PairEntityFactory();
    }

    protected function getRandomCurrencyCode(CurrencyTypeEnum $currencyType): string
    {
        $length = config('tasty.currencies.' . $currencyType->value . '.min_length');
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $string = '';

        for ($i = 0; $i < $length; $i++) {
            $string .= $characters[mt_rand(0, strlen($characters) - 1)];
        }

        return $string;
    }
}
