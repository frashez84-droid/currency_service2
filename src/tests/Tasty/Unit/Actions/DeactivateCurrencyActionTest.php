<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Actions;

use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use Tasty\Domains\Currencies\Actions\DeactivateCurrencyAction;
use Tasty\Domains\Currencies\Events\CurrencyDeactivatedEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Tests\Tasty\Unit\UnitTastyTestCase;

class DeactivateCurrencyActionTest extends UnitTastyTestCase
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
                active: true,
            ))
            ->once();

        $this->currencyRepositoryMock
            ->shouldReceive('updateCurrencyActivity')
            ->withArgs([$currencyCode, false])
            ->andReturnUndefined()
            ->once();

        $action = resolve(DeactivateCurrencyAction::class);

        Event::fake();

        $action->execute($currencyCode);

        Event::assertDispatched(
            fn (CurrencyDeactivatedEvent $event) => $event->currencyCode === $currencyCode,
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

        $action = resolve(DeactivateCurrencyAction::class);

        Event::fake();

        $this->expectException(CurrencyNotFoundException::class);

        try {
            $action->execute($currencyCode);
        } finally {
            Event::assertNothingDispatched();
        }
    }

    public function testInactive(): void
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

        $action = resolve(DeactivateCurrencyAction::class);

        Event::fake();

        $action->execute($currencyCode);

        Event::assertNotDispatched(CurrencyDeactivatedEvent::class);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->currencyRepositoryMock = $this->mock(CurrencyRepository::class);
    }
}
