<?php

namespace Database\Factories;

use App\Models\City;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<City>
 */
class CityFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->city();

        return [
            'name_fr' => $name,
            'name_ar' => $name,
            'name_en' => $name,
            'slug' => Str::slug($name),
            'is_active' => true,
        ];
    }
}
