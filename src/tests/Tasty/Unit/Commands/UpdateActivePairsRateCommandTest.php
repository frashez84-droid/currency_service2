<?php

declare(strict_types=1);

namespace Tests\Tasty\Unit\Commands;

use Carbon\CarbonInterval;
use Illuminate\Support\Sleep;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tasty\Domains\Currencies\Actions\UpdateActivePairsRateAction;
use Tasty\Domains\Currencies\Commands\UpdateActivePairsRateCommand;
use Tasty\Domains\Currencies\Exceptions\RepositoryException;
use Tests\Tasty\Unit\UnitTastyTestCase;

class UpdateActivePairsRateCommandTest extends UnitTastyTestCase
{
    public function testSuccessful(): void
    {
        $action = $this->mock(UpdateActivePairsRateAction::class);

        $action
            ->shouldReceive('execute')
            ->andReturnUndefined()
            ->once();

        $action
            ->shouldReceive('execute')
            ->andThrow(RuntimeException::class, 'Fake exception')
            ->once();

        Sleep::fake();

        /** @phpstan-ignore-next-line */
        $this->artisan(UpdateActivePairsRateCommand::class)
            ->assertFailed()
            ->expectsOutputToContain('Fake exception');

        Sleep::assertSlept(
            fn (CarbonInterval $duration) => config('tasty.pairs.rates.update_frequency') === $duration->seconds,
        );
    }

    public static function failedDataProvider(): array
    {
        return [
            'Repository exception' => [RepositoryException::class],
            'Runtime exception' => [RuntimeException::class],
        ];
    }

    #[DataProvider('failedDataProvider')]
    public function testFailed(string $exception): void
    {
        $errorMessage = fake()->sentence();

        $action = $this->mock(UpdateActivePairsRateAction::class);

        $action
            ->shouldReceive('execute')
            ->andThrow($exception, $errorMessage)
            ->once();

        /** @phpstan-ignore-next-line */
        $this->artisan(UpdateActivePairsRateCommand::class)
            ->expectsOutput($errorMessage)
            ->assertFailed();
    }
}
