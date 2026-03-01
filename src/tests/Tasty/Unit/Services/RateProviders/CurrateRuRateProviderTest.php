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
use Tests\Mocks\CurrateRuRateProviderMock;
use Tests\Tasty\Unit\UnitTastyTestCase;

class CurrateRuRateProviderTest extends UnitTastyTestCase
{
    protected const CURRENCY_FROM = 'USD';

    protected const CURRENCY_TO = 'RUB';

    protected const CURRENCY_PAIR = self::CURRENCY_FROM . self::CURRENCY_TO;

    public static function actualRateDataProvider(): array
    {
        $config = self::getBaseConfig();

        return [
            'correct rate' => [
                $config,
                'responseData' => [
                    'status' => 200,
                    'data' => [
                        'USDRUB' => '100.123456789012',
                    ],
                ],
                'expectedRate' => '100.123456789012',
                'expectException' => false,
            ],
            'rate not found' => [
                $config,
                'responseData' => [
                    'status' => 200,
                    'data' => [],
                ],
                'expectedRate' => null,
                'expectException' => true,
            ],
            'unexpected status' => [
                $config,
                'responseData' => [
                    'status' => 500,
                    'data' => [],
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
                'cacheResponse' => [
                    'status' => 200,
                    'data' => [
                        'USDRUB' => '100.123456789012',
                    ],
                ],
                'expectedResponse' => [
                    'status' => 200,
                    'data' => [
                        'USDRUB' => '100.123456789012',
                    ],
                ],
                'expectException' => false,
            ],
            'Saves To Cache' => [
                'cacheResponse' => null,
                'expectedResponse' => [
                    'status' => 200,
                    'data' => [
                        'USDRUB' => '100.123456789012',
                    ],
                ],
                'expectException' => false,
            ],
        ];
    }

    public static function exceptionDataProvider(): array
    {
        return [
            'Non-numeric rate' => [
                'baseConfig' => self::getBaseConfig(),
                'responseData' => [
                    'status' => 200,
                    'data' => [
                        'USDRUB' => 'non-numeric',
                    ],
                ],
                'expectException' => RateUnavailableException::class,
            ],
            'Empty rate' => [
                'baseConfig' => self::getBaseConfig(),
                'responseData' => [
                    'status' => 200,
                    'data' => [
                        'USDRUB' => '',
                    ],
                ],
                'expectException' => RateUnavailableException::class,
            ],
            'Null rate' => [
                'baseConfig' => self::getBaseConfig(),
                'responseData' => [
                    'status' => 200,
                    'data' => [
                        'USDRUB' => null,
                    ],
                ],
                'expectException' => RateUnavailableException::class,
            ],
            'API error status' => [
                'baseConfig' => self::getBaseConfig(),
                'responseData' => [
                    'status' => 500,
                    'data' => [],
                ],
                'expectException' => RateUnavailableException::class,
            ],
        ];
    }

    public static function requestRatesDataProvider(): array
    {
        return [
            'Valid Response' => [
                'responseData' => [
                    'status' => 200,
                    'data' => [
                        'USDRUB' => '100.123456789012',
                    ],
                ],
                'expectedResponse' => [
                    'status' => 200,
                    'data' => [
                        'USDRUB' => '100.123456789012',
                    ],
                ],
                'expectException' => null,
            ],
            'Invalid Response' => [
                'responseData' => ['invalid' => 'response'],
                'expectedResponse' => null,
                'expectException' => UnexpectedResponseException::class,
            ],
        ];
    }


    #[DataProvider('actualRateDataProvider')]
    public function testGetActualRateCorrect(
        array $config,
        array $responseData,
        ?string $expectedRate,
        bool $expectException,
    ): void {
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);
        $mockCache = Mockery::mock(CacheRepository::class);

        $responseJson = json_encode($responseData);

        if ($responseJson === false) {
            $responseJson = null;
        }

        $currencyFromCode = self::CURRENCY_FROM;
        $currencyToCode = self::CURRENCY_TO;
        $cacheKey = $this->getCacheKey(self::CURRENCY_PAIR);

        $mockCache->shouldReceive('get')
            ->once()
            ->andReturn(null);

        $mockClient->shouldReceive('send')
            ->once()
            ->andReturn(new Response(200, [], $responseJson));

        if ($expectException) {
            $mockLogger->shouldReceive('debug')
                ->once()
                ->with(Mockery::type('string'), Mockery::type('array'));
        } else {
            $mockCache->shouldReceive('put')
                ->once()
                ->with($cacheKey, $responseData, $config['cache_ttl']);
        }

        $provider = $this->setUpProvider($config, $mockClient, $mockCache, $mockLogger);

        if ($expectException) {
            $this->expectException(RateUnavailableException::class);
        }

        $actualRate = $provider->getActualRate($currencyFromCode, $currencyToCode);

        if (!$expectException) {
            $this->assertEquals($expectedRate, $actualRate);
        }
    }

