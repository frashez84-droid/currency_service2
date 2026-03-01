<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\DataTransferObjects;

class ActualRateData extends DataTransferObject
{
    public function __construct(
        public string $rate,
    ) {
    }
}
