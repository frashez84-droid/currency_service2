<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Services\RateProviders;

use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Str;
use JsonException;
use RuntimeException;
use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;
use Tasty\Domains\Currencies\Exceptions\UnexpectedResponseException;
use Tasty\Domains\Currencies\Interfaces\RateProviderSupportCryptoTypeInterface;
use Tasty\Domains\Currencies\Interfaces\RateProviderSupportFiatTypeInterface;
use Throwable;

/**
 * @see https://rapidapi.com/alphavantage/api/alpha-vantage
 *
 * @property array{
 *     base_url: string,
 *     api_host: string,
 *     api_key: string,
 *     cache_ttl: int,
 * } $config
 */
class AlphaVantageRapidApiRateProvider extends AbstractRateProvider implements
    ActualRateProviderContract,
    RateProviderSupportCryptoTypeInterface,
    RateProviderSupportFiatTypeInterface
{
    /**
     * @throws RateUnavailableException
     */
    public function getActualRate(string $currencyFromCode, string $currencyToCode): string
    {
        try {
            $responseData = $this->getCurrencyExchangeRate(
                fromCurrency: $currencyFromCode,
                toCurrency: $currencyToCode,
            );
        } catch (Throwable $exception) {
            throw new RateUnavailableException(
                message: $exception->getMessage(),
                previous: $exception,
            );
        }

        try {
            $rate = $responseData['Realtime Currency Exchange Rate']['5. Exchange Rate'] ?? null;

            if (!is_numeric($rate)) {
                throw new RuntimeException('Rate not found');
            }

            return (string)$rate;
        } catch (Throwable $exception) {
            $this->logger->debug(self::class . '::' . __METHOD__, [
                'exception' => $exception,
                'responseData' => $responseData,
            ]);

            throw new RateUnavailableException(
                message: $exception->getMessage(),
                previous: $exception,
            );
        }
    }

    /**
     * @throws TransferException
     * @throws JsonException
     * @throws UnexpectedResponseException
     */
    protected function getCurrencyExchangeRate(string $fromCurrency, string $toCurrency): array
    {
        $cacheKey = "alpha_vantage_rapid_api_currency_exchange_rate:$fromCurrency-$toCurrency";

        $cachedData = $this->cache->get($cacheKey);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $responseData = $this->requestCurrencyExchangeRate($fromCurrency, $toCurrency);

        $this->cache->put(
            key: $cacheKey,
            value: $responseData,
            ttl: $this->config['cache_ttl'],
        );

        return $responseData;
    }

    /**
     * @see https://rapidapi.com/alphavantage/api/alpha-vantage/playground/apiendpoint_3a360da0-5746-47c7-abfd-3fb595035efb
     * @see https://www.alphavantage.co/documentation/#crypto-exchange
     *
     * @throws TransferException
     * @throws JsonException
     * @throws UnexpectedResponseException
     */
    protected function requestCurrencyExchangeRate(string $fromCurrency, string $toCurrency): array
    {
        $request = new Request(
            method: 'GET',
            uri: Str::finish($this->config['base_url'], '/') . 'query?' . http_build_query([
                'function' => 'CURRENCY_EXCHANGE_RATE',
                'from_currency' => $fromCurrency,
                'to_currency' => $toCurrency,
            ]),
            headers: [
                'x-rapidapi-host' => $this->config['api_host'],
                'x-rapidapi-key' => $this->config['api_key'],
            ],
        );

        try {
            $response = $this->client->send($request);
        } catch (Throwable $exception) {
            $this->logger->debug(self::class . '::' . __METHOD__, [
                'exception' => $exception,
                'request' => [
                    'url' => $request->getUri(),
                    'headers' => $request->getHeaders(),
                ],
            ]);

            throw $exception;
        }

        try {
            $responseData = json_decode(
                json: $response->getBody()->getContents(),
                associative: true,
                flags: JSON_THROW_ON_ERROR,
            );

            if (($responseData['Error Message'] ?? null) !== null) {
                throw new UnexpectedResponseException($responseData['Error Message']);
            }

            if (
                empty($responseData['Realtime Currency Exchange Rate'])
                || !is_array($responseData['Realtime Currency Exchange Rate'])
            ) {
                throw new UnexpectedResponseException('Rates not found');
            }
        } catch (Throwable $exception) {
            $this->logger->debug(self::class . '::' . __METHOD__, [
                'exception' => $exception,
                'request' => [
                    'url' => $request->getUri(),
                    'headers' => $request->getHeaders(),
                ],
                'response' => [
                    'status' => $response->getStatusCode(),
                    'headers' => $response->getHeaders(),
                    'body' => $response->getBody()->getContents(),
                ],
            ]);

            throw $exception;
        }

        return $responseData;
    }
}
