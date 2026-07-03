<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Property;
use App\Models\PropertyType;
use App\Models\User;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $cityIds = City::pluck('id')->all();
        $typeIds = PropertyType::pluck('id')->all();
        $ownerIds = User::role('owner')->pluck('id')->all();

        if (empty($cityIds) || empty($typeIds) || empty($ownerIds)) {
            return;
        }

        for ($n = 0; $n < 80; $n++) {
            $property = Property::factory()->create([
                'city_id' => $cityIds[array_rand($cityIds)],
                'property_type_id' => $typeIds[array_rand($typeIds)],
                'user_id' => $ownerIds[array_rand($ownerIds)],
            ]);

            $imagesCount = random_int(3, 6);

            for ($i = 0; $i < $imagesCount; $i++) {
                $property->images()->create([
                    'path' => 'https://picsum.photos/seed/'.$property->slug.'-'.$i.'/1200/800',
                    'is_main' => $i === 0,
                    'position' => $i,
                ]);
            }
        }
    }
}
