<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['fr' => 'Casablanca', 'ar' => 'الدار البيضاء', 'en' => 'Casablanca'],
            ['fr' => 'Rabat', 'ar' => 'الرباط', 'en' => 'Rabat'],
            ['fr' => 'Salé', 'ar' => 'سلا', 'en' => 'Sale'],
            ['fr' => 'Tanger', 'ar' => 'طنجة', 'en' => 'Tangier'],
            ['fr' => 'Marrakech', 'ar' => 'مراكش', 'en' => 'Marrakesh'],
            ['fr' => 'Fès', 'ar' => 'فاس', 'en' => 'Fez'],
            ['fr' => 'Meknès', 'ar' => 'مكناس', 'en' => 'Meknes'],
            ['fr' => 'Agadir', 'ar' => 'أكادير', 'en' => 'Agadir'],
            ['fr' => 'Oujda', 'ar' => 'وجدة', 'en' => 'Oujda'],
            ['fr' => 'Tétouan', 'ar' => 'تطوان', 'en' => 'Tetouan'],
            ['fr' => 'El Jadida', 'ar' => 'الجديدة', 'en' => 'El Jadida'],
            ['fr' => 'Kénitra', 'ar' => 'القنيطرة', 'en' => 'Kenitra'],
            ['fr' => 'Nador', 'ar' => 'الناظور', 'en' => 'Nador'],
            ['fr' => 'Laâyoune', 'ar' => 'العيون', 'en' => 'Laayoune'],
            ['fr' => 'Dakhla', 'ar' => 'الداخلة', 'en' => 'Dakhla'],
            ['fr' => 'Mohammedia', 'ar' => 'المحمدية', 'en' => 'Mohammedia'],
            ['fr' => 'Béni Mellal', 'ar' => 'بني ملال', 'en' => 'Beni Mellal'],
            ['fr' => 'Khouribga', 'ar' => 'خريبكة', 'en' => 'Khouribga'],
            ['fr' => 'Settat', 'ar' => 'سطات', 'en' => 'Settat'],
            ['fr' => 'Safi', 'ar' => 'آسفي', 'en' => 'Safi'],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['slug' => Str::slug($city['fr'])],
                [
                    'name_fr' => $city['fr'],
                    'name_ar' => $city['ar'],
                    'name_en' => $city['en'],
                    'is_active' => true,
                ]
            );
        }
    }
}
