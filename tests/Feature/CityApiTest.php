<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CityApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $user;
    private Province $province;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->user = User::factory()->create(['role' => 'user']);

        $this->province = Province::create([
            'code' => 'NTB',
            'name' => 'Nusa Tenggara Barat'
        ]);
    }

    public function test_user_bisa_melihat_daftar_city(): void
    {
        City::create([
            'province_id' => $this->province->id,
            'code' => 'MTR',
            'name' => 'Kota Mataram'
        ]);

        $this->actingAs($this->user, 'api')
            ->getJson('/api/cities')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Kota Mataram');
    }

    public function test_admin_bisa_menambah_city(): void
    {
        $this->actingAs($this->admin, 'api')
            ->postJson('/api/cities', [
                'province_id' => $this->province->id,
                'code' => 'MTR',
                'name' => 'Kota Mataram'
            ])
            ->assertCreated();
    }

    public function test_user_biasa_tidak_boleh_menambah_city(): void
    {
        $this->actingAs($this->user, 'api')
            ->postJson('/api/cities', [
                'province_id' => $this->province->id,
                'code' => 'MTR',
                'name' => 'Kota Mataram'
            ])
            ->assertForbidden();
    }

    public function test_city_yang_tidak_ada_dibalas_404(): void
    {
        $this->actingAs($this->user, 'api')
            ->getJson('/api/cities/999')
            ->assertNotFound();
    }
}