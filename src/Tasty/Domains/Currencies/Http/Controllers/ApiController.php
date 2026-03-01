<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Psr\Log\LoggerInterface;
use Symfony\Component\HttpFoundation\Response;
use Tasty\Domains\Currencies\Actions\GetCurrenciesAction;
use Tasty\Domains\Currencies\Actions\GetSavedRateAction;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotActiveException;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\PairNotFoundException;
use Tasty\Domains\Currencies\Exceptions\RateNullException;
use Tasty\Domains\Currencies\Http\Requests\RateRequest;
use Throwable;

class ApiController extends Controller
{
    protected LoggerInterface $logger;

    public function __construct()
    {
        $this->logger = resolve(LoggerInterface::class);
    }

    public function getCurrencies(GetCurrenciesAction $action): JsonResponse
    {
        try {
            return response()->json($action->execute());
        } catch (Throwable $exception) {
            $this->logger->error($exception->getMessage());
            $this->logger->debug(__METHOD__ . " " . $exception->getMessage(), [
                'exception' => $exception,
            ]);

            report($exception);

            return new JsonResponse(['error' => $exception->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function getRate(RateRequest $request, GetSavedRateAction $action): JsonResponse
    {
        $currencyFromCode = $request->input('currency_from_code');
        $currencyToCode = $request->input('currency_to_code');

        try {
            return response()->json($action->execute($currencyFromCode, $currencyToCode));
        } catch (
            RateNullException | CurrencyNotFoundException | CurrencyNotActiveException
                | PairNotFoundException $exception
        ) {
            $commonExceptionName = 'Rate unavailable';

            $this->logger->error($commonExceptionName);
            $this->logger->debug(__METHOD__ . " " . $commonExceptionName, [
                'exception' => $exception,
                'currency_from_code' => $currencyFromCode,
                'currency_to_code' => $currencyToCode,
            ]);

            return new JsonResponse(['error' => $commonExceptionName], Response::HTTP_NOT_FOUND);
        } catch (Throwable $exception) {
            $this->logger->error($exception->getMessage());
            $this->logger->debug(__METHOD__ . " " . $exception->getMessage(), [
                'exception' => $exception,
                'currency_from_code' => $currencyFromCode,
                'currency_to_code' => $currencyToCode,
            ]);

            report($exception);

            return new JsonResponse(['error' => $exception->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
