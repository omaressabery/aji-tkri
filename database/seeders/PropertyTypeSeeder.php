<?php

namespace Database\Seeders;

use App\Models\PropertyType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PropertyTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['fr' => 'Appartement', 'ar' => 'شقة', 'en' => 'Apartment', 'icon' => 'building-office'],
            ['fr' => 'Maison', 'ar' => 'منزل', 'en' => 'House', 'icon' => 'home'],
            ['fr' => 'Villa', 'ar' => 'فيلا', 'en' => 'Villa', 'icon' => 'home-modern'],
            ['fr' => 'Studio', 'ar' => 'استوديو', 'en' => 'Studio', 'icon' => 'squares-2x2'],
            ['fr' => 'Terrain', 'ar' => 'أرض', 'en' => 'Land', 'icon' => 'map'],
            ['fr' => 'Local commercial', 'ar' => 'محل تجاري', 'en' => 'Commercial space', 'icon' => 'shopping-bag'],
            ['fr' => 'Bureau', 'ar' => 'مكتب', 'en' => 'Office', 'icon' => 'briefcase'],
            ['fr' => 'Ferme', 'ar' => 'مزرعة', 'en' => 'Farm', 'icon' => 'sun'],
            ['fr' => 'Riad', 'ar' => 'رياض', 'en' => 'Riad', 'icon' => 'sparkles'],
        ];

        foreach ($types as $type) {
            PropertyType::updateOrCreate(
                ['slug' => Str::slug($type['fr'])],
                [
                    'name_fr' => $type['fr'],
                    'name_ar' => $type['ar'],
                    'name_en' => $type['en'],
                    'icon' => $type['icon'],
                    'is_active' => true,
                ]
            );
        }
    }
}
