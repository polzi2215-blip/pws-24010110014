<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\District;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DistrictApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;
    private City $city;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->user = User::factory()->create(['role' => 'user']);

        $province = Province::create([
            'code' => 'NTB',
            'name' => 'Nusa Tenggara Barat'
        ]);

        $this->city = City::create([
            'province_id' => $province->id,
            'code' => 'MTR',
            'name' => 'Kota Mataram'
        ]);
    }

    public function test_user_bisa_melihat_daftar_district(): void
    {
        District::create([
            'city_id' => $this->city->id,
            'code' => 'MTR01',
            'name' => 'Kecamatan Ampenan'
        ]);

        $this->actingAs($this->user, 'api')
            ->getJson('/api/districts')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Kecamatan Ampenan');
    }

    public function test_admin_bisa_menambah_district(): void
    {
        $this->actingAs($this->admin, 'api')
            ->postJson('/api/districts', [
                'city_id' => $this->city->id,
                'code' => 'MTR01',
                'name' => 'Kecamatan Ampenan'
            ])
            ->assertCreated();
    }

    public function test_user_biasa_tidak_boleh_menambah_district(): void
    {
        $this->actingAs($this->user, 'api')
            ->postJson('/api/districts', [
                'city_id' => $this->city->id,
                'code' => 'MTR01',
                'name' => 'Kecamatan Ampenan'
            ])
            ->assertForbidden();
    }

    public function test_district_yang_tidak_ada_dibalas_404(): void
    {
        $this->actingAs($this->user, 'api')
            ->getJson('/api/districts/999')
            ->assertNotFound();
    }
}