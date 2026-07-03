<?php

namespace Database\Factories;

use App\Models\Property;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\PropertyImage>
 */
class PropertyImageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'path' => 'https://picsum.photos/seed/'.$this->faker->uuid().'/1200/800',
            'is_main' => false,
            'position' => 0,
        ];
    }
}
