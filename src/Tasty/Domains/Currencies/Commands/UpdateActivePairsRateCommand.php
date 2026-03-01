<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Commands;

use Illuminate\Support\Sleep;
use Tasty\Domains\Currencies\Actions\UpdateActivePairsRateAction;
use Throwable;

class UpdateActivePairsRateCommand extends AbstractCommand
{
    protected $signature = 'app:update-pairs-rate-process';

    protected $description = 'Active pairs rate update';

    public function handle(UpdateActivePairsRateAction $action): int
    {
        try {
            do {
                $action->execute();

                Sleep::for(config('tasty.pairs.rates.update_frequency'))->seconds();
            } while ($this->isInfiniteExecution());
        } catch (Throwable $exception) {
            $this->logger->error('UpdateActivePairsRateCommand failed', [
                'exception' => $exception,
            ]);

            report($exception);

            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function isInfiniteExecution(): bool
    {
        return config('tasty.pairs.rates.is_infinite_execution');
    }
}
