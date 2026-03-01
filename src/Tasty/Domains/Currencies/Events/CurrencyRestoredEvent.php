<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Events;

/**
 * @method static void dispatch(string $currencyCode)
 */
class CurrencyRestoredEvent extends AbstractEvent
{
    public function __construct(
        public string $currencyCode,
    ) {
    }
}
