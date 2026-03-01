<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Controllers;

use Exception;
use Mockery;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\HttpFoundation\Response;
use Tasty\Core\Entities\RateEntity;
use Tasty\Core\Exceptions\EntityValidationException;
use Tasty\Core\Exceptions\RateException;
use Tasty\Domains\Currencies\Actions\GetCurrenciesAction;
use Tasty\Domains\Currencies\Actions\GetSavedRateAction;
use Tasty\Domains\Currencies\DataTransferObjects\CurrencyData;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotActiveException;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\PairNotFoundException;
use Tasty\Domains\Currencies\Exceptions\RateNullException;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Factories\CurrencyEntityFactory;
use Tasty\Domains\Currencies\Http\Controllers\ApiController;
use Tasty\Domains\Currencies\Http\Requests\RateRequest;
use Tests\Tasty\Unit\UnitTastyTestCase;

class ApiControllerTest extends UnitTastyTestCase
{
    public static function getCurrenciesSuccessfulDataProvider(): array
    {
        return [
            'One' => [
                'getCurrencyData' => function () {
                    $currencyEntity = (new CurrencyEntityFactory())->make();

                    return [new CurrencyData(
                        code: $currencyEntity->code,
                        type: $currencyEntity->type->value,
                        active: $currencyEntity->active,
                    )];
                },
            ],
            'Many' => [
                'getCurrencyData' => function () {
                    $countCurrencies = 4;
                    $currencyData = [];

                    for ($i = 0; $i < $countCurrencies; $i++) {
                        $currencyEntity = (new CurrencyEntityFactory())->make();
                        $currencyData[] = new CurrencyData(
                            code: $currencyEntity->code,
                            type: $currencyEntity->type->value,
                            active: $currencyEntity->active,
                        );
                    }

                    return $currencyData;
                },
            ],
            'Empty' => [
                'getCurrencyData' => fn () => [],
            ],
        ];
    }

    #[DataProvider('getCurrenciesSuccessfulDataProvider')]
    public function testGetCurrenciesSuccessful(callable $getCurrencyData): void
    {
        $currencyData = $getCurrencyData();

        $actionMock = Mockery::mock(GetCurrenciesAction::class);

        $actionMock->shouldReceive('execute')
            ->andReturn($currencyData)
            ->once();

        $expectedResponse = json_encode($currencyData);

        $apiController = resolve(ApiController::class);
        $response = $apiController->getCurrencies($actionMock);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public static function getCurrenciesFailDataProvider(): array
    {
        $errorMessage = 'test error';

        return [
            'RepositoryException' => [
                'getException' => fn () => new RepositoryException($errorMessage),
                'responseContent' => ['error' => $errorMessage],
                'responseCode' => Response::HTTP_INTERNAL_SERVER_ERROR,
            ],
            'Exception' => [
                'getException' => fn () => new Exception($errorMessage),
                'responseContent' => ['error' => $errorMessage],
                'responseCode' => Response::HTTP_INTERNAL_SERVER_ERROR,
            ],
        ];
    }

    #[DataProvider('getCurrenciesFailDataProvider')]
    public function testGetCurrenciesFail(callable $getException, array $responseContent, int $responseCode): void
    {
        $exception = $getException();

        $actionMock = Mockery::mock(GetCurrenciesAction::class);

        $actionMock->shouldReceive('execute')
            ->andThrow($exception)
            ->once();

        $expectedResponse = json_encode($responseContent);
        $apiController = resolve(ApiController::class);
        $response = $apiController->getCurrencies($actionMock);

        $this->assertEquals($responseCode, $response->getStatusCode());
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public static function getRateSuccessfulDataProvider(): array
    {
        return [
            'Simple' => [
                'currencyFromCode' => fake()->currencyCode(),
                'currencyToCode' => fake()->currencyCode(),
                'rate' => '91.75',
            ],
        ];
    }

    /**
     * @throws EntityValidationException
     * @throws RateException
     */
    #[DataProvider('getRateSuccessfulDataProvider')]
    public function testGetRateSuccessful(string $currencyFromCode, string $currencyToCode, string $rate): void
    {
        $actionMock = Mockery::mock(GetSavedRateAction::class);
        $requestMock = Mockery::mock(RateRequest::class);

        $rateEntity = new RateEntity($currencyFromCode, $currencyToCode, $rate, null, null);

        $requestMock->shouldReceive('input')
            ->withArgs(['currency_from_code'])
            ->andReturn($currencyFromCode)
            ->once();

        $requestMock->shouldReceive('input')
            ->withArgs(['currency_to_code'])
            ->andReturn($currencyToCode)
            ->once();

        $actionMock->shouldReceive('execute')
            ->withArgs([$currencyFromCode, $currencyToCode])
            ->andReturn($rateEntity)
            ->once();

        $expectedResponse = json_encode($rateEntity);

        $apiController = resolve(ApiController::class);
        $response = $apiController->getRate($requestMock, $actionMock);

        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public static function getRateFailDataProvider(): array
    {
        $errorMessage = 'test error';

        return [
            'RateNullException' => [
                'getException' => fn () => new RateNullException(),
                'responseContent' => ['error' => 'Rate unavailable'],
                'responseCode' => Response::HTTP_NOT_FOUND,
            ],
            'CurrencyNotFoundException' => [
                'getException' => fn () => new CurrencyNotFoundException(),
                'responseContent' => ['error' => 'Rate unavailable'],
                'responseCode' => Response::HTTP_NOT_FOUND,
            ],
            'CurrencyNotActiveException' => [
                'getException' => fn () => new CurrencyNotActiveException(),
                'responseContent' => ['error' => 'Rate unavailable'],
                'responseCode' => Response::HTTP_NOT_FOUND,
            ],
            'PairNotFoundException' => [
                'getException' => fn () => new PairNotFoundException(),
                'responseContent' => ['error' => 'Rate unavailable'],
                'responseCode' => Response::HTTP_NOT_FOUND,
            ],
            'Exception' => [
                'getException' => fn () => new Exception($errorMessage),
                'responseContent' => ['error' => $errorMessage],
                'responseCode' => Response::HTTP_INTERNAL_SERVER_ERROR,
            ],
        ];
    }

    #[DataProvider('getRateFailDataProvider')]
    public function testGetRateFail(callable $getException, array $responseContent, int $responseCode): void
    {
        $exception = $getException();

        $actionMock = Mockery::mock(GetSavedRateAction::class);
        $requestMock = Mockery::mock(RateRequest::class);

        $requestMock->shouldReceive('input')
            ->andReturn(fake()->currencyCode());

        $actionMock->shouldReceive('execute')
            ->andThrow($exception)
            ->once();

        $expectedResponse = json_encode($responseContent);
        $apiController = resolve(ApiController::class);
        $response = $apiController->getRate($requestMock, $actionMock);

        $this->assertEquals($responseCode, $response->getStatusCode());
        $this->assertEquals($expectedResponse, $response->getContent());
    }
}
