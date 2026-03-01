<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Events;

/**
 * @method static void dispatch(string $currencyFromCode, string $currencyToCode)
 */
class PairRestoredEvent extends AbstractEvent
{
    public function __construct(
        public string $currencyFromCode,
        public string $currencyToCode,
    ) {
    }
}
