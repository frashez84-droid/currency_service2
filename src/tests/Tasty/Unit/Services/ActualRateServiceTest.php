<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Services;

use Illuminate\Support\Facades\Config;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Domains\Currencies\DataTransferObjects\ActualRateData;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;
use Tasty\Domains\Currencies\Factories\CurrencyEntityFactory;
use Tasty\Domains\Currencies\Interfaces\RateProviderSupportCryptoTypeInterface;
use Tasty\Domains\Currencies\Interfaces\RateProviderSupportFiatTypeInterface;
use Tasty\Domains\Currencies\Interfaces\RateProviderSupportVirtualTypeInterface;
use Tasty\Domains\Currencies\Services\ActualRateService;
use Tests\Tasty\Unit\UnitTastyTestCase;

class ActualRateServiceTest extends UnitTastyTestCase
{
    public static function dataProvider(): array
    {
        return [
            'fiat' => [
                'currencyFromEntity' => fn () => (new CurrencyEntityFactory())->make(
                    code: fake()->currencyCode,
                    type: CurrencyTypeEnum::Fiat,
                ),
                'currencyToEntity' => fn () => (new CurrencyEntityFactory())->make(),
            ],
            'crypto' => [
                'currencyFromEntity' => fn () => (new CurrencyEntityFactory())->make(
                    code: fake()->currencyCode,
                    type: CurrencyTypeEnum::Crypto,
                ),
                'currencyToEntity' => fn () => (new CurrencyEntityFactory())->make(),
            ],
            'virtual' => [
                'currencyFromEntity' => fn () => (new CurrencyEntityFactory())->make(
                    code: fake()->currencyCode,
                    type: CurrencyTypeEnum::Virtual,
                ),
                'currencyToEntity' => fn () => (new CurrencyEntityFactory())->make(),
            ],
        ];
    }

    #[DataProvider('dataProvider')]
    public function testSuccessful(callable $currencyFromEntity, callable $currencyToEntity): void
    {
        $currencyFrom = $currencyFromEntity();
        $currencyTo = $currencyToEntity();

        $rate = '45.123456789012';
        $providerClasses = config('tasty.actual_rate_providers');

        foreach ($providerClasses as $providerClass) {
            $this->mock($providerClass)
                ->shouldReceive('getActualRate')
                ->withArgs([$currencyFrom->code, $currencyTo->code])
                ->andReturn($rate);
        }

        $actualRateService = resolve(ActualRateService::class);

        $result = $actualRateService->getActualRate($currencyFrom, $currencyTo);

        $expectedResult = new ActualRateData($rate);
        $this->assertEquals($expectedResult, $result);
    }

    #[DataProvider('dataProvider')]
    public function testFailure(callable $currencyFromEntity, callable $currencyToEntity): void
    {
        $currencyFrom = $currencyFromEntity();
        $currencyTo = $currencyToEntity();

        $providerClasses = config('tasty.actual_rate_providers');

        foreach ($providerClasses as $providerClass) {
            $this->mock($providerClass)
                ->shouldReceive('getActualRate')
                ->withArgs([$currencyFrom->code, $currencyTo->code])
                ->andThrow(RateUnavailableException::class);
        }

        $actualRateService = resolve(ActualRateService::class);

        $this->expectException(RateUnavailableException::class);

        $actualRateService->getActualRate($currencyFrom, $currencyTo);
    }

    /**
     * Проверяем поведение сервиса, когда список провайдеров пуст..
     */
    public function testNoProviders(): void
    {
        Config::set('tasty.actual_rate_providers', []);

        $actualRateService = resolve(ActualRateService::class);

        $currencyFrom = (new CurrencyEntityFactory())->make(
            code: 'USD',
            type: CurrencyTypeEnum::Fiat,
        );
        $currencyTo = (new CurrencyEntityFactory())->make(
            code: 'RUB',
            type: CurrencyTypeEnum::Fiat,
        );

        $this->expectException(RateUnavailableException::class);

        $actualRateService->getActualRate($currencyFrom, $currencyTo);
    }

