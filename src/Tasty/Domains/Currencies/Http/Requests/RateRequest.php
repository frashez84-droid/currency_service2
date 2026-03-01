<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Http\Requests;

use Tasty\Domains\Core\Requests\AbstractRequest;

class RateRequest extends AbstractRequest
{
    public function rules(): array
    {
        return [
            'currency_from_code' => ['required', 'string', 'min:2', 'max:255'],
            'currency_to_code' => ['required', 'string', 'min:2', 'max:255'],
        ];
    }
}
