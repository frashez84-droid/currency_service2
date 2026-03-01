<?php

declare(strict_types=1);

namespace Tasty\Domains\Core\Middleware;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Tasty\Domains\Core\Resources\ApiSuccessWrapperResource;

class ApiMiddleware
{
    public function handle(Request $request, mixed $next): mixed
    {
        $response = $next($request);

        if (!$response instanceof JsonResponse) {
            return $response;
        }

        return ApiSuccessWrapperResource::make($response);
    }
}
