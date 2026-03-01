<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Services\RateProviders;

use GuzzleHttp\ClientInterface;
use Illuminate\Cache\Repository;
use Psr\Log\LoggerInterface;

abstract class AbstractRateProvider
{
    public function __construct(
        protected array $config,
        protected ClientInterface $client,
        protected Repository $cache,
        protected LoggerInterface $logger,
    ) {
    }
}