    #[DataProvider('cacheDataProvider')]
    public function testGetActualRateWithCache(
        ?array $cacheResponse,
        ?array $expectedResponse,
        bool $expectException,
    ): void {
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);

        $config = self::getBaseConfig();

        $cacheKey = $this->getCacheKey(self::CURRENCY_PAIR);

        $mockCache = Mockery::mock(CacheRepository::class);
        $mockCache->shouldReceive('get')
            ->once()
            ->with($cacheKey)
            ->andReturn($cacheResponse);

        $jsonExpectedResponse = json_encode($expectedResponse);

        if ($jsonExpectedResponse === false) {
            $jsonExpectedResponse = null;
        }

        if ($cacheResponse === null) {
            $mockClient->shouldReceive('send')
                ->once()
                ->andReturn(new Response(200, [], $jsonExpectedResponse));

            if (!$expectException) {
                $mockCache->shouldReceive('put')
                    ->once()
                    ->with($cacheKey, $expectedResponse, $config['cache_ttl']);
            }
        } else {
            $mockClient->shouldReceive('send')->never();
        }

        if ($expectException) {
            $this->expectException(RateUnavailableException::class);

            $mockLogger->shouldReceive('debug')
                ->once()
                ->with(Mockery::type('string'), Mockery::type('array'));
        }

        $provider = $this->setUpProvider($config, $mockClient, $mockCache, $mockLogger);

        $rate = $provider->callGetActualRate(self::CURRENCY_FROM, self::CURRENCY_TO);

