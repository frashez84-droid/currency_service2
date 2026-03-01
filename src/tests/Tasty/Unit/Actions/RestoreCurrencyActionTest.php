<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Actions;

use Illuminate\Support\Facades\Event;
use Mockery\MockInterface;
use Tasty\Domains\Currencies\Actions\RestoreCurrencyAction;
use Tasty\Domains\Currencies\Events\CurrencyRestoredEvent;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\InvalidStateTransitionException;
use Tasty\Domains\Currencies\Repositories\CurrencyRepository;
use Tests\Tasty\Unit\UnitTastyTestCase;

class RestoreCurrencyActionTest extends UnitTastyTestCase
{
    protected MockInterface $currencyRepositoryMock;

    public function test(): void
    {
        $currencyEntity = $this->currencyEntityFactory->make(
            deleted: true,
        );

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([
                $currencyEntity->code,
                true,
            ])
            ->andReturn($currencyEntity)
            ->once();

        $this->currencyRepositoryMock
            ->shouldReceive('restoreCurrency')
            ->withArgs([$currencyEntity->code])
            ->andReturnUndefined()
            ->once();

        $action = resolve(RestoreCurrencyAction::class);

        Event::fake();

        $action->execute($currencyEntity->code);

        Event::assertDispatched(
            fn (CurrencyRestoredEvent $event) => $event->currencyCode === $currencyEntity->code,
        );
    }

    public function testNotDeleted(): void
    {
        $currencyEntity = $this->currencyEntityFactory->make(
            deleted: false,
        );

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([
                $currencyEntity->code,
                true,
            ])
            ->andReturn($currencyEntity)
            ->once();

        $action = resolve(RestoreCurrencyAction::class);

        Event::fake();

        $this->expectException(InvalidStateTransitionException::class);

        $action->execute($currencyEntity->code);

        Event::assertNothingDispatched();
    }

    public function testDeleteNonexistent(): void
    {
        $currencyCode = fake()->currencyCode();

        $this->currencyRepositoryMock
            ->shouldReceive('getCurrency')
            ->withArgs([
                $currencyCode,
                true,
            ])
            ->andReturnNull()
            ->once();

        $action = resolve(RestoreCurrencyAction::class);

        Event::fake();

        $this->expectException(CurrencyNotFoundException::class);

        $action->execute($currencyCode);

        Event::assertNothingDispatched();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->currencyRepositoryMock = $this->mock(CurrencyRepository::class);
    }
}
