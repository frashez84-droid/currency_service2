<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Services\RateProviders;

use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use JsonException;
use RuntimeException;
use Tasty\Core\Services\MathService;
use Tasty\Domains\Currencies\Exceptions\RateUnavailableException;
use Tasty\Domains\Currencies\Exceptions\UnexpectedResponseException;
use Tasty\Domains\Currencies\Interfaces\RateProviderSupportFiatTypeInterface;
use Throwable;

/**
 * @see https://www.cbr-xml-daily.ru
 *
 * @property array{
 *     base_url: string,
 * } $config
 */
class CbrXmlDailyRuRateProvider extends AbstractRateProvider implements
    ActualRateProviderContract,
    RateProviderSupportFiatTypeInterface
{
    public const TARGET_CURRENCY_CODE = 'RUB';

    protected const TIMEZONE = 'Europe/Moscow';

    /**
     * @throws RateUnavailableException
     */
    public function getActualRate(string $currencyFromCode, string $currencyToCode): string
    {
        if ($currencyToCode !== self::TARGET_CURRENCY_CODE) {
            throw new RateUnavailableException(
                'Only ' . self::TARGET_CURRENCY_CODE . ' is supported as a target currency',
            );
        }

        try {
            $responseData = $this->getDailyJson();
        } catch (Throwable $exception) {
            throw new RateUnavailableException(
                message: $exception->getMessage(),
                previous: $exception,
            );
        }

        try {
            $value = $this->getNumberFromResponseData($responseData, "Valute.$currencyFromCode.Value");
            $nominal = $this->getNumberFromResponseData($responseData, "Valute.$currencyFromCode.Nominal");

            return MathService::div($value, $nominal);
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
    protected function getDailyJson(): array
    {
        $cacheKey = 'cbr_xml_daily_ru_daily_json';

        $cachedData = $this->cache->get($cacheKey);

        if ($cachedData !== null) {
            return $cachedData;
        }

        $responseData = $this->requestDailyJson();

        $this->cache->put(
            key: $cacheKey,
            value: $responseData,
            // @see http://www.cbr.ru/Reception/TopicalMessage/Page/2656
            ttl: Date::today(self::TIMEZONE)->endOfDay(),
        );

        return $responseData;
    }

    /**
     * @see https://www.cbr-xml-daily.ru/#xml
     *
     * @throws TransferException
     * @throws JsonException
     * @throws UnexpectedResponseException
     */
    protected function requestDailyJson(): array
    {
        $request = new Request(
            method: 'GET',
            uri: Str::finish($this->config['base_url'], '/') . 'daily_json.js',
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

            if (empty($responseData['Valute']) || ! is_array($responseData['Valute'])) {
                throw new UnexpectedResponseException('Valute array not found');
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

    /**
     * @throws RuntimeException
     */
    protected function getNumberFromResponseData(array $responseData, string $key): string
    {
        $value = Arr::get($responseData, $key);

        if ($value === null) {
            throw new RuntimeException('Value not found');
        }

        if (! is_numeric($value)) {
            throw new RuntimeException('Value is not a number');
        }

        return (string) $value;
    }
}