        if (!$expectException) {
            if ($cacheResponse !== null) {
                $expectedRate = $cacheResponse['data'][self::CURRENCY_PAIR];
            } else {
                $this->assertNotNull($expectedResponse, 'Expected response is null when it should contain data');
                $this->assertArrayHasKey('data', $expectedResponse, 'Expected response does not contain "data" key');
                $this->assertArrayHasKey(
                    self::CURRENCY_PAIR,
                    $expectedResponse['data'],
                    'Expected response data does not contain currency pair key'
                );

                $expectedRate = $expectedResponse['data'][self::CURRENCY_PAIR];
            }

            $this->assertEquals($expectedRate, $rate);
        }
    }

    /**
     * @throws RateUnavailableException
     */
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
            $responseJson = '';
        }

        $mockClient->shouldReceive('send')
            ->once()
            ->andReturn(new Response(200, [], $responseJson));

        $mockLogger->shouldReceive('debug')
            ->once()
            ->with(Mockery::type('string'), Mockery::type('array'));

        $mockCache = Mockery::spy(CacheRepository::class);
        $mockCache->shouldReceive('get')
            ->once()
            ->andReturn(null);

        if (class_exists($expectException) && is_subclass_of($expectException, \Throwable::class)) {
            $this->expectException($expectException);
        }

        $provider = $this->setUpProvider($baseConfig, $mockClient, $mockCache, $mockLogger);
        $provider->callGetActualRate(self::CURRENCY_FROM, self::CURRENCY_TO);

        $mockCache->shouldNotHaveReceived('put');
    }

    /**
     * @throws \JsonException
     * @throws UnexpectedResponseException
     */
    #[DataProvider('cacheDataProvider')]
    public function testGetRatesReturnsCachedData(
        ?array $cacheResponse,
        ?array $expectedResponse,
        bool $expectException,
    ): void {
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);
        $mockCache = Mockery::mock(CacheRepository::class);

        $mockCache->shouldReceive('get')
            ->once()
            ->andReturn($cacheResponse);

        if ($cacheResponse === null) {
            $jsonExpectedResponse = json_encode($expectedResponse);

            if ($jsonExpectedResponse === false) {
                $jsonExpectedResponse = null;
            }

            $mockClient->shouldReceive('send')
                ->once()
                ->andReturn(
                    new Response(200, [], $jsonExpectedResponse)
                );

            if (!$expectException) {
                $mockCache->shouldReceive('put')
                    ->once()
                    ->with(
                        Mockery::type('string'),
                        $expectedResponse,
                        Mockery::type('int')
                    );
            }
        } else {
            $mockClient->shouldReceive('send')->never();
        }

        $provider = $this->setUpProvider($this->getBaseConfig(), $mockClient, $mockCache, $mockLogger);

        $result = $provider->callGetRates(self::CURRENCY_PAIR);

        if ($expectException) {
            $this->expectException(RateUnavailableException::class);
        } else {
            $this->assertEquals($expectedResponse, $result);
        }
    }

    /**
     * @throws UnexpectedResponseException
     * @throws \JsonException
     */
    #[DataProvider('cacheDataProvider')]
    public function testGetRatesCacheIsEmpty(
        ?array $cacheResponse,
        array $expectedResponse,
    ): void {
        $mockLogger = Mockery::mock(LoggerInterface::class);
        $mockCache = Mockery::mock(CacheRepository::class);

        $cacheKey = $this->getCacheKey(self::CURRENCY_PAIR);

        $mockCache->shouldReceive('get')
            ->once()
            ->with($cacheKey)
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
                    $cacheKey,
                    Mockery::type('array'),
                    $this->getBaseConfig()['cache_ttl']
                );
        } else {
            $mockClient->shouldReceive('send')->never();
        }

        $provider = $this->setUpProvider($this->getBaseConfig(), $mockClient, $mockCache, $mockLogger);

        $result = $provider->callGetRates(self::CURRENCY_PAIR);

        $this->assertEquals($expectedResponse, $result);
    }

    /**
     * @throws \JsonException
     * @throws UnexpectedResponseException
     */
    #[DataProvider('cacheDataProvider')]
    public function testGetRatesCachesApiResponse(
        ?array $cacheResponse,
        array $expectedResponse,
    ): void {
        $mockLogger = Mockery::mock(LoggerInterface::class);
        $mockCache = Mockery::mock(CacheRepository::class);
        $mockClient = Mockery::mock(Client::class);

        $cacheKey = $this->getCacheKey(self::CURRENCY_PAIR);

        $mockCache->shouldReceive('get')
            ->once()
            ->with($cacheKey)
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
                    $cacheKey,
                    Mockery::type('array'),
                    $this->getBaseConfig()['cache_ttl']
                );
        } else {
            $mockClient->shouldReceive('send')->never();
        }

        $provider = $this->setUpProvider($this->getBaseConfig(), $mockClient, $mockCache, $mockLogger);

        $result = $provider->callGetRates(self::CURRENCY_PAIR);

        $this->assertEquals($expectedResponse, $result);

        $mockCache->shouldHaveReceived('get')
            ->with($cacheKey);
    }

    /**
     * @throws \JsonException
     * @throws UnexpectedResponseException
     */
    #[DataProvider('requestRatesDataProvider')]
    public function testRequestRatesReturnsCorrectArray(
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

        $provider = new CurrateRuRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $result = $provider->callRequestRates(self::CURRENCY_PAIR);

        if (!$expectException) {
            $this->assertEquals($expectedResponse, $result);
        }
    }

    /**
     * @throws UnexpectedResponseException
     * @throws \JsonException
     */
    public function testRequestRatesRequestFailure(): void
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

        $provider = new CurrateRuRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $this->expectException(TransferException::class);

        $provider->callRequestRates(self::CURRENCY_PAIR);
    }

    /**
     * @throws \JsonException
     */
    public function testRequestRatesResponseInvalid(): void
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

        $provider = new CurrateRuRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $this->expectException(UnexpectedResponseException::class);

        $provider->callRequestRates(self::CURRENCY_PAIR);
    }

    protected static function getBaseConfig(): array
    {
        return [
            'base_url' => '',
            'api_key' => '',
            'cache_ttl' => 0,
        ];
    }

    protected static function getCacheKey(string $pair): string
    {
        return "currate_ru_rates:$pair";
    }

    protected function setUpProvider(
        array $config,
        Client $mockClient,
        CacheRepository $mockCache,
        LoggerInterface $mockLogger,
    ): CurrateRuRateProviderMock {
        return new CurrateRuRateProviderMock(
            $config,
            $mockClient,
            $mockCache,
            $mockLogger
        );
    }
}
