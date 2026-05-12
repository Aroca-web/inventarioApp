<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{

    public function definition()
    {
        return [
            'name' => $this->faker->word,
            'description' => $this->faker->sentence,
            'user_name' => $this->faker->userName,
            'brand' => $this->faker->company,
            'model' => $this->faker->word,
            'serial' => $this->faker->swiftBicNumber,
        ];
    }
}
