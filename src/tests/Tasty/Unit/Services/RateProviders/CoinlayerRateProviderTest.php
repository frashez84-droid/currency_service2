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
use Tests\Mocks\CoinlayerRateProviderMock;
use Tests\Tasty\Unit\UnitTastyTestCase;

class CoinlayerRateProviderTest extends UnitTastyTestCase
{
    protected const CURRENCY_FROM = 'BTC';

    protected const CURRENCY_TO = 'USD';

    public static function actualRateDataProvider(): array
    {
        return [
            'Valid crypto rate' => [
                'responseData' => [
                    'success' => true,
                    'rates' => [
                        'BTC' => '50000.12345678',
                    ],
                ],
                'expectedRate' => '50000.12345678',
                'expectException' => false,
            ],
            'Rates is empty array' => [
                'responseData' => [
                    'success' => true,
                    'rates' => [],
                ],
                'expectedRate' => null,
                'expectException' => true,
            ],
            'API request failed' => [
                'responseData' => [
                    'success' => false,
                ],
                'expectedRate' => null,
                'expectException' => true,
            ],
        ];
    }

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

        $jsonResponseData = json_encode($responseData);
        $jsonResponseData = $jsonResponseData === false ? null : $jsonResponseData;

        $mockCache->shouldReceive('get')
            ->once()
            ->with($this->getCacheKey(self::CURRENCY_TO))
            ->andReturn(null);

        $mockClient->shouldReceive('send')
            ->once()
            ->andReturn(new Response(200, [], $jsonResponseData));

        if ($expectException) {
            $mockLogger->shouldReceive('debug')
                ->once()
                ->with(Mockery::type('string'), Mockery::type('array'));
            $this->expectException(RateUnavailableException::class);
        } else {
            $mockCache->shouldReceive('put')
                ->once()
                ->with(
                    $this->getCacheKey(self::CURRENCY_TO),
                    $responseData,
                    60
                );
        }

        $provider = $this->setUpProvider($config, $mockClient, $mockCache, $mockLogger);

        if (!$expectException) {
            $actualRate = $provider->callGetActualRate(self::CURRENCY_FROM, self::CURRENCY_TO);
            $this->assertEquals($expectedRate, $actualRate);
        } else {
            $this->expectException(RateUnavailableException::class);
            $provider->callGetActualRate(self::CURRENCY_FROM, self::CURRENCY_TO);
        }
    }

    public static function cacheDataProvider(): array
    {
        return [
            'uses cache' => [
                'cacheResponse' => [
                    'success' => true,
                    'rates' => [
                        'BTC' => '50000.12345678',
                    ],
                ],
                'expectedResponse' => [
                    'success' => true,
                    'rates' => [
                        'BTC' => '50000.12345678',
                    ],
                ],
            ],
            'saves to cache' => [
                'cacheResponse' => null,
                'expectedResponse' => [
                    'success' => true,
                    'rates' => [
                        'BTC' => '50000.12345678',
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

        $result = $provider->callGetLive(self::CURRENCY_TO);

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

        $provider = new CoinlayerRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $result = $provider->callGetLive(self::CURRENCY_TO);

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

        $provider = new CoinlayerRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $result = $provider->callGetLive(self::CURRENCY_TO);

        $this->assertEquals($expectedResponse, $result);

        $mockCache->shouldHaveReceived('get')
            ->with(self::getCacheKey(self::CURRENCY_TO));
    }

    // requestLive
    public static function requestLiveDataProvider(): array
    {
        return [
            'Valid response' => [
                'responseData' => [
                    'success' => true,
                    'rates' => [
                        'BTC' => '50000.12345678',
                    ],
                ],
                'expectedResponse' => [
                    'success' => true,
                    'rates' => [
                        'BTC' => '50000.12345678',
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
    #[DataProvider('requestLiveDataProvider')]
    public function testRequestLiveReturnsCorrectArray(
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

        $provider = new CoinlayerRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $result = $provider->callRequestLive(self::CURRENCY_TO);

        if (!$expectException) {
            $this->assertEquals($expectedResponse, $result);
        }
    }

    /**
     * @throws \JsonException
     * @throws UnexpectedResponseException
     */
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

        $provider = new CoinlayerRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger
        );

        $this->expectException(TransferException::class);

        $provider->callRequestLive(self::CURRENCY_TO);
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

        $provider = new CoinlayerRateProviderMock(
            $this->getBaseConfig(),
            $mockClient,
            $mockCache,
            $mockLogger,
        );

        $this->expectException(UnexpectedResponseException::class);

        $provider->callRequestLive(self::CURRENCY_TO);
    }

    protected static function getCacheKey(string $target): string
    {
        return "coinlayer_live:$target";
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
    ): CoinlayerRateProviderMock {
        return new CoinlayerRateProviderMock(
            $config,
            $mockClient,
            $mockCache,
            $mockLogger
        );
    }
}
