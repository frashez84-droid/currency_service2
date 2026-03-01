<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Providers;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use Illuminate\Cache\Repository;
use Illuminate\Support\ServiceProvider;
use Psr\Log\LoggerInterface;
use Tasty\Domains\Currencies\Commands\ActivateCurrencyCommand;
use Tasty\Domains\Currencies\Commands\CreateCurrencyCommand;
use Tasty\Domains\Currencies\Commands\DeactivateCurrencyCommand;
use Tasty\Domains\Currencies\Commands\DeleteCurrencyCommand;
use Tasty\Domains\Currencies\Commands\RestoreCurrencyCommand;
use Tasty\Domains\Currencies\Commands\SetStaticRateCommand;
use Tasty\Domains\Currencies\Commands\UpdateActivePairsRateCommand;
use Tasty\Domains\Currencies\Services\ActualRateService;
use Tasty\Domains\Currencies\Services\RateProviders\AlphaVantageRapidApiRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\CbrXmlDailyRuRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\CoinlayerRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\CurrateRuRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\ExchangeratesapiIoRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\StaticRateProvider;

class CurrencyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(EventServiceProvider::class);

        $this->registerRateProviders();

        $this->app->bind(
            ClientInterface::class,
            fn () => new Client(),
        );

        $this->app->singleton(
            ActualRateService::class,
            fn () => new ActualRateService(
                providerClasses: config('tasty.actual_rate_providers'),
            ),
        );
    }

    public function boot(): void
    {
        $this->commands([
            ActivateCurrencyCommand::class,
            CreateCurrencyCommand::class,
            DeactivateCurrencyCommand::class,
            DeleteCurrencyCommand::class,
            RestoreCurrencyCommand::class,
            UpdateActivePairsRateCommand::class,
            SetStaticRateCommand::class,
        ]);
    }

    protected function registerRateProviders(): void
    {
        $this->app->singleton(
            CbrXmlDailyRuRateProvider::class,
            fn () => new CbrXmlDailyRuRateProvider(
                config: config('tasty.rate_providers.cbr_xml_daily_ru'),
                client: resolve(ClientInterface::class),
                cache: resolve(Repository::class),
                logger: resolve(LoggerInterface::class),
            ),
        );

        $this->app->singleton(
            CurrateRuRateProvider::class,
            fn () => new CurrateRuRateProvider(
                config: config('tasty.rate_providers.currate_ru'),
                client: resolve(ClientInterface::class),
                cache: resolve(Repository::class),
                logger: resolve(LoggerInterface::class),
            ),
        );

        $this->app->singleton(
            CoinlayerRateProvider::class,
            fn () => new CoinlayerRateProvider(
                config: config('tasty.rate_providers.coinlayer'),
                client: resolve(ClientInterface::class),
                cache: resolve(Repository::class),
                logger: resolve(LoggerInterface::class),
            ),
        );

        $this->app->singleton(
            ExchangeratesapiIoRateProvider::class,
            fn () => new ExchangeratesapiIoRateProvider(
                config: config('tasty.rate_providers.exchangeratesapi_io'),
                client: resolve(ClientInterface::class),
                cache: resolve(Repository::class),
                logger: resolve(LoggerInterface::class),
            ),
        );

        $this->app->singleton(
            AlphaVantageRapidApiRateProvider::class,
            fn () => new AlphaVantageRapidApiRateProvider(
                config: config('tasty.rate_providers.alpha_vantage_rapid_api'),
                client: resolve(ClientInterface::class),
                cache: resolve(Repository::class),
                logger: resolve(LoggerInterface::class),
            ),
        );

        $this->app->singleton(
            StaticRateProvider::class,
            fn () => new StaticRateProvider(
                config: [],
                client: resolve(ClientInterface::class),
                cache: resolve(Repository::class),
                logger: resolve(LoggerInterface::class),
            ),
        );
    }
}
