<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Actions;

use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use Tasty\Domains\Currencies\Actions\ActivateCurrencyAction;
use Tasty\Domains\Currencies\Events\CurrencyActivatedEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Tests\Tasty\Unit\UnitTastyTestCase;

class ActivateCurrencyActionTest extends UnitTastyTestCase
{
    protected MockInterface $currencyRepositoryMock;

    public function test(): void
    {
        $currencyCode = fake()->currencyCode();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyCode])
            ->andReturn($this->currencyEntityFactory->make(
                code: $currencyCode,
                active: false,
            ))
            ->once();

        $this->currencyRepositoryMock
            ->shouldReceive('updateCurrencyActivity')
            ->withArgs([$currencyCode, true])
            ->andReturnUndefined()
            ->once();

        $action = resolve(ActivateCurrencyAction::class);

        Event::fake();

        $action->execute($currencyCode);

        Event::assertDispatched(
            fn (CurrencyActivatedEvent $event) => $event->currencyCode === $currencyCode,
        );
    }

    public function testCurrencyNotFoundException(): void
    {
        $currencyCode = fake()->currencyCode();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyCode])
            ->andReturnNull()
            ->once();

        $action = resolve(ActivateCurrencyAction::class);

        Event::fake();

        $this->expectException(CurrencyNotFoundException::class);

        try {
            $action->execute($currencyCode);
        } finally {
            Event::assertNothingDispatched();
        }
    }

    public function testActive(): void
    {
        $currencyCode = fake()->currencyCode();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([$currencyCode])
            ->andReturn($this->currencyEntityFactory->make(
                code: $currencyCode,
                active: true,
            ))
            ->once();

        $action = resolve(ActivateCurrencyAction::class);

        Event::fake();

        $action->execute($currencyCode);

        Event::assertNotDispatched(CurrencyActivatedEvent::class);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->currencyRepositoryMock = $this->mock(CurrencyRepository::class);
    }
}
