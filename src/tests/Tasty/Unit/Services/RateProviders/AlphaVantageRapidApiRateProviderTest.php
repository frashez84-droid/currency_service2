<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Services\RateProviders;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Psr7\Response;
use Illuminate\Cache\Repository as CacheRepository;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use Psr\Log\LoggerInterface;
use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;
use Tasty\Domains\Currencies\Exceptions\UnexpectedResponseException;
use Tests\Mocks\AlphaVantageRapidApiRateProviderMock;
use Tests\Tasty\Unit\UnitTastyTestCase;

class AlphaVantageRapidApiRateProviderTest extends UnitTastyTestCase
{
    protected const CURRENCY_FROM = 'USD';

    protected const CURRENCY_TO = 'RUB';

    public static function getBaseConfig(): array
    {
        return [
            'base_url' => '',
            'api_host' => '',
            'api_key' => '',
            'cache_ttl' => 0,
        ];
    }

    public static function actualRateDataProvider(): array
    {
        $config = self::getBaseConfig();

        return [
            'valid_rate' => [
                $config,
                'responseData' => [
                    'Realtime Currency Exchange Rate' => [
                        '5. Exchange Rate' => '100.123456789012',
                    ],
                ],
                'expectedRate' => '100.123456789012',
                'expectException' => false,
            ],
            'rate_not_found' => [
                $config,
                'responseData' => [
                    'Realtime Currency Exchange Rate' => [
                        '5. Exchange Rate' => null,
                    ],
                ],
                'expectedRate' => null,
                'expectException' => true,
            ],
            'error_message' => [
                array_merge($config, ['errorCase' => true]),
                'responseData' => [
                    'Error Message' => 'Some error occurred',
                ],
                'expectedRate' => null,
                'expectException' => true,
            ],
        ];
    }

    public static function cacheDataProvider(): array
    {
        return [
            'Uses Cache' => [
                'cacheResponse' => ['Realtime Currency Exchange Rate' => ['5. Exchange Rate' => '100.123456789012']],
                'expectedResponse' => ['Realtime Currency Exchange Rate' => ['5. Exchange Rate' => '100.123456789012']],
            ],
            'Saves To Cache' => [
                'cacheResponse' => null,
                'expectedResponse' => ['Realtime Currency Exchange Rate' => ['5. Exchange Rate' => '100.123456789012']],
            ],
        ];
    }

    public static function exceptionDataProvider(): array
    {
        $config = self::getBaseConfig();

        return [
            'Rate Unavailable Exception' => [
                $config,
                'responseData' => [
                    'Error Message' => 'Some error occurred',
                ],
                'expectException' => RateUnavailableException::class,
            ],
            'Unexpected Response Exception' => [
                $config,
                'responseData' => [
                    'Realtime Currency Exchange Rate' => [],
                ],
                'expectException' => RateUnavailableException::class,
            ],
        ];
    }

    public static function requestCurrencyExchangeRateDataProvider(): array
    {
        return [
            // Успешный запрос курса валют с корректным ответомЫ
            'Valid Response' => [
                'responseData' => ['Realtime Currency Exchange Rate' => ['5. Exchange Rate' => '100.123456789012']],
                'expectedResponse' => ['Realtime Currency Exchange Rate' => ['5. Exchange Rate' => '100.123456789012']],
                'expectException' => null,
            ],
            // Некорректный ответ от API, вызывает UnexpectedResponseException
            'Invalid Response' => [
                'responseData' => ['Invalid Key' => 'Invalid Value'],
                'expectedResponse' => null,
                'expectException' => UnexpectedResponseException::class,
            ],
            // API возвращается с ошибкой
            'Error Response' => [
                'responseData' => ['Error Message' => 'Some error occurred'],
                'expectedResponse' => null,
                'expectException' => UnexpectedResponseException::class,
            ],
        ];
    }

    /**
     * @throws RateUnavailableException
     */
    #[DataProvider('actualRateDataProvider')]
    public function testGetActualRateCorrect(
        array $config,
        array $responseData,
        ?string $expectedRate,
        bool $expectException,
    ): void {
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);

        $responseJson = json_encode($responseData);

        if ($responseJson === false) {
            $responseJson = null;
        }

        $currencyFromCode = self::CURRENCY_FROM;
        $currencyToCode = self::CURRENCY_TO;

        $mockClient->shouldReceive('send')
            ->once()
            ->andReturn(new Response(200, [], $responseJson));

        // Добавляем ожидание вызова метода debug, если ожидается исключение
        if ($expectException) {
            $mockLogger->shouldReceive('debug')
                ->once()
                ->with(Mockery::type('string'), Mockery::type('array'));
        }

        $provider = $this->setUpProvider($mockClient, $mockLogger, $config, null);

        if ($expectException) {
            $this->expectException(RateUnavailableException::class);
        }

        $actualRate = $provider->callGetActualRate($currencyFromCode, $currencyToCode);

