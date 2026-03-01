<?php

declare(strict_types=1);

namespace Tests\Mocks;

use Illuminate\Cache\Repository;
use Tasty\Domains\Currencies\Services\RateProviders\CbrXmlDailyRuRateProvider;

class CbrXmlDailyRuRateProviderMock extends CbrXmlDailyRuRateProvider
{
    public function callGetDailyJson(): array
    {
        return $this->getDailyJson();
    }

    public function callRequestDailyJson(): array
    {
        return $this->requestDailyJson();
    }

    public function getCache(): Repository
    {
        return $this->cache;
    }
}
