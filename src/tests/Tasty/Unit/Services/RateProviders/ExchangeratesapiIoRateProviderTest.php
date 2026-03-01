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
use Tests\Mocks\ExchangeratesapiIoRateProviderMock;
use Tests\Tasty\Unit\UnitTastyTestCase;

class ExchangeratesapiIoRateProviderTest extends UnitTastyTestCase
{
    protected const CURRENCY_FROM = 'USD';

    protected const CURRENCY_TO = 'RUB';

    public static function actualRateDataProvider(): array
    {
        return [
            'Valid rate' => [
                'responseData' => [
                    'rates' => [
                        'USD' => '100.123456789012',
                    ],
                ],
                'expectedRate' => '100.123456789012',
                'expectException' => false,
            ],
            'Invalid rate' => [
                'responseData' => [
                    'rates' => [
                        'USD' => 'invalid_rate',
                    ],
                ],
                'expectedRate' => null,
                'expectException' => true,
            ],
            'Rate not found' => [
                'responseData' => [
                    'rates' => [],
                ],
                'expectedRate' => null,
                'expectException' => true,
            ],
        ];
    }

    // getActualRate
    #[DataProvider('actualRateDataProvider')]
    public function testGetActualRateCorrect(
        array $responseData,
        ?string $expectedRate,
        bool $expectException,
    ): void {
        $config = self::getBaseConfig();
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);
        $mockCache = Mockery::mock(CacheRepository::class);

        $currencyFromCode = self::CURRENCY_FROM;
        $currencyToCode = self::CURRENCY_TO;

        $jsonResponseData = json_encode($responseData);

        if ($jsonResponseData === false) {
            $jsonResponseData = null;
        }

        if ($jsonResponseData !== null) {
            $mockCache->shouldReceive('get')
                ->once()
                ->andReturn($responseData);

            $mockClient->shouldNotReceive('send');
        } else {
            $mockCache->shouldReceive('get')
                ->once()
                ->andReturn(null);

            $mockClient->shouldReceive('send')
                ->once()
                ->andReturn(new Response(200, [], $jsonResponseData));
        }

        if ($expectException) {
            $mockLogger->shouldReceive('debug')
                ->once()
                ->with(Mockery::type('string'), Mockery::type('array'));
        }

        $provider = $this->setUpProvider($config, $mockClient, $mockCache, $mockLogger);

        if ($expectException) {
            $this->expectException(RateUnavailableException::class);
        }

        $actualRate = $provider->callGetActualRate($currencyFromCode, $currencyToCode);

