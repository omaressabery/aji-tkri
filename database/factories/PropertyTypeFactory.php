<?php

namespace Database\Factories;

use App\Models\PropertyType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PropertyType>
 */
class PropertyTypeFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->word();

        return [
            'name_fr' => $name,
            'name_ar' => $name,
            'name_en' => $name,
            'slug' => Str::slug($name),
            'icon' => 'home',
            'is_active' => true,
        ];
    }
}
