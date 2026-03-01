<?php

declare(strict_types=1);

namespace App\Exceptions;

use Illuminate\Contracts\Debug\ExceptionHandler as ExceptionHandlerContract;
use Illuminate\Http\JsonResponse;
use Modules\ErrorHandler\Services\Handler as ErrorHandlerService;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class Handler implements ExceptionHandlerContract
{
    public function __construct(
        protected ErrorHandlerService $handler,
    ) {
    }

    public function report(Throwable $e): void
    {
        $this->handler->report($e);
    }

    public function shouldReport(Throwable $e): bool
    {
        return $this->handler->shouldReport($e);
    }

    public function render($request, Throwable $e): JsonResponse|Response
    {
        return $this->handler->render($request, $e);
    }

    public function renderForConsole($output, Throwable $e): void
    {
        $this->handler->renderForConsole($output, $e);
    }
}
