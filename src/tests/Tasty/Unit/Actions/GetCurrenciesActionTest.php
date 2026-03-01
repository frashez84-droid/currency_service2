<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Actions;

use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Core\Entities\CurrencyEntity;
use Tasty\Domains\Currencies\Actions\GetCurrenciesAction;
use Tasty\Domains\Currencies\Factories\CurrencyEntityFactory;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Tests\Tasty\Unit\UnitTastyTestCase;

class GetCurrenciesActionTest extends UnitTastyTestCase
{
    protected MockInterface $currencyRepositoryMock;

    public static function dataProvider(): array
    {
        return [
            'One' => [
                'expectedCount' => 1,
                'factories' => fn () => [(new CurrencyEntityFactory())->make()],
            ],
            'Many' => [
                'expectedCount' => 2,
                'factories' => fn () => [
                    (new CurrencyEntityFactory())->make(),
                    (new CurrencyEntityFactory())->make(),
                ],
            ],
            'Empty' => [
                'expectedCount' => 0,
                'factories' => fn () => [],
            ],
        ];
    }

    #[DataProvider('dataProvider')]
    public function testSuccessful(int $expectedCount, callable $factories): void
    {
        $currencyEntities = $factories();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrencies')
            ->andReturn($currencyEntities)
            ->once();

        $action = resolve(GetCurrenciesAction::class);

        $result = $action->execute();

        $this->assertIsArray($result);
        $this->assertCount($expectedCount, $result);
        $this->assertContainsOnlyInstancesOf(CurrencyEntity::class, $result);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->currencyRepositoryMock = $this->mock(CurrencyRepository::class);
    }
}
