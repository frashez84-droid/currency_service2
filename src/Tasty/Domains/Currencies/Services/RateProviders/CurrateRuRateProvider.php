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
 * @see https://currate.ru/
 *
 * @property array{
 *     base_url: string,
 *     api_key: string,
 *     cache_ttl: int,
 * } $config
 */
class CurrateRuRateProvider extends AbstractRateProvider implements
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
            $responseData = $this->getRates(pairs: $currencyFromCode . $currencyToCode);
        } catch (Throwable $exception) {
            throw new RateUnavailableException(
                message: $exception->getMessage(),
                previous: $exception,
            );
        }

        try {
            $rate = $responseData['data'][$currencyFromCode . $currencyToCode] ?? null;

            if (! is_numeric($rate)) {
                throw new RuntimeException('Rate not found');
            }

            return (string) $rate;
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
    protected function getRates(string $pairs): array
    {
        $cacheKey = "currate_ru_rates:$pairs";

        $cachedData = $this->cache->get($cacheKey);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $responseData = $this->requestRates($pairs);

        $this->cache->put(
            key: $cacheKey,
            value: $responseData,
            ttl: $this->config['cache_ttl'],
        );

        return $responseData;
    }

    /**
     * @see https://currate.ru/#rate
     *
     * @throws TransferException
     * @throws JsonException
     * @throws UnexpectedResponseException
     */
    protected function requestRates(string $pairs): array
    {
        $request = new Request(
            method: 'GET',
            uri: Str::finish($this->config['base_url'], '/') . '?' . http_build_query([
                'get' => 'rates',
                'pairs' => $pairs,
                'key' => $this->config['api_key'],
            ]),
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

            if (($responseData['status'] ?? null) !== 200) {
                throw new UnexpectedResponseException('Status is not 200');
            }

            if (empty($responseData['data']) || ! is_array($responseData['data'])) {
                throw new UnexpectedResponseException('Data not found');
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
