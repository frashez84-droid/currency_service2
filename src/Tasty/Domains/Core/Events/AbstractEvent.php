<?php

declare(strict_types=1);

namespace Tasty\Domains\Core\Events;

use Illuminate\Foundation\Events\Dispatchable;

abstract class AbstractEvent
{
    use Dispatchable;
}
