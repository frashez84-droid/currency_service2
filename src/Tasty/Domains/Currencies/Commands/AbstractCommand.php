<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Commands;

use Psr\Log\LoggerInterface;
use Tasty\Domains\Core\Commands\AbstractCommand as BaseCommand;

abstract class AbstractCommand extends BaseCommand
{
    protected LoggerInterface $logger;

    public function __construct(LoggerInterface $logger)
    {
        parent::__construct();

        $this->logger = $logger;
    }
}
