<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Actions;

use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Core\Entities\RateEntity;
use Tasty\Domains\Currencies\Actions\GetSavedRateAction;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Exceptions\CurrenciesIdenticalException;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotActiveException;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\PairNotFoundException;
use Tasty\Domains\Currencies\Exceptions\RateNullException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Factories\CurrencyEntityFactory;
use Tasty\Domains\Currencies\Factories\PairEntityFactory;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Tasty\Domains\Currencies\Repositories\PairRepository;
use Tests\Tasty\Unit\UnitTastyTestCase;

class GetSavedRateActionTest extends UnitTastyTestCase
{
    protected MockInterface $currencyRepositoryMock;
    protected MockInterface $pairRepositoryMock;

    public static function dataProvider(): array
    {
        $currencyUSD = 'USD';
        $currencyRUB = 'RUB';
        $currencyBTC = 'BTC';
        $currencyUSDT = 'USDT';
        $currencyCoin = 'Coin';

        return [
            'usd_rub' => self::paramsForDataProvider(
                currencyFromCode: $currencyUSD,
                currencyToCode: $currencyRUB,
                typeFrom: CurrencyTypeEnum::Fiat,
                typeTo: CurrencyTypeEnum::Fiat,
                isReversPairEntity: false,
                rate: '91.66',
                resultRate: '91.66',
            ),
            'rub_usd' => self::paramsForDataProvider(
                currencyFromCode: $currencyRUB,
                currencyToCode: $currencyUSD,
                typeFrom: CurrencyTypeEnum::Fiat,
                typeTo: CurrencyTypeEnum::Fiat,
                isReversPairEntity: true,
                rate: '91.66',
                resultRate: '0.01',
            ),
            'usd_btc' => self::paramsForDataProvider(
                currencyFromCode: $currencyUSD,
                currencyToCode: $currencyBTC,
                typeFrom: CurrencyTypeEnum::Fiat,
                typeTo: CurrencyTypeEnum::Crypto,
                isReversPairEntity: false,
                rate: '0.000018181779',
                resultRate: '0.00001818',
            ),
            'btc_usd' => self::paramsForDataProvider(
                currencyFromCode: $currencyBTC,
                currencyToCode: $currencyUSD,
                typeFrom: CurrencyTypeEnum::Crypto,
                typeTo: CurrencyTypeEnum::Fiat,
                isReversPairEntity: true,
                rate: '0.000018181779',
                resultRate: '55000.12',
            ),
            'coin_rub' => self::paramsForDataProvider(
                currencyFromCode: $currencyCoin,
                currencyToCode: $currencyRUB,
                typeFrom: CurrencyTypeEnum::Virtual,
                typeTo: CurrencyTypeEnum::Fiat,
                isReversPairEntity: false,
                rate: '91.75',
                resultRate: '91.75',
            ),
            'rub_coin' => self::paramsForDataProvider(
                currencyFromCode: $currencyRUB,
                currencyToCode: $currencyCoin,
                typeFrom: CurrencyTypeEnum::Fiat,
                typeTo: CurrencyTypeEnum::Virtual,
                isReversPairEntity: true,
                rate: '91.75',
                resultRate: '0',
            ),
            'coin_btc' => self::paramsForDataProvider(
                currencyFromCode: $currencyCoin,
                currencyToCode: $currencyBTC,
                typeFrom: CurrencyTypeEnum::Virtual,
                typeTo: CurrencyTypeEnum::Crypto,
                isReversPairEntity: false,
                rate: '0.000018034265',
                resultRate: '0.00001803',
            ),
            'btc_coin' => self::paramsForDataProvider(
                currencyFromCode: $currencyBTC,
                currencyToCode: $currencyCoin,
                typeFrom: CurrencyTypeEnum::Crypto,
                typeTo: CurrencyTypeEnum::Virtual,
                isReversPairEntity: true,
                rate: '0.000018034265',
                resultRate: '55450',
            ),
            'usdt_btc' => self::paramsForDataProvider(
                currencyFromCode: $currencyUSDT,
                currencyToCode: $currencyBTC,
                typeFrom: CurrencyTypeEnum::Crypto,
                typeTo: CurrencyTypeEnum::Crypto,
                isReversPairEntity: false,
                rate: '0.000018181818',
                resultRate: '0.00001818',
            ),
            'btc_usdt' => self::paramsForDataProvider(
                currencyFromCode: $currencyBTC,
                currencyToCode: $currencyUSDT,
                typeFrom: CurrencyTypeEnum::Crypto,
                typeTo: CurrencyTypeEnum::Crypto,
                isReversPairEntity: true,
                rate: '0.000018181818',
                resultRate: '55000.00055000',
            ),
        ];
    }

