<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ekskul;
use App\Models\Pilihan;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PilihanTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_cannot_choose_more_than_four()
    {
        $student = User::factory()->create(['role' => 'murid']);
        $ekskuls = Ekskul::factory()->count(6)->create(['capacity' => 10]);

        foreach ($ekskuls->take(4) as $e) {
            $this->actingAs($student)->post(route('pilih-ekskul.store', $e));
        }

        $response = $this->actingAs($student)->post(route('pilih-ekskul.store', $ekskuls->last()));
        $response->assertSessionHas('status');
        $this->assertEquals(4, $student->pilihans()->count());
    }

    public function test_new_choice_is_pending()
    {
        $student = User::factory()->create(['role' => 'murid']);
        $ekskul = Ekskul::factory()->create(['capacity' => 10]);

        $this->actingAs($student)->post(route('pilih-ekskul.store', $ekskul));

        $this->assertDatabaseHas('pilihans', [
            'user_id' => $student->id,
            'ekskul_id' => $ekskul->id,
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_accept_pending_choice_until_capacity()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $ekskul = Ekskul::factory()->create(['capacity' => 1]);

        $s1 = User::factory()->create(['role' => 'murid']);
        $s2 = User::factory()->create(['role' => 'murid']);

        $this->actingAs($s1)->post(route('pilih-ekskul.store', $ekskul));
        $this->actingAs($s2)->post(route('pilih-ekskul.store', $ekskul));

        $p1 = Pilihan::where('user_id', $s1->id)->first();
        $p2 = Pilihan::where('user_id', $s2->id)->first();

        $this->actingAs($admin)->post(route('pilihans.accept', $p1));
        $this->assertEquals('accepted', $p1->fresh()->status);

        $this->actingAs($admin)->post(route('pilihans.accept', $p2));
        $this->assertEquals('rejected', $p2->fresh()->status);
    }
}
