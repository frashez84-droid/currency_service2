<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Listeners;

use Illuminate\Support\Facades\Queue;
use PHPUnit\Framework\Attributes\DataProvider;
use Tasty\Domains\Currencies\Events\PairCreatedEvent;
use Tasty\Domains\Currencies\Jobs\UpdatePairRateJob;
use Tasty\Domains\Currencies\Listeners\UpdatePairRateListener;
use Tests\Tasty\Unit\UnitTastyTestCase;

class UpdatePairRateListenerTest extends UnitTastyTestCase
{
    public static function dataProvider(): array
    {
        return [
            'Pair Created' => [PairCreatedEvent::class],
        ];
    }

    #[DataProvider('dataProvider')]
    public function testSuccessfulUpdate(string $eventClass): void
    {
        /** @var PairCreatedEvent $event */
        $event = new $eventClass(
            currencyFromCode: fake()->currencyCode(),
            currencyToCode: fake()->currencyCode(),
        );

        $listener = resolve(UpdatePairRateListener::class);

        Queue::fake();

        $listener->handle($event);

        Queue::assertPushed(
            fn (UpdatePairRateJob $job) => $job->currencyFromCode === $event->currencyFromCode
            && $job->currencyToCode === $event->currencyToCode,
        );
    }
}
