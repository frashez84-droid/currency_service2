<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Services\RateProviders;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Psr7\Response;
use Illuminate\Cache\Repository;
use Illuminate\Support\Carbon;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use Psr\Log\LoggerInterface;
use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;
use Tasty\Domains\Currencies\Exceptions\UnexpectedResponseException;
use Tests\Mocks\CbrXmlDailyRuRateProviderMock;
use Tests\Tasty\Unit\UnitTastyTestCase;
use Throwable;

class CbrXmlDailyRuRateProviderTest extends UnitTastyTestCase
{
    protected const DAILY_CACHE_KEY = 'cbr_xml_daily_ru_daily_json';
    protected const BASE_URL = 'https://www.cbr-xml-daily.ru';

    public static function keysDataProvider(): array
    {
        return [
            'Valute' => [
                'USD' => [
                    'ID' => 'R01235',
                    'NumCode' => '840',
                    'CharCode' => 'USD',
                    'Nominal' => 1,
                    'Name' => '',
                    'Value' => 100.123456789012,
                    'Previous' => 97.123456789012,
                ],
                'EUR' => [
                    'ID' => 'R01239',
                    'NumCode' => '978',
                    'CharCode' => 'EUR',
                    'Nominal' => 1,
                    'Name' => '',
                    'Value' => 90.123456789012,
                    'Previous' => 80.123456789012,
                ],
            ],
        ];
    }

    /* GetActualRate */
    /**
     * @throws RateUnavailableException
     */
    #[DataProvider('keysDataProvider')]
    public function testGetActualRateCorrect(array $valuteData): void
    {
        $currencyCode = $valuteData['CharCode'];

        $response = json_encode(['Valute' => [$currencyCode => $valuteData]]);
        // response: {"Valute":{"USD":{"ID":"R01235","NumCode":"840","CharCode":"USD","Nominal":1,"Name":"","Value":100.123456789012,"Previous":97.123456789012}}}

        if ($response === false) {
            $response = '';
        }

        $expectedRate = $valuteData['Value'];

        $provider = $this->setUpProvider(
            null,
            $response,
            true
        );

        $actualRate = $provider->getActualRate($currencyCode, CbrXmlDailyRuRateProviderMock::TARGET_CURRENCY_CODE);
        $this->assertEquals($expectedRate, $actualRate);
    }

    /**
     * @throws RateUnavailableException
     */
    #[DataProvider('cacheDataProvider')]
    public function testGetActualRateWithCache(
        ?array $cacheResponse,
        string $apiResponse,
        bool $shouldCallApi,
        string $expectedRate,
    ): void {
        $provider = $this->setUpProvider($cacheResponse, $apiResponse, $shouldCallApi);

        $rate = $provider->getActualRate('USD', 'RUB');
        $this->assertEquals($expectedRate, $rate);
    }

    public static function cacheDataProvider(): array
    {
        return [
            'Uses Cache' => [
                'cacheResponse' => [
                    'Valute' => [
                        'USD' => [
                            'Value' => 100.123456789012,
                            'Nominal' => 1,
                        ],
                    ],
                ],
                'apiResponse' => '',
                'shouldCallApi' => false,
                'expectedRate' => '100.123456789012',
            ],
            'Saves To Cache' => [
                'cacheResponse' => null,
                'apiResponse' => json_encode([
                    'Valute' => [
                        'USD' => [
                            'Value' => 100.123456789012,
                            'Nominal' => 1,
                        ],
                    ],
                ]),
                'shouldCallApi' => true,
                'expectedRate' => '100.123456789012',
            ],
        ];
    }

    #[DataProvider('exceptionDataProvider')]
    public function testGetActualRateExceptions(?Throwable $exception, ?string $responseBody): void
    {
        if ($exception !== null) {
            $provider = $this->setUpProvider(null, '', false, false, $exception);
        } else {
            $responseBody = $responseBody ?? '{}';
            $shouldPut = !isset(json_decode($responseBody, true)['InvalidField']);
            $provider = $this->setUpProvider(null, $responseBody, true, $shouldPut);
        }

        $this->expectException(RateUnavailableException::class);

        $provider->getActualRate('USD', 'RUB');
    }

