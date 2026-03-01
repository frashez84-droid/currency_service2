<?php

declare(strict_types=1);

namespace Tasty\Domains\Currencies\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Tasty\Domains\Currencies\Enums\CurrencyTypeEnum;
use Tasty\Domains\Currencies\Models\CurrencyModel;

/**
 * @extends Factory<CurrencyModel>
 */
class CurrencyModelFactory extends Factory
{
    protected $model = CurrencyModel::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->currencyCode(),
            'type' => fake()->randomElement(CurrencyTypeEnum::cases()),
            'active' => fake()->boolean(),
            'created_at' => fake()->dateTime(),
            'updated_at' => fake()->optional()->dateTime(),
        ];
    }

    public function active(): Factory
    {
        return $this->state(fn () => [
            'active' => true,
        ]);
    }

    public function inactive(): Factory
    {
        return $this->state(fn () => [
            'active' => false,
        ]);
    }
}
