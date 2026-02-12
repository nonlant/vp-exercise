<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Source>
 */
class SourceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company' => $this->faker->company(),
            'prefix' => $this->faker->lexify('?????'),
        ];
    }

    public function isDefault(): static
    {
        return $this->state(fn (array $attributes) => [
            'default_internal' => 1,
        ]);
    }

    public function isNotEnabled(): static
    {
        return $this->state(fn (array $attributes) => [
            'enabled' => 0,
        ]);
    }

}
