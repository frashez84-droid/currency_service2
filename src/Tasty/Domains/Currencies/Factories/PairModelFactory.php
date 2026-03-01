<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Tasty\Domains\Currencies\Models\CurrencyModel;
use Tasty\Domains\Currencies\Models\PairModel;

/**
 * @extends Factory<PairModel>
 */
class PairModelFactory extends Factory
{
    protected $model = PairModel::class;

    public function definition(): array
    {
        return [
            'currency_from_code' => CurrencyModel::factory(),
            'currency_to_code' => CurrencyModel::factory(),
            'rate' => fake()->boolean()
                ? (string) fake()->randomFloat(4, 0.0001, 100)
                : null,
            'created_at' => fake()->dateTime(),
            'updated_at' => fake()->optional()->dateTime(),
        ];
    }
}
