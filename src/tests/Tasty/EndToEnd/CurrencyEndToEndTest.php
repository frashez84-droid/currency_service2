<?php

declare(strict_types=1);

namespace Tests\Tasty\EndToEnd;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Testing\TestResponse;
use JsonException;
use Laravel\Prompts\Prompt;
use Tasty\Core\Entities\RateEntity;
use Tasty\Domains\Currencies\Commands\SetStaticRateCommand;
use Tasty\Domains\Currencies\Services\ActualRateService;
use Tasty\Domains\Currencies\Services\RateProviders\AlphaVantageRapidApiRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\CbrXmlDailyRuRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\CoinlayerRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\CurrateRuRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\ExchangeratesapiIoRateProvider;
use Throwable;

class CurrencyEndToEndTest extends EndToEndTastyTestCase
{
    use RefreshDatabase;

    /**
     * Тестовый курс валюты.
     *
     * @var string
     */
    protected string $testRate = '100.00';

    /**
     * Мокированный клиент Guzzle.
     *
     * @var GuzzleClient
     */
    protected GuzzleClient $mockClient;

    /**
     * Тестирует полный цикл работы с валютой.
     *
     * @return void
     * @throws Throwable
     */
    public function testCurrencyEndToEndFlow(): void
    {
        // 1. Создаём валюты RUB и USD
        $this->createCurrency('RUB');
        $this->createCurrency('USD');

        // 2. Получаем курс между USD и RUB и проверяем его
        $response = $this->getRate('USD', 'RUB');

        $rateEntity = new RateEntity('USD', 'RUB', $this->testRate);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'currencyFromCode' => $rateEntity->currencyFromCode,
                'currencyToCode' => $rateEntity->currencyToCode,
                'rate' => $rateEntity->getRate(),
            ]);
        $this->assertDatabaseHas('pairs', [
            'currency_from_code' => $rateEntity->currencyFromCode,
            'currency_to_code' => $rateEntity->currencyToCode,
            'rate' => $rateEntity->getRate(),
        ]);

        // 3. Получаем список валют и проверяем наличие RUB и USD
        $response = $this->get('/api/v1/currencies');

        $response->assertStatus(200);
        $response->assertJsonFragment(['code' => 'RUB', 'type' => 'fiat', 'active' => true]);
        $response->assertJsonFragment(['code' => 'USD', 'type' => 'fiat', 'active' => true]);

        // 4. Деактивируем валюту USD и проверяем, что курс недоступен
        $this->deactivateCurrency('USD');
        $response = $this->getRate('USD', 'RUB');

        $response->assertStatus(404)
            ->assertJsonFragment(['error' => 'Rate unavailable']);

        // 5. Реактивируем валюту USD, изменяем курс и проверяем обновлённый курс
        Cache::flush();

        $newRate = '150.00';
        $this->mockExternalApisWithRate($newRate);

        $this->app->instance(ClientInterface::class, $this->mockClient);
        $this->forgetAllRateProviders();
        $this->app->forgetInstance(ActualRateService::class);
        $this->app->make(ActualRateService::class);

        $this->activateCurrency('USD');

        $response = $this->getRate('USD', 'RUB');
        $response->assertStatus(200)
            ->assertSee($newRate);
        $this->assertDatabaseHas('pairs', [
            'currency_from_code' => 'USD',
            'currency_to_code' => 'RUB',
            'rate' => $newRate,
        ]);

        // 6. Деактивируем валюту USD перед удалением
        $this->deactivateCurrency('USD');

        // 7. Удаляем валюту USD и проверяем, что она помечена как удалённая
        $this->deleteCurrency('USD');
        $this->assertSoftDeleted('currencies', [
            'code' => 'USD',
        ]);

        // 8. Проверяем, что курс недоступен после удаления
        $response = $this->getRate('USD', 'RUB');
        $response->assertStatus(404)
            ->assertJsonFragment(['error' => 'Rate unavailable']);

        // 9. Восстанавливаем валюту USD и проверяем, что она активна
        $this->restoreCurrency('USD');
        $this->activateCurrency('USD');
        $this->assertDatabaseHas('currencies', [
            'code' => 'USD',
            'active' => true,
            'deleted_at' => null,
        ]);

        // 10. Получаем курс между USD и RUB и проверяем его
        $response = $this->getRate('USD', 'RUB');
        $response->assertStatus(200)
            ->assertSee($newRate);
        $this->assertDatabaseHas('pairs', [
            'currency_from_code' => 'USD',
            'currency_to_code' => 'RUB',
            'rate' => $newRate,
        ]);

        // 11. Устанавливаем статический курс между USD и RUB
        $staticRate = '90.00';
        $this->setStaticRate('USD', 'RUB', $staticRate);

        // 12. Деактивируем валюту RUB и проверяем, что курс недоступен
        $this->deactivateCurrency('RUB');
        $response = $this->getRate('USD', 'RUB');
        $response->assertStatus(404)
            ->assertJsonFragment(['error' => 'Rate unavailable']);

        // 13. Реактивируем валюту RUB, проверяем что курс взялся статический
        $this->activateCurrency('RUB');

        $response = $this->getRate('USD', 'RUB');
        $response->assertStatus(200)
            ->assertSee($staticRate);
        $this->assertDatabaseHas('pairs', [
            'currency_from_code' => 'USD',
            'currency_to_code' => 'RUB',
            'rate' => $staticRate,
        ]);

        // 14. Очищаем статический курс и убеждаемся что применился динамический курс
        $this->setStaticRate('USD', 'RUB', '');

        $this->deactivateCurrency('RUB');
        $this->activateCurrency('RUB');

        $response = $this->getRate('USD', 'RUB');
        $response->assertStatus(200)
            ->assertSee($newRate);
        $this->assertDatabaseHas('pairs', [
            'currency_from_code' => 'USD',
            'currency_to_code' => 'RUB',
            'rate' => $newRate,
        ]);
    }

    /**
     * Настройка перед каждым тестом.
     *
     * @return void
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        /** @phpstan-ignore-next-line */
        $this->artisan('migrate')->assertSuccessful();

        config()->set('cache.default', 'array');

        Cache::flush();

        $this->mockExternalApisWithRate($this->testRate);

        $this->app->instance(ClientInterface::class, $this->mockClient);

        Prompt::fallbackWhen(true);
    }

    /**
     * Вспомогательный метод для создания валюты.
     *
     * @param string $code
     * @param string $type
     * @return void
     * @throws Throwable
     */
    protected function createCurrency(string $code, string $type = 'fiat'): void
    {
        //Log::info("Создание валюты: {$code}, Тип: {$type}");

        try {
            /** @phpstan-ignore-next-line */
            $this->artisan('app:create-currency')
                ->expectsQuestion('Select the currency type', $type)
                ->expectsQuestion('Enter the currency code', $code)
                ->assertSuccessful();
        } catch (Throwable $e) {
            throw $e;
        }

        $this->assertDatabaseHas('currencies', [
            'code' => $code,
            'type' => $type,
        ]);
    }

    /**
     * Вспомогательный метод для деактивации валюты.
     *
     * @param string $code
     * @return void
     */
    protected function deactivateCurrency(string $code): void
    {
        /** @phpstan-ignore-next-line */
        $this->artisan('app:deactivate-currency', ['code' => $code])->assertSuccessful();

        $this->assertDatabaseHas('currencies', [
            'code' => $code,
            'active' => false,
        ]);
    }

    /**
     * Вспомогательный метод для активации валюты.
     *
     * @param string $code
     * @return void
     */
    protected function activateCurrency(string $code): void
    {
        /** @phpstan-ignore-next-line */
        $this->artisan('app:activate-currency', ['code' => $code])->assertSuccessful();

        $this->assertDatabaseHas('currencies', [
            'code' => $code,
            'active' => true,
        ]);
    }

    /**
     * Вспомогательный метод для удаления валюты.
     *
     * @param string $code
     * @return void
     */
    protected function deleteCurrency(string $code): void
    {
        /** @phpstan-ignore-next-line */
        $this->artisan('app:delete-currency', ['code' => $code])->assertSuccessful();

        $this->assertSoftDeleted('currencies', [
            'code' => $code,
        ]);
    }

    /**
     * Вспомогательный метод для восстановления валюты.
     *
     * @param string $code
     * @return void
     */
    protected function restoreCurrency(string $code): void
    {
        /** @phpstan-ignore-next-line */
        $this->artisan('app:restore-currency', ['code' => $code])->assertSuccessful();

        $this->assertDatabaseHas('currencies', [
            'code' => $code,
            'deleted_at' => null,
        ]);
    }

    /**
     * Вспомогательный метод для получения курса через API.
     *
     * @param string $from
     * @param string $to
     * @return TestResponse
     */
    protected function getRate(string $from, string $to): TestResponse
    {
        //Log::info('CurrencyEndToEndTest getRate');
        return $this->get("/api/v1/rate?currency_from_code={$from}&currency_to_code={$to}");
    }

    /**
     * Мокаем внешние API с заданным курсом.
     *
     * @param string $rate
     * @return void
     * @throws JsonException
     */
    protected function mockExternalApisWithRate(string $rate): void
    {
        try {
            $mockResponses = [
                // 1. AlphaVantageRapidApiRateProvider
                new Response(200, [], json_encode([
                    'Realtime Currency Exchange Rate' => [
                        '5. Exchange Rate' => $rate,
                    ],
                ], JSON_THROW_ON_ERROR)),

                // 2. ExchangeratesapiIoRateProvider
                new Response(200, [], json_encode([
                    'rates' => [
                        'RUB' => $rate,
                    ],
                    'base' => 'RUB',
                    'date' => '2024-09-24',
                ], JSON_THROW_ON_ERROR)),

                // 3. CurrateRuRateProvider
                new Response(200, [], json_encode([
                    'rate' => $rate,
                ], JSON_THROW_ON_ERROR)),

                // 4. CoinlayerRateProvider
                new Response(200, [], json_encode([
                    'success' => true,
                    'rates' => [
                        'RUB' => $rate,
                    ],
                ], JSON_THROW_ON_ERROR)),

                // 5. CbrXmlDailyRuRateProvider
                new Response(200, [], json_encode([
                    'Valute' => [
                        'USD' => [
                            'Value' => $rate,
                        ],
                    ],
                    'Date' => '2024-09-24T11:30:00+03:00',
                ], JSON_THROW_ON_ERROR)),
            ];
        } catch (JsonException $e) {
            throw $e;
        }

        $mock = new MockHandler($mockResponses);

        $handlerStack = HandlerStack::create($mock);
        $this->mockClient = new GuzzleClient(['handler' => $handlerStack]);

        $this->app->instance(ClientInterface::class, $this->mockClient);
    }

    /**
     * Забудьте инстансы всех провайдеров курсов валют.
     *
     * @return void
     */
    protected function forgetAllRateProviders(): void
    {
        $providers = [
            AlphaVantageRapidApiRateProvider::class,
            ExchangeratesapiIoRateProvider::class,
            CurrateRuRateProvider::class,
            CoinlayerRateProvider::class,
            CbrXmlDailyRuRateProvider::class,
        ];

        foreach ($providers as $providerClass) {
            $this->app->forgetInstance($providerClass);
        }
    }

    protected function setStaticRate(string $currencyFromCode, string $currencyToCode, string $rate): void
    {
        /** @phpstan-ignore-next-line */
        $this->artisan(SetStaticRateCommand::class)
            ->expectsQuestion('Select the currency code from', $currencyFromCode)
            ->expectsQuestion('Select the currency code to', $currencyToCode)
            ->expectsQuestion('Enter the currency rate', $rate)
            ->expectsOutput("The currency rate is set")
            ->assertSuccessful();

        if ($rate === '') {
            $rateInDB = null;
        } else {
            $rateInDB = $rate;
        }

        $this->assertDatabaseHas('static_pairs', [
            'currency_from_code' => $currencyFromCode,
            'currency_to_code' => $currencyToCode,
            'rate' => $rateInDB,
        ]);
    }
}
