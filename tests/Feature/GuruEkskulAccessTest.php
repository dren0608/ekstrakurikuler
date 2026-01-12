<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ekskul;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GuruEkskulAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_guru_ekskul_index()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get(route('guru-ekskul.index'));
        $response->assertStatus(200);
        $response->assertSee('Penugasan Guru Ekskul');
    }

    public function test_murid_can_access_guru_ekskul_index()
    {
        $murid = User::factory()->create(['role' => 'murid']);

        // create a sample ekskul
        Ekskul::factory()->create(['name' => 'Pramuka']);

        $response = $this->actingAs($murid)->get(route('guru-ekskul.index'));
        $response->assertStatus(200);
        $response->assertSee('Penugasan Guru Ekskul');
    }
}
