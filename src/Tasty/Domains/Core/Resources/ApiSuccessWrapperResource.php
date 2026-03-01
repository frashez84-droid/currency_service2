<?php

declare(strict_types=1);

namespace Tasty\Domains\Core\Resources;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @property JsonResponse $resource
 */
class ApiSuccessWrapperResource extends AbstractJsonResource
{
    public function toArray(Request $request)
    {
        $data = (array)$this->resource->getData();

        return [
            "status" => $this->resource->isSuccessful(),
            "data" => $data['data'] ?? $data,
        ];
    }

    public function withResponse($request, $response)
    {
        $response->setStatusCode($this->resource->getStatusCode());
    }
}