    #[DataProvider('dataProvider')]
    public function testSuccessful(
        string $currencyFromCode,
        string $currencyToCode,
        callable $currencyFromEntityFactory,
        callable $currencyToEntityFactory,
        callable $pairEntityFactory,
        callable $reversPairEntityFactory,
        string $expectedRate,
    ): void {
        $currencyFromEntity = $currencyFromEntityFactory();
        $currencyToEntity = $currencyToEntityFactory();
        $pairEntity = $pairEntityFactory();
        $reversPairEntity = $reversPairEntityFactory();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyFromCode])
            ->andReturn($currencyFromEntity)
            ->once();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyToCode])
            ->andReturn($currencyToEntity)
            ->once();

        if ($pairEntity) {
            $this->pairRepositoryMock
                ->shouldReceive('getPair')
                ->withArgs([$currencyFromCode, $currencyToCode])
                ->andReturn($pairEntity)
                ->once();
        }

        if ($reversPairEntity) {
            $this->pairRepositoryMock
                ->shouldReceive('getPair')
                ->withArgs([$currencyFromCode, $currencyToCode])
                ->andReturn($reversPairEntity)
                ->once();
        }

        $action = resolve(GetSavedRateAction::class);
        $result = $action->execute($currencyFromCode, $currencyToCode);

        $this->assertInstanceOf(RateEntity::class, $result);

        $this->assertEquals($currencyFromCode, $result->currencyFromCode);
        $this->assertEquals($currencyToCode, $result->currencyToCode);
        $this->assertEquals($expectedRate, $result->rate);
    }

    public function testCurrencyRepositoryException(): void
    {
        $currencyFromCode = fake()->currencyCode();
        $currencyToCode = fake()->currencyCode();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyFromCode])
            ->andThrow(RepositoryException::class)
            ->once();

        $action = resolve(GetSavedRateAction::class);

        $this->expectException(RepositoryException::class);

        $action->execute($currencyFromCode, $currencyToCode);
    }

    public function testPairRepositoryException(): void
    {
        $currencyFromEntity = $this->currencyEntityFactory->make(
            code: 'RUB',
            type: CurrencyTypeEnum::Fiat,
            active: true,
        );
        $currencyToEntity = $this->currencyEntityFactory->make(
            code: 'USD',
            type: CurrencyTypeEnum::Fiat,
            active: true,
        );

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyFromEntity->code])
            ->andReturn($currencyFromEntity)
            ->once();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyToEntity->code])
            ->andReturn($currencyToEntity)
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('getPair')
            ->withArgs([$currencyFromEntity->code, $currencyToEntity->code])
            ->andThrow(RepositoryException::class);

        $action = resolve(GetSavedRateAction::class);

        $this->expectException(RepositoryException::class);

        $action->execute($currencyFromEntity->code, $currencyToEntity->code);
    }

    public function testCurrencyNotFoundException(): void
    {
        $currencyFromCode = fake()->currencyCode();
        $currencyToCode = fake()->currencyCode();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyFromCode])
            ->andReturn(null)
            ->once();

        $action = resolve(GetSavedRateAction::class);

        $this->expectException(CurrencyNotFoundException::class);

        $action->execute($currencyFromCode, $currencyToCode);
    }

    public function testCurrenciesIdenticalException(): void
    {
        $currencyEntity = $this->currencyEntityFactory->make();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyEntity->code])
            ->andReturn($currencyEntity);

        $action = resolve(GetSavedRateAction::class);

        $this->expectException(CurrenciesIdenticalException::class);

        $action->execute($currencyEntity->code, $currencyEntity->code);
    }

    public function testCurrencyNotActiveException(): void
    {
        $currencyFromEntity = $this->currencyEntityFactory->make(
            code: 'RUB',
            type: CurrencyTypeEnum::Fiat,
            active: false,
        );
        $currencyToEntity = $this->currencyEntityFactory->make();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyFromEntity->code])
            ->andReturn($currencyFromEntity)
            ->once();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyToEntity->code])
            ->andReturn($currencyToEntity)
            ->once();

        $action = resolve(GetSavedRateAction::class);

        $this->expectException(CurrencyNotActiveException::class);

        $action->execute($currencyFromEntity->code, $currencyToEntity->code);
    }

    public function testPairNotFoundException(): void
    {
        $currencyFromEntity = $this->currencyEntityFactory->make(
            code: 'RUB',
            type: CurrencyTypeEnum::Fiat,
            active: true,
        );
        $currencyToEntity = $this->currencyEntityFactory->make(
            code: 'USD',
            type: CurrencyTypeEnum::Fiat,
            active: true,
        );

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyFromEntity->code])
            ->andReturn($currencyFromEntity)
            ->once();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyToEntity->code])
            ->andReturn($currencyToEntity)
            ->once();

        $this->pairRepositoryMock
            ->shouldReceive('getPair')
            ->andReturn(null);

        $action = resolve(GetSavedRateAction::class);

        $this->expectException(PairNotFoundException::class);

        $action->execute($currencyFromEntity->code, $currencyToEntity->code);
    }

    public function testRateNullException(): void
    {
        $currencyFromEntity = $this->currencyEntityFactory->make(
            code: 'RUB',
            type: CurrencyTypeEnum::Fiat,
            active: true,
        );
        $currencyToEntity = $this->currencyEntityFactory->make(
            code: 'USD',
            type: CurrencyTypeEnum::Fiat,
            active: true,
        );

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyFromEntity->code])
            ->andReturn($currencyFromEntity)
            ->once();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyToEntity->code])
            ->andReturn($currencyToEntity)
            ->once();

        $PairEntity = $this->pairEntityFactory->make($currencyFromEntity->code, $currencyToEntity->code);
        $PairEntity->rate = null;

        $this->pairRepositoryMock
            ->shouldReceive('getPair')
            ->withArgs([$currencyFromEntity->code, $currencyToEntity->code])
            ->andReturn($PairEntity)
            ->once();

        $action = resolve(GetSavedRateAction::class);

        $this->expectException(RateNullException::class);

        $action->execute($currencyFromEntity->code, $currencyToEntity->code);
    }

    private static function paramsForDataProvider(
        string $currencyFromCode,
        string $currencyToCode,
        CurrencyTypeEnum $typeFrom,
        CurrencyTypeEnum $typeTo,
        bool $isReversPairEntity,
        string $rate,
        string $resultRate,
    ): array {
        return [
            'currencyFromCode' => $currencyFromCode,
            'currencyToCode' => $currencyToCode,
            'currencyFromEntityFactory' => fn () => (new CurrencyEntityFactory())->make(
                code: $currencyFromCode,
                type: $typeFrom,
                active: true,
            ),
            'currencyToEntityFactory' => fn () => (new CurrencyEntityFactory())->make(
                code: $currencyToCode,
                type: $typeTo,
                active: true,
            ),
            'pairEntityFactory' => fn () => $isReversPairEntity
                    ? null
                    : (new PairEntityFactory())->make($currencyFromCode, $currencyToCode, $rate),
            'reversPairEntityFactory' => fn () => $isReversPairEntity
                    ? (new PairEntityFactory())->make($currencyToCode, $currencyFromCode, $rate)
                    : null,
            'resultRate' => $resultRate,
        ];
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->currencyRepositoryMock = $this->mock(CurrencyRepository::class);
        $this->pairRepositoryMock = $this->mock(PairRepository::class);
    }
}