    public static function exceptionDataProvider(): array
    {
        return [
            'Request Failure' => [
                'exception' => new TransferException('Request failed'),
                'responseBody' => null,
            ],
            'Invalid Response Structure' => [
                'exception' => null,
                'responseBody' => json_encode(['InvalidField' => []]),
            ],
        ];
    }

    /* GetDailyJson */
    #[DataProvider('keysDataProvider')]
    public function testGetDailyJsonReturnsCachedData(array $valuteData): void
    {
        $cachedData = [$valuteData];

        $cacheMock = Mockery::mock(Repository::class);
        $cacheMock->shouldReceive('get')
            ->with(self::DAILY_CACHE_KEY)
            ->andReturn($cachedData);

        $providerMock = Mockery::mock(CbrXmlDailyRuRateProviderMock::class, [
            ['base_url' => self::BASE_URL],
            Mockery::mock(Client::class),
            $cacheMock,
            Mockery::mock(LoggerInterface::class),
        ])->makePartial();

        $providerMock->shouldReceive('getCache')
            ->andReturn($cacheMock);

        $result = $providerMock->callGetDailyJson();

        $this->assertEquals($cachedData, $result);
    }

    #[DataProvider('keysDataProvider')]
    public function testGetDailyJsonCacheIsEmpty(array $valuteData): void
    {
        $currencyCode = $valuteData['CharCode'];

        $apiResponse = ['Valute' => [$currencyCode => $valuteData]];

        $jsonApiResponse = json_encode($apiResponse);

        $clientMock = Mockery::mock(Client::class);

        if ($jsonApiResponse === false) {
            $jsonApiResponse = '';
        }

        $clientMock->shouldReceive('send')
            ->once()
            ->andReturn(new Response(200, [], $jsonApiResponse));

        $cacheMock = Mockery::mock(Repository::class);
        $cacheMock->shouldReceive('get')
            ->once()
            ->with(self::DAILY_CACHE_KEY)
            ->andReturn(null);

        $cacheMock->shouldReceive('put')
            ->once()
            ->with(self::DAILY_CACHE_KEY, $apiResponse, Mockery::type(Carbon::class))
            ->andReturn(true);

        $loggerMock = Mockery::mock(LoggerInterface::class);

        $providerMock = Mockery::mock(CbrXmlDailyRuRateProviderMock::class, [
            ['base_url' => self::BASE_URL],
            $clientMock,
            $cacheMock,
            $loggerMock,
        ])->makePartial();

        $result = $providerMock->callGetDailyJson();

        $this->assertEquals($apiResponse, $result);
    }

    #[DataProvider('keysDataProvider')]
    public function testGetDailyJsonCachesApiResponse(array $valuteData): void
    {
        $apiResponse = ['Valute' => [$valuteData]];
        $jsonApiResponse = json_encode($apiResponse);

        if ($jsonApiResponse === false) {
            $jsonApiResponse = '';
        }

        $clientMock = Mockery::mock(Client::class);
        $clientMock->shouldReceive('send')
            ->once()
            ->andReturn(new Response(200, [], $jsonApiResponse));

        $cacheMock = Mockery::mock(Repository::class);
        $cacheMock->shouldReceive('get')
            ->once()
            ->with(self::DAILY_CACHE_KEY)
            ->andReturn(null);

        $cacheMock->shouldReceive('put')
            ->once()
            ->with(self::DAILY_CACHE_KEY, $apiResponse, Mockery::type(Carbon::class))
            ->andReturn(true);

        $loggerMock = Mockery::mock(LoggerInterface::class);

        $providerMock = new CbrXmlDailyRuRateProviderMock(
            ['base_url' => self::BASE_URL],
            $clientMock,
            $cacheMock,
            $loggerMock,
        );

        $result = $providerMock->callGetDailyJson();

        $this->assertEquals($apiResponse, $result);

        $cacheMock->shouldHaveReceived('get')->with(self::DAILY_CACHE_KEY);
    }

