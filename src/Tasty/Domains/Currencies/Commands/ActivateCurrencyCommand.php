<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Commands;

use Tasty\Domains\Currencies\Actions\ActivateCurrencyAction;
use Tasty\Domains\Currencies\Exceptions\CurrencyNotFoundException;
use Throwable;

class ActivateCurrencyCommand extends AbstractCommand
{
    protected $signature = 'app:activate-currency {code}';

    protected $description = 'Activate an inactive currency';

    public function handle(ActivateCurrencyAction $action): int
    {
        $currencyCode = $this->argument('code');

        try {
            $action->execute(
                currencyCode: $currencyCode,
            );
        } catch (CurrencyNotFoundException $exception) {
            $this->logger->debug('ActivateCurrencyCommand failed', [
                'currencyCode' => $currencyCode,
                'exception' => $exception,
            ]);

            $this->error($exception->getMessage());

            return self::FAILURE;
        } catch (Throwable $exception) {
            $this->logger->error('ActivateCurrencyCommand failed', [
                'currencyCode' => $currencyCode,
                'exception' => $exception,
            ]);

            report($exception);

            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Currency $currencyCode activated");

        return self::SUCCESS;
    }
}
