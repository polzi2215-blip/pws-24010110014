<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\City;
use App\Models\District;

class DistrictSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $districts = [
            '35.78' => [
                ['code' => '35.78.01', 'name' => 'Kecamatan Genteng'],
                ['code' => '35.78.02', 'name' => 'Kecamatan Tegalsari'],
            ],

            '35.73' => [
                ['code' => '35.73.01', 'name' => 'Kecamatan Klojen'],
                ['code' => '35.73.02', 'name' => 'Kecamatan Blimbing'],
            ],

            '35.71' => [
                ['code' => '35.71.01', 'name' => 'Kecamatan Kota'],
                ['code' => '35.71.02', 'name' => 'Kecamatan Pesantren'],
            ],

            '35.01' => [
                ['code' => '35.01.01', 'name' => 'Kecamatan Donorojo'],
                ['code' => '35.01.02', 'name' => 'Kecamatan Punung'],
            ],
        ];

        foreach ($districts as $cityCode => $items) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($items as $item) {
                District::updateOrCreate(
                    ['code' => $item['code']],
                    [
                        'city_id' => $city->id,
                        'name' => $item['name'],
                    ]
                );
            }
        }
    }
}