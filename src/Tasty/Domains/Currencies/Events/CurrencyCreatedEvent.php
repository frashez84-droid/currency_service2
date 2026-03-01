<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Events;

/**
 * @method static void dispatch(string $currencyCode)
 */
class CurrencyCreatedEvent extends AbstractEvent
{
    public function __construct(
        public string $currencyCode,
    ) {
    }
}
