<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Listeners;

use Tasty\Domains\Currencies\Events\PairCreatedEvent;
use Tasty\Domains\Currencies\Jobs\UpdatePairRateJob;

class UpdatePairRateListener extends AbstractListener
{
    public function handle(PairCreatedEvent $event): void
    {
        UpdatePairRateJob::dispatch($event->currencyFromCode, $event->currencyToCode);
    }
}
