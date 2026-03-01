<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Commands;

use Tasty\Domains\Currencies\Actions\RestoreCurrencyAction;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\InvalidStateTransitionException;
use Throwable;

class RestoreCurrencyCommand extends AbstractCommand
{
    protected $signature = 'app:restore-currency {code}';

    protected $description = 'Restore a deleted currency';

    public function handle(RestoreCurrencyAction $action): int
    {
        $currencyCode = $this->argument('code');

        try {
            $action->execute(
                currencyCode: $currencyCode,
            );
        } catch (CurrencyNotFoundException | InvalidStateTransitionException $exception) {
            $this->logger->debug('RestoreCurrencyCommand failed', [
                'currencyCode' => $currencyCode,
                'exception' => $exception,
            ]);

            $this->error($exception->getMessage());

            return self::FAILURE;
        } catch (Throwable $exception) {
            $this->logger->error('RestoreCurrencyCommand failed', [
                'currencyCode' => $currencyCode,
                'exception' => $exception,
            ]);

            report($exception);

            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Currency $currencyCode restored");

        return self::SUCCESS;
    }
}