        if (!$expectException) {
            $this->assertEquals($expectedRate, $actualRate);
        }
    }

    #[DataProvider('cacheDataProvider')]
    public function testGetActualRateWithCache(
        ?array $cacheResponse,
        array $expectedResponse,
    ): void {
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);

        $jsonExpectedResponse = json_encode($expectedResponse);
        $expectedRate = null;

        if ($jsonExpectedResponse === false) {
            $jsonExpectedResponse = '{}';
        }

        if ($cacheResponse === null) {
            $mockClient->shouldReceive('send')
                ->once()
                ->andReturn(
                    new Response(
                        200,
                        [],
                        $jsonExpectedResponse
                    )
                );
        } else {
            $mockClient->shouldReceive('send')->never();
        }

        $provider = $this->setUpProvider($mockClient, $mockLogger, $this->getBaseConfig(), $cacheResponse);

        $rate = $provider->callGetActualRate(self::CURRENCY_FROM, self::CURRENCY_TO);

        if ($jsonExpectedResponse !== null) {
            $decodedResponse = json_decode($jsonExpectedResponse, true);
            $expectedRate = $decodedResponse['Realtime Currency Exchange Rate']['5. Exchange Rate'];
        }

        $this->assertEquals($expectedRate, $rate);
    }

    #[DataProvider('exceptionDataProvider')]
    public function testGetActualRateExceptions(
        array $baseConfig,
        array $responseData,
        string $expectException,
    ): void {
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);

        $responseJson = json_encode($responseData);

        if ($responseJson === false) {
            $responseJson = null;
        }

        $mockClient->shouldReceive('send')
            ->once()
            ->andReturn(new Response(200, [], $responseJson));

        $mockLogger->shouldReceive('debug')
            ->once()
            ->with(Mockery::type('string'), Mockery::type('array'));

        $provider = $this->setUpProvider($mockClient, $mockLogger, $baseConfig, null, false);

        if (class_exists($expectException) && is_subclass_of($expectException, \Throwable::class)) {
            $this->expectException($expectException);
        }

        $provider->callGetActualRate(self::CURRENCY_FROM, self::CURRENCY_TO);
    }

    /**
     * @throws UnexpectedResponseException
     * @throws \JsonException
     */
    #[DataProvider('cacheDataProvider')]
    public function testGetCurrencyExchangeRateReturnsCachedData(
        ?array $cacheResponse,
        array $expectedResponse,
    ): void {
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);

        $jsonExpectedResponse = json_encode($expectedResponse);

        if ($jsonExpectedResponse === false) {
            $jsonExpectedResponse = null;
        }

        if ($cacheResponse === null) {
            $mockClient->shouldReceive('send')
                ->once()
                ->andReturn(
                    new Response(200, [], $jsonExpectedResponse)
                );
        } else {
            $mockClient->shouldReceive('send')->never();
        }

        $provider = $this->setUpProvider($mockClient, $mockLogger, $this->getBaseConfig(), $cacheResponse);

        $result = $provider->callGetCurrencyExchangeRate(self::CURRENCY_FROM, self::CURRENCY_TO);

        $this->assertEquals($expectedResponse, $result);
    }

    #[DataProvider('cacheDataProvider')]
    public function testGetCurrencyExchangeRateCacheIsEmpty(
        ?array $cacheResponse,
        array $expectedResponse,
    ): void {
        $mockLogger = Mockery::mock(LoggerInterface::class);

        $mockCache = Mockery::mock(CacheRepository::class);
        $mockCache->shouldReceive('get')
            ->once()
            ->with(self::getCacheKey(self::CURRENCY_FROM, self::CURRENCY_TO))
            ->andReturn($cacheResponse);

        $mockClient = Mockery::mock(Client::class);

        $jsonExpectedResponse = json_encode($expectedResponse);

        if ($jsonExpectedResponse === false) {
            $jsonExpectedResponse = null;
        }

        if ($cacheResponse === null) {
            $mockClient->shouldReceive('send')
                ->once()
                ->andReturn(
                    new Response(
                        200,
                        [],
                        $jsonExpectedResponse
                    )
                );

            $mockCache->shouldReceive('put')
                ->once()
                ->with(
                    self::getCacheKey(self::CURRENCY_FROM, self::CURRENCY_TO),
                    Mockery::type('array'),
                    $this->getBaseConfig()['cache_ttl']
                );
        } else {
            $mockClient->shouldReceive('send')->never();
        }

        $provider = new AlphaVantageRapidApiRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $result = $provider->callGetCurrencyExchangeRate(self::CURRENCY_FROM, self::CURRENCY_TO);

        $this->assertEquals($expectedResponse, $result);
    }

    #[DataProvider('cacheDataProvider')]
    public function testGetCurrencyExchangeRateCachesApiResponse(
        ?array $cacheResponse,
        array $expectedResponse,
    ): void {
        $mockLogger = Mockery::mock(LoggerInterface::class);

        $mockCache = Mockery::mock(CacheRepository::class);
        $mockClient = Mockery::mock(Client::class);

        $mockCache->shouldReceive('get')
            ->once()
            ->with(self::getCacheKey(self::CURRENCY_FROM, self::CURRENCY_TO))
            ->andReturn($cacheResponse);

        $jsonExpectedResponse = json_encode($expectedResponse);

        if ($jsonExpectedResponse === false) {
            $jsonExpectedResponse = null;
        }

        if ($cacheResponse === null) {
            $mockClient->shouldReceive('send')
                ->once()
                ->andReturn(
                    new Response(
                        200,
                        [],
                        $jsonExpectedResponse
                    )
                );

            $mockCache->shouldReceive('put')
                ->once()
                ->with(
                    self::getCacheKey(self::CURRENCY_FROM, self::CURRENCY_TO),
                    Mockery::type('array'),
                    $this->getBaseConfig()['cache_ttl']
                );
        } else {
            $mockClient->shouldReceive('send')->never();
        }

        $provider = new AlphaVantageRapidApiRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $result = $provider->callGetCurrencyExchangeRate(self::CURRENCY_FROM, self::CURRENCY_TO);

        $this->assertEquals($expectedResponse, $result);

        $mockCache->shouldHaveReceived('get')
            ->with(self::getCacheKey(self::CURRENCY_FROM, self::CURRENCY_TO));
    }

    #[DataProvider('requestCurrencyExchangeRateDataProvider')]
    public function testRequestCurrencyExchangeRateReturnsCorrectArray(
        array $responseData,
        ?array $expectedResponse,
        ?string $expectException,
    ): void {
        $mockCache = Mockery::mock(CacheRepository::class);
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);

        $responseJson = json_encode($responseData);

        if ($responseJson === false) {
            $responseJson = null;
        }

        $mockClient->shouldReceive('send')
            ->once()
            ->andReturn(new Response(200, [], $responseJson));

        if ($expectException && class_exists($expectException) && is_subclass_of($expectException, \Throwable::class)) {
            $mockLogger->shouldReceive('debug')
                ->once()
                ->with(Mockery::type('string'), Mockery::type('array'));
            $this->expectException($expectException);
        }

        $provider = new AlphaVantageRapidApiRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $result = $provider->callRequestCurrencyExchangeRate(self::CURRENCY_FROM, self::CURRENCY_TO);

        if (!$expectException) {
            $this->assertEquals($expectedResponse, $result);
        }
    }

    public function testRequestCurrencyExchangeRateRequestFailure(): void
    {
        $mockLogger = Mockery::mock(LoggerInterface::class);
        $mockClient = Mockery::mock(Client::class);
        $mockCache = Mockery::mock(CacheRepository::class);

        $mockClient->shouldReceive('send')
            ->once()
            ->andThrow(new TransferException('Network error'));

        $mockLogger->shouldReceive('debug')
            ->once()
            ->with(Mockery::type('string'), Mockery::type('array'));

        $provider = new AlphaVantageRapidApiRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $this->expectException(TransferException::class);

        $provider->callRequestCurrencyExchangeRate(self::CURRENCY_FROM, self::CURRENCY_TO);
    }

    public function testRequestCurrencyExchangeRateResponseInvalid(): void
    {
        $mockLogger = Mockery::mock(LoggerInterface::class);
        $mockClient = Mockery::mock(Client::class);
        $mockCache = Mockery::mock(CacheRepository::class);

        $invalidResponse = ['invalid' => 'response'];

        $jsonInvalidResponse = json_encode($invalidResponse);

        if ($jsonInvalidResponse === false) {
            $jsonInvalidResponse = null;
        }

        $mockClient->shouldReceive('send')
            ->once()
            ->andReturn(new Response(200, [], $jsonInvalidResponse));

        $mockLogger->shouldReceive('debug')
            ->once()
            ->with(Mockery::type('string'), Mockery::type('array'));

        $provider = new AlphaVantageRapidApiRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger,
        );

        $this->expectException(UnexpectedResponseException::class);

        $provider->callRequestCurrencyExchangeRate(self::CURRENCY_FROM, self::CURRENCY_TO);
    }

    protected static function getCacheKey(string $fromCurrency, string $toCurrency): string
    {
        return "alpha_vantage_rapid_api_currency_exchange_rate:$fromCurrency-$toCurrency";
    }

    protected function setUpProvider(
        Client $mockClient,
        LoggerInterface $mockLogger,
        array $baseConfig,
        ?array $cacheResponse,
        bool $shouldCallPut = true,
    ): AlphaVantageRapidApiRateProviderMock {
        $mockCache = Mockery::mock(CacheRepository::class);

        $mockCache->shouldReceive('get')
            ->with(self::getCacheKey(self::CURRENCY_FROM, self::CURRENCY_TO))
            ->andReturn($cacheResponse);

        if ($shouldCallPut && $cacheResponse === null && !isset($baseConfig['errorCase'])) {
            $mockCache->shouldReceive('put')
                ->once()
                ->with(
                    self::getCacheKey(self::CURRENCY_FROM, self::CURRENCY_TO),
                    Mockery::type('array'),
                    $baseConfig['cache_ttl']
                );
        }

        return new AlphaVantageRapidApiRateProviderMock(
            $baseConfig,
            $mockClient,
            $mockCache,
            $mockLogger,
        );
    }
}