    /* RequestDailyJson */
    #[DataProvider('keysDataProvider')]
    public function testRequestDailyJsonReturnsCorrectArray(array $valuteData): void
    {
        $apiResponse = ['Valute' => [$valuteData]];
        $jsonApiResponse = json_encode($apiResponse);

        if ($jsonApiResponse === false) {
            $jsonApiResponse = '';
        }

        $responseMock = new Response(200, [], $jsonApiResponse);

        $clientMock = Mockery::mock(Client::class);
        $clientMock->shouldReceive('send')
            ->once()
            ->andReturn($responseMock);

        $providerMock = Mockery::mock(CbrXmlDailyRuRateProviderMock::class, [
            ['base_url' => self::BASE_URL],
            $clientMock,
            Mockery::mock(Repository::class),
            Mockery::mock(LoggerInterface::class),
        ])->makePartial();

        $result = $providerMock->callRequestDailyJson();

        $expectedResult = json_decode($jsonApiResponse, true);

        $this->assertEquals($expectedResult, $result);
    }

    public function testRequestDailyJsonRequestFailure(): void
    {
        $clientMock = Mockery::mock(Client::class);
        $clientMock->shouldReceive('send')
            ->once()
            ->andThrow(new TransferException('Request failed'));

        $loggerMock = Mockery::mock(LoggerInterface::class);
        $loggerMock->shouldReceive('debug')
            ->once();

        $provider = Mockery::mock(CbrXmlDailyRuRateProviderMock::class, [
            ['base_url' => self::BASE_URL],
            $clientMock,
            Mockery::mock(Repository::class),
            $loggerMock,
        ])->makePartial();

        $this->expectException(TransferException::class);
        $provider->callRequestDailyJson();
    }

    public function testRequestDailyJsonResponseInvalid(): void
    {
        $apiResponse = ['InvalidField' => []];
        $jsonApiResponse = json_encode($apiResponse);

        if ($jsonApiResponse === false) {
            $jsonApiResponse = '';
        }

        $responseMock = new Response(200, [], $jsonApiResponse);

        $clientMock = Mockery::mock(Client::class);
        $clientMock->shouldReceive('send')
            ->once()
            ->andReturn($responseMock);

        $loggerMock = Mockery::mock(LoggerInterface::class);
        $loggerMock->shouldReceive('debug')
            ->once();

        $provider = Mockery::mock(CbrXmlDailyRuRateProviderMock::class, [
            ['base_url' => self::BASE_URL],
            $clientMock,
            Mockery::mock(Repository::class),
            $loggerMock,
        ])->makePartial();

        $this->expectException(UnexpectedResponseException::class);
        $provider->callRequestDailyJson();
    }

    protected function setUpProvider(
        ?array $cacheResponse,
        string $apiResponse = '',
        bool $shouldCallApi = false,
        bool $shouldPut = true,
        ?Throwable $exception = null,
    ): CbrXmlDailyRuRateProviderMock {
        $mockClient = Mockery::mock(Client::class);

        if ($exception !== null) {
            $mockClient->shouldReceive('send')
                ->once()
                ->andThrow($exception instanceof Exception ? $exception : new Exception($exception->getMessage()));
        } elseif ($shouldCallApi) {
            $mockResponse = new Response(200, [], $apiResponse);
            $mockClient->shouldReceive('send')
                ->once()
                ->andReturn($mockResponse);
        } else {
            $mockClient->shouldReceive('send')
                ->never();
        }

        $mockCache = Mockery::mock(Repository::class);
        $mockCache->shouldReceive('get')
            ->with(self::DAILY_CACHE_KEY)
            ->andReturn($cacheResponse);

        if ($shouldCallApi && $shouldPut) {
            $mockCache->shouldReceive('put')
                ->once()
                ->with(self::DAILY_CACHE_KEY, json_decode($apiResponse, true), Mockery::type(Carbon::class))
                ->andReturn(true);
        } else {
            $mockCache->shouldReceive('put')
                ->never();
        }

        $mockLogger = Mockery::mock(LoggerInterface::class);

        return new CbrXmlDailyRuRateProviderMock(
            ['base_url' => self::BASE_URL],
            $mockClient,
            $mockCache,
            $mockLogger,
        );
    }
}
