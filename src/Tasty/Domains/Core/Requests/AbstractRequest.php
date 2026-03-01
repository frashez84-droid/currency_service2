<?php

declare(strict_types=1);

namespace Tasty\Domains\Core\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class AbstractRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    abstract public function rules(): array;
}
