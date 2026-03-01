<?php

declare(strict_types=1);

namespace Tasty\Domains\Core\Actions;

use Psr\Log\LoggerInterface;
use Tasty\Core\Actions\AbstractAction as BaseAction;

abstract class AbstractAction extends BaseAction
{
    protected LoggerInterface $logger;

    public function __construct()
    {
        $this->logger = resolve(LoggerInterface::class);
    }
}
