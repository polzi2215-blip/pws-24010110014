<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use Database\Seeders\CitySeeder;
use Database\Seeders\DistrictSeeder;
use Database\Seeders\ProvinceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    private function buatData(): array
    {
        $province = Province::create([
            'code' => 'NTB',
            'name' => 'Nusa Tenggara Barat',
        ]);

        $city = City::create([
            'province_id' => $province->id,
            'code' => 'MTR',
            'name' => 'Mataram',
        ]);

        $district = District::create([
            'city_id' => $city->id,
            'code' => 'MTR01',
            'name' => 'Ampenan',
        ]);

        return [$province, $city, $district];
    }

    public function test_created_mencatat_audit_semua_wilayah(): void
    {
        $log = $this->captureLog('audit');

        [$province, $city, $district] = $this->buatData();

        $lines = $this->logLines($log);

        $this->assertCount(3, $lines);

        $this->assertSame('province.created', $lines[0]['message']);
        $this->assertSame($province->id, $lines[0]['context']['id']);

        $this->assertSame('city.created', $lines[1]['message']);
        $this->assertSame($city->id, $lines[1]['context']['id']);

        $this->assertSame('district.created', $lines[2]['message']);
        $this->assertSame($district->id, $lines[2]['context']['id']);
    }

    public function test_updated_mencatat_perubahan_nilai_lama_dan_baru(): void
    {
        [$province, $city] = $this->buatData();

        $log = $this->captureLog('audit');

        $city->update([
            'name' => 'Kota Mataram',
        ]);

        $lines = $this->logLines($log);
        $last = end($lines);

        $this->assertSame('city.updated', $last['message']);

        $this->assertSame(
            'Mataram',
            $last['context']['changes']['name']['old']
        );

        $this->assertSame(
            'Kota Mataram',
            $last['context']['changes']['name']['new']
        );
    }

    public function test_deleted_dan_restored_masing_masing_mencatat_satu_log(): void
    {
        [, $city] = $this->buatData();

        $log = $this->captureLog('audit');

        $city->delete();

        $city->restore();

        $lines = $this->logLines($log);

        $this->assertCount(2, $lines);

        $this->assertSame('city.deleted', $lines[0]['message']);
        $this->assertSame('city.restored', $lines[1]['message']);
    }

    public function test_seeder_tidak_menghasilkan_audit_log(): void
    {
        $log = $this->captureLog('audit');

        $this->seed(ProvinceSeeder::class);
        $this->seed(CitySeeder::class);
        $this->seed(DistrictSeeder::class);

        $lines = $this->logLines($log);

        $this->assertCount(0, $lines);
    }
}