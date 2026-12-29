<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Province;
use App\Models\City;

class CitySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $province = Province::where('code', 'JATIM')->firstOrFail();

        $cities = [
            ['code' => '35.78', 'name' => 'Kota Surabaya'],
            ['code' => '35.73', 'name' => 'Kota Malang'],
            ['code' => '35.71', 'name' => 'Kota Kediri'],
            ['code' => '35.01', 'name' => 'Kabupaten Pacitan'],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['code' => $city['code']],
                [
                    'province_id' => $province->id,
                    'name' => $city['name'],
                ]
            );
        }
    }
}