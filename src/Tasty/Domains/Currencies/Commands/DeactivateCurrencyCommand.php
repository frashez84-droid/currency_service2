<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Commands;

use Tasty\Domains\Currencies\Actions\DeactivateCurrencyAction;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Throwable;

class DeactivateCurrencyCommand extends AbstractCommand
{
    protected $signature = 'app:deactivate-currency {code}';

    protected $description = 'Deactivate a currency';

    public function handle(DeactivateCurrencyAction $action): int
    {
        $currencyCode = $this->argument('code');

        try {
            $action->execute(
                currencyCode: $currencyCode,
            );
        } catch (CurrencyNotFoundException $exception) {
            $this->logger->debug('DeactivateCurrencyCommand failed', [
                'currencyCode' => $currencyCode,
                'exception' => $exception,
            ]);

            $this->error($exception->getMessage());

            return self::FAILURE;
        } catch (Throwable $exception) {
            $this->logger->error('DeactivateCurrencyCommand failed', [
                'currencyCode' => $currencyCode,
                'exception' => $exception,
            ]);

            report($exception);

            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Currency $currencyCode deactivated");

        return self::SUCCESS;
    }
}
