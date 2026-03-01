<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Actions;

use Illuminate\Support\Facades\Queue;
use Mockery\MockInterface;
use Tasty\Domains\Currencies\Actions\UpdateActivePairsRateAction;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tasty\Domains\Currencies\Jobs\UpdatePairRateJob;
use Tasty\Domains\Currencies\Repositories\PairRepository;
use Tests\Tasty\Unit\UnitTastyTestCase;

class UpdateActivePairsRateActionTest extends UnitTastyTestCase
{
    protected MockInterface $pairRepositoryMock;

    public function testSuccessfulUpdate(): void
    {
        $pairEntities = [
            $this->pairEntityFactory->make(),
            $this->pairEntityFactory->make(),
        ];

        $this->pairRepositoryMock
            ->shouldReceive('getPairs')
            ->withArgs([
                true, // onlyActive
            ])
            ->andReturn($pairEntities)
            ->once();

        $action = resolve(UpdateActivePairsRateAction::class);

        Queue::fake();

        $action->execute();

        Queue::assertPushed(UpdatePairRateJob::class, 2);

        Queue::assertPushed(
            fn (UpdatePairRateJob $job) => $job->currencyFromCode === $pairEntities[0]->currencyFromCode
            && $job->currencyToCode === $pairEntities[0]->currencyToCode,
        );

        Queue::assertPushed(
            fn (UpdatePairRateJob $job) => $job->currencyFromCode === $pairEntities[1]->currencyFromCode
            && $job->currencyToCode === $pairEntities[1]->currencyToCode,
        );
    }

    public function testRepositoryException(): void
    {
        $this->pairRepositoryMock
            ->shouldReceive('getPairs')
            ->withArgs([
                true, // onlyActive
            ])
            ->andThrow(RepositoryException::class)
            ->once();

        $action = resolve(UpdateActivePairsRateAction::class);

        Queue::fake();

        $this->expectException(RepositoryException::class);

        try {
            $action->execute();
        } finally {
            Queue::assertNothingPushed();
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->pairRepositoryMock = $this->mock(PairRepository::class);
    }
}
