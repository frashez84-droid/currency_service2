<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Commands;

use Tasty\Domains\Currencies\Actions\DeleteCurrencyAction;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Tasty\Domains\Currencies\Exceptions\InvalidStateTransitionException;
use Throwable;

class DeleteCurrencyCommand extends AbstractCommand
{
    protected $signature = 'app:delete-currency {code}';

    protected $description = 'Delete a currency';

    public function handle(DeleteCurrencyAction $action): int
    {
        $currencyCode = $this->argument('code');

        try {
            $action->execute(
                currencyCode: $currencyCode,
            );
        } catch (CurrencyNotFoundException | InvalidStateTransitionException $exception) {
            $this->logger->debug('DeleteCurrencyCommand failed', [
                'currencyCode' => $currencyCode,
                'exception' => $exception,
            ]);

            $this->error($exception->getMessage());

            return self::FAILURE;
        } catch (Throwable $exception) {
            $this->logger->error('DeleteCurrencyCommand failed', [
                'currencyCode' => $currencyCode,
                'exception' => $exception,
            ]);

            report($exception);

            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Currency $currencyCode deleted");

        return self::SUCCESS;
    }
}
