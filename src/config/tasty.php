<?php

declare(strict_types=1);

use Tasty\Domains\Currencies\Services\RateProviders\AlphaVantageRapidApiRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\CbrXmlDailyRuRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\CoinlayerRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\CurrateRuRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\ExchangeratesapiIoRateProvider;
use Tasty\Domains\Currencies\Services\RateProviders\StaticRateProvider;

return [
    'currencies' => [
        'fiat' => [
            'precision' => [
                'external' => 2,
                'internal' => 2,
            ],
            'min_length' => 3,
        ],
        'crypto' => [
            'precision' => [
                'external' => 8,
                'internal' => 12,
            ],
            'min_length' => 3,
        ],
        'virtual' => [
            'precision' => [
                'external' => 0,
                'internal' => 2,
            ],
            'min_length' => 5,
        ],
    ],

    'pairs' => [
        'rates' => [
            // Частота обновления курсов в секундах
            'update_frequency' => (int) env('PAIRS_RATES_UPDATE_FREQUENCY', 3600),

            'is_infinite_execution' => true,
        ],
    ],

    // Активные провайдеры текущих курсов валют в порядке приоритета
    'actual_rate_providers' => [
        StaticRateProvider::class,
        AlphaVantageRapidApiRateProvider::class,
        ExchangeratesapiIoRateProvider::class,
        CurrateRuRateProvider::class,
        CoinlayerRateProvider::class,
        CbrXmlDailyRuRateProvider::class,
    ],

    // Настройки провайдеров курсов валют
    'rate_providers' => [

        'alpha_vantage_rapid_api' => [
            'base_url' => env('ALPHA_VANTAGE_RAPID_API_BASE_URL', 'https://alpha-vantage.p.rapidapi.com'),
            'api_host' => env('ALPHA_VANTAGE_RAPID_API_API_HOST', 'alpha-vantage.p.rapidapi.com'),
            'api_key' => env('ALPHA_VANTAGE_RAPID_API_API_KEY'),
            'cache_ttl' => 60,
        ],

        'cbr_xml_daily_ru' => [
            'base_url' => env('CBR_XML_DAILY_RU_BASE_URL', 'https://www.cbr-xml-daily.ru'),
        ],

        'coinlayer' => [
            'base_url' => env('COINLAYER_BASE_URL', 'http://api.coinlayer.com'),
            'api_key' => env('COINLAYER_API_KEY'),
        ],

        'currate_ru' => [
            'base_url' => env('CURRATE_RU_BASE_URL', 'https://currate.ru/api'),
            'api_key' => env('CURRATE_RU_API_KEY'),
            'cache_ttl' => 60,
        ],

        'exchangeratesapi_io' => [
            'base_url' => env('EXCHANGERATESAPI_IO_BASE_URL', 'http://api.exchangeratesapi.io/v1'),
            'api_key' => env('EXCHANGERATESAPI_IO_API_KEY'),
        ],

    ],
];