        if (!$expectException) {
            $this->assertEquals($expectedRate, $actualRate);
        }
    }

    public static function cacheDataProvider(): array
    {
        return [
            'uses cache' => [
                'cacheResponse' => [
                    'success' => true,
                    'rates' => [
                        'USD' => '100.123456789012',
                    ],
                ],
                'expectedResponse' => [
                    'success' => true,
                    'rates' => [
                        'USD' => '100.123456789012',
                    ],
                ],
            ],
            'saves to cache' => [
                'cacheResponse' => null,
                'expectedResponse' => [
                    'success' => true,
                    'rates' => [
                        'USD' => '100.123456789012',
                    ],
                ],
            ],
        ];
    }

    /**
     * @throws RateUnavailableException
     */
    #[DataProvider('cacheDataProvider')]
    public function testGetActualRateWithCache(?array $cacheResponse, array $expectedResponse): void
    {
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);
        $mockCache = Mockery::mock(CacheRepository::class);

        $jsonExpectedResponse = json_encode($expectedResponse);
        $expectedRate = $expectedResponse['rates'][self::CURRENCY_FROM];

        if ($jsonExpectedResponse === false) {
            $jsonExpectedResponse = '';
        }

        $mockCache->shouldReceive('get')
            ->once()
            ->with($this->getCacheKey(self::CURRENCY_TO))
            ->andReturn($cacheResponse);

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
                    $this->getCacheKey(self::CURRENCY_TO),
                    $expectedResponse,
                    60
                );
        } else {
            $mockClient->shouldReceive('send')->never();
        }

        $provider = $this->setUpProvider($this->getBaseConfig(), $mockClient, $mockCache, $mockLogger);

        $rate = $provider->callGetActualRate(self::CURRENCY_FROM, self::CURRENCY_TO);

        $this->assertEquals($expectedRate, $rate);
    }

    /**
     * @throws RateUnavailableException
     */
    #[DataProvider('cacheDataProvider')]
    public function testGetActualRateHandlesExceptions(): void
    {
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);
        $mockCache = Mockery::mock(CacheRepository::class);

        $mockCache->shouldReceive('get')
            ->once()
            ->andReturn(null);

        $mockClient->shouldReceive('send')
            ->once()
            ->andThrow(new TransferException('Network error'));

        $mockLogger->shouldReceive('debug')
            ->once()
            ->with(Mockery::type('string'), Mockery::type('array'));

        $provider = $this->setUpProvider($this->getBaseConfig(), $mockClient, $mockCache, $mockLogger);

        $this->expectException(RateUnavailableException::class);

        $provider->getActualRate(self::CURRENCY_FROM, self::CURRENCY_TO);
    }

    // getLatest

    /**
     * @throws RateUnavailableException
     */
    #[DataProvider('cacheDataProvider')]
    public function testGetLatestReturnsCachedData(
        ?array $cacheResponse,
        array $expectedResponse,
    ): void {
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);
        $mockCache = Mockery::mock(CacheRepository::class);

        $jsonExpectedResponse = json_encode($expectedResponse);

        if ($jsonExpectedResponse === false) {
            $jsonExpectedResponse = null;
        }

        $mockCache->shouldReceive('get')
            ->once()
            ->with($this->getCacheKey(self::CURRENCY_TO))
            ->andReturn($cacheResponse);

        if ($cacheResponse === null) {
            $mockClient->shouldReceive('send')
                ->once()
                ->andReturn(
                    new Response(200, [], $jsonExpectedResponse)
                );

            $mockCache->shouldReceive('put')
                ->once()
                ->with(self::getCacheKey(self::CURRENCY_TO), $expectedResponse, 60);
        } else {
            $mockClient->shouldReceive('send')->never();
        }

        $provider = $this->setUpProvider($this->getBaseConfig(), $mockClient, $mockCache, $mockLogger);

        $result = $provider->callGetLatest(self::CURRENCY_TO);

        $this->assertEquals($expectedResponse, $result);
    }

    /**
     * @throws RateUnavailableException
     */
    #[DataProvider('cacheDataProvider')]
    public function testGetLatestCacheIsEmpty(
        ?array $cacheResponse,
        array $expectedResponse,
    ): void {
        $mockClient = Mockery::mock(Client::class);
        $mockLogger = Mockery::mock(LoggerInterface::class);
        $mockCache = Mockery::mock(CacheRepository::class);

        $mockCache->shouldReceive('get')
            ->once()
            ->with(self::getCacheKey(self::CURRENCY_TO))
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
                    self::getCacheKey(self::CURRENCY_TO),
                    Mockery::type('array'),
                    60
                );
        } else {
            $mockClient->shouldReceive('send')->never();
        }

        $provider = new ExchangeratesapiIoRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $result = $provider->callGetLatest(self::CURRENCY_TO);

        $this->assertEquals($expectedResponse, $result);
    }

    /**
     * @throws RateUnavailableException
     */
    #[DataProvider('cacheDataProvider')]
    public function testGetLatestCachesApiResponse(
        ?array $cacheResponse,
        array $expectedResponse,
    ): void {
        $mockLogger = Mockery::mock(LoggerInterface::class);
        $mockCache = Mockery::mock(CacheRepository::class);
        $mockClient = Mockery::mock(Client::class);

        $mockCache->shouldReceive('get')
            ->once()
            ->with(self::getCacheKey(self::CURRENCY_TO))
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
                    self::getCacheKey(self::CURRENCY_TO),
                    Mockery::type('array'),
                    60
                );
        } else {
            $mockClient->shouldReceive('send')->never();
        }

        $provider = new ExchangeratesapiIoRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $result = $provider->callGetLatest(self::CURRENCY_TO);

        $this->assertEquals($expectedResponse, $result);

        $mockCache->shouldHaveReceived('get')
            ->with(self::getCacheKey(self::CURRENCY_TO));
    }

    // requestLatest
    public static function requestLatestDataProvider(): array
    {
        return [
            'Valid response' => [
                'responseData' => [
                    'success' => true,
                    'rates' => [
                        'USD' => '100.123456789012',
                    ],
                ],
                'expectedResponse' => [
                    'success' => true,
                    'rates' => [
                        'USD' => '100.123456789012',
                    ],
                ],
                'expectException' => null,
            ],
            'Invalid response - missing rates' => [
                'responseData' => [
                    'success' => true,
                ],
                'expectedResponse' => null,
                'expectException' => UnexpectedResponseException::class,
            ],
            'Invalid response - success false' => [
                'responseData' => [
                    'success' => false,
                ],
                'expectedResponse' => null,
                'expectException' => UnexpectedResponseException::class,
            ],
        ];
    }


    /**
     * @throws UnexpectedResponseException
     * @throws \JsonException
     */
    #[DataProvider('requestLatestDataProvider')]
    public function testRequestLatestReturnsCorrectArray(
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

        $provider = new ExchangeratesapiIoRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $result = $provider->callRequestLatest(self::CURRENCY_TO);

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

        $provider = new ExchangeratesapiIoRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $this->expectException(TransferException::class);

        $provider->callRequestLatest(self::CURRENCY_TO);
    }

    /**
     * @throws \JsonException
     */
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

        $provider = new ExchangeratesapiIoRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger,
        );

        $this->expectException(UnexpectedResponseException::class);

        $provider->callRequestLatest(self::CURRENCY_TO);
    }

    protected static function getCacheKey(string $CURRENCY_TO): string
    {
        return "exchangeratesapi_io_latest:$CURRENCY_TO";
    }

    protected static function getBaseConfig(): array
    {
        return [
            'base_url' => '',
            'api_key' => '',
        ];
    }

    protected function setUpProvider(
        array $config,
        Client $mockClient,
        CacheRepository $mockCache,
        LoggerInterface $mockLogger,
    ): ExchangeratesapiIoRateProviderMock {
        return new ExchangeratesapiIoRateProviderMock(
            $config,
            $mockClient,
            $mockCache,
            $mockLogger
        );
    }
}
