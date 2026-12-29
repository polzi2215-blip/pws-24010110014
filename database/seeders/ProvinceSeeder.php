<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProvinceSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $provinces = [
            ['code' => 'NTB', 'name' => 'Nusa Tenggara Barat'],
            ['code' => 'NTT', 'name' => 'Nusa Tenggara Timur'],
            ['code' => 'JATIM', 'name' => 'Jawa Timur'],
        ];

        foreach ($provinces as $data) {
            $province = Province::withTrashed()
                ->firstOrNew(['code' => $data['code']]);

            $province->name = $data['name'];
            $province->save();

            if ($province->trashed()) {
                $province->restore();
            }
        }
    }
}