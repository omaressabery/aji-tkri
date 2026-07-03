<?php

namespace Database\Factories;

use App\Models\City;
use App\Models\PropertyType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Property>
 */
class PropertyFactory extends Factory
{
    public function definition(): array
    {
        $transactionType = $this->faker->randomElement(['vente', 'location']);
        $rentalPeriod = $transactionType === 'location' ? $this->faker->randomElement(['mois', 'mois', 'mois', 'jour']) : null;
        $surface = $this->faker->numberBetween(35, 450);
        $neighborhoods = ['Centre Ville', 'Maarif', 'Hay Riad', 'Gauthier', 'Californie', 'Agdal', 'Guéliz', 'Hivernage', 'Ain Diab', 'Racine'];

        return [
            'user_id' => User::factory(),
            'city_id' => City::factory(),
            'property_type_id' => PropertyType::factory(),
            'title' => $this->faker->words(4, true),
            'description' => $this->faker->paragraphs(4, true),
            'transaction_type' => $transactionType,
            'rental_period' => $rentalPeriod,
            'price' => match (true) {
                $rentalPeriod === 'jour' => $this->faker->numberBetween(150, 2000),
                $rentalPeriod === 'mois' => $this->faker->numberBetween(2500, 25000),
                default => $this->faker->numberBetween(400000, 8000000),
            },
            'currency' => 'MAD',
            'surface' => $surface,
            'bedrooms' => $this->faker->numberBetween(1, 6),
            'living_rooms' => $this->faker->numberBetween(1, 2),
            'bathrooms' => $this->faker->numberBetween(1, 4),
            'floor' => $this->faker->randomElement(['RDC', '1er étage', '2ème étage', '3ème étage', '4ème étage']),
            'construction_year' => $this->faker->numberBetween(1990, 2025),
            'neighborhood' => $this->faker->randomElement($neighborhoods),
            'address' => $this->faker->streetAddress(),
            'latitude' => $this->faker->latitude(27.6, 35.9),
            'longitude' => $this->faker->longitude(-13.2, -1.0),
            'garage' => $this->faker->boolean(50),
            'garden' => $this->faker->boolean(30),
            'pool' => $this->faker->boolean(20),
            'terrace' => $this->faker->boolean(40),
            'balcony' => $this->faker->boolean(50),
            'elevator' => $this->faker->boolean(40),
            'air_conditioning' => $this->faker->boolean(60),
            'security' => $this->faker->boolean(35),
            'status' => 'published',
            'is_active' => true,
            'is_featured' => $this->faker->boolean(15),
            'published_at' => now(),
        ];
    }
}
