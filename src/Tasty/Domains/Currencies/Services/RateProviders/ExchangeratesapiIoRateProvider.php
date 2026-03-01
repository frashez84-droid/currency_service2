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
 * @see https://exchangeratesapi.io
 *
 * @property array{
 *     base_url: string,
 *     api_key: string,
 * } $config
 */
class ExchangeratesapiIoRateProvider extends AbstractRateProvider implements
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
            $responseData = $this->getLatest(base: $currencyToCode);
        } catch (Throwable $exception) {
            throw new RateUnavailableException(
                message: $exception->getMessage(),
                previous: $exception,
            );
        }

        try {
            $rate = $responseData['rates'][$currencyFromCode] ?? null;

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
    protected function getLatest(string $base): array
    {
        $cacheKey = "exchangeratesapi_io_latest:$base";

        $cachedData = $this->cache->get($cacheKey);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $responseData = $this->requestLatest($base);

        $this->cache->put(
            key: $cacheKey,
            value: $responseData,
            // @see https://exchangeratesapi.io/faq/
            ttl: 60,
        );

        return $responseData;
    }

    /**
     * @see https://exchangeratesapi.io/documentation/#latestrates
     *
     * @throws TransferException
     * @throws JsonException
     * @throws UnexpectedResponseException
     */
    protected function requestLatest(string $base): array
    {
        $request = new Request(
            method: 'GET',
            uri: Str::finish($this->config['base_url'], '/') . 'latest?' . http_build_query([
                'base' => $base,
                'access_key' => $this->config['api_key'],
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

            if (($responseData['success'] ?? null) !== true) {
                throw new UnexpectedResponseException('Success is not true');
            }

            if (empty($responseData['rates']) || ! is_array($responseData['rates'])) {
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