    /**
     * Проверяем поведения когда все провайдеры не смогли вернуть курс
     */
    #[DataProvider('dataProvider')]
    public function testProvidersFailedReturnRate(callable $currencyFromEntity, callable $currencyToEntity): void
    {
        $providerClasses = config('tasty.actual_rate_providers');

        $currencyFrom = $currencyFromEntity();
        $currencyTo = $currencyToEntity();

        foreach ($providerClasses as $providerClass) {
            $this->mock($providerClass)
                ->shouldReceive('getActualRate')
                ->withArgs([$currencyFrom->code, $currencyTo->code])
                ->andThrow(RateUnavailableException::class);
        }

        $actualRateService = resolve(ActualRateService::class);

        $this->expectException(RateUnavailableException::class);
        $this->expectExceptionMessage('');

        $actualRateService->getActualRate($currencyFrom, $currencyTo);
    }

    /**
     * Проверка когда более приоритетный провайдер ответил курсом,
     * то сервис не спрашивает менее приоритетные провайдеры
     * (сервис не всегда спрашивает все провайдеры, он останавливается как только получен курс)
     */
    #[DataProvider('dataProvider')]
    public function testProviderPriority(
        callable $currencyFromEntity,
        callable $currencyToEntity,
    ): void {
        $currencyFrom = $currencyFromEntity();
        $currencyTo = $currencyToEntity();

        $rate = '45.123456789012';

        $providerClasses = config('tasty.actual_rate_providers');

        $this->assertGreaterThanOrEqual(2, count($providerClasses), 'Minimum two providers');

        // Логика: предполагаем что с high приоритетом только первый провайдер
        $highPriorityProviderClass = $providerClasses[0];
        $lowPriorityProviderClass = $providerClasses[1];

        $highPriorityProvider = $this->mock($highPriorityProviderClass);
        $highPriorityProvider->shouldReceive('getActualRate')
            ->once()
            ->withArgs([$currencyFrom->code, $currencyTo->code])
            ->andReturn($rate);
        $this->instance($highPriorityProviderClass, $highPriorityProvider);

        $lowPriorityProvider = $this->mock($lowPriorityProviderClass);
        $lowPriorityProvider->shouldReceive('getActualRate')
            ->never();

        $actualRateService = resolve(ActualRateService::class);

        $result = $actualRateService->getActualRate($currencyFrom, $currencyTo);

        $expectedResult = new ActualRateData($rate);
        $this->assertEquals($expectedResult, $result);
    }

    /**
     * Проверку на то, что сервис корректно работает с интерфейсами типов валют
     * (спрашивает подходящие по типу валюты провайдеры и не трогает неподходящие)
     *
     */
    #[DataProvider('dataProvider')]
    public function testProviderSupportsCurrencyType(
        callable $currencyFromEntity,
        callable $currencyToEntity,
    ): void {
        $rate = '45.123456789012';

        $currencyFrom = $currencyFromEntity();
        $currencyTo = $currencyToEntity();

        $currencyType = $currencyFrom->type;

        $supportedInterface = match ($currencyType) {
            CurrencyTypeEnum::Fiat => RateProviderSupportFiatTypeInterface::class,
            CurrencyTypeEnum::Crypto => RateProviderSupportCryptoTypeInterface::class,
            CurrencyTypeEnum::Virtual => RateProviderSupportVirtualTypeInterface::class,
            default => throw new \UnexpectedValueException("Unsupported currency type: {$currencyType}"),
        };

        $providerClasses = config('tasty.actual_rate_providers');

        foreach ($providerClasses as $providerClass) {
            $providerMock = $this->mock($providerClass);

            $classImplements = class_implements($providerClass) ?: [];

            if (in_array($supportedInterface, $classImplements, true)) {
                $providerMock->shouldReceive('getActualRate')
                    ->withArgs([$currencyFrom->code, $currencyTo->code])
                    ->andReturn($rate);
            } else {
                $providerMock->shouldReceive('getActualRate')
                    ->never();
            }

            $this->instance($providerClass, $providerMock);
        }

        $actualRateService = resolve(ActualRateService::class);

        $result = $actualRateService->getActualRate($currencyFrom, $currencyTo);

        $expectedResult = new ActualRateData($rate);
        $this->assertEquals($expectedResult, $result);

        foreach ($providerClasses as $providerClass) {
            $providerMock = $this->mock($providerClass);

            $classImplements = class_implements($providerClass) ?: [];

            if (!in_array($supportedInterface, $classImplements, true)) {
                $providerMock->shouldNotHaveReceived('getActualRate');
            }
        }
    }
}
