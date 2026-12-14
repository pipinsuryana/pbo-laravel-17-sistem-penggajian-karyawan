<?php

namespace Tests\Feature;

use App\Models\Deduction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeductionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_access_deductions(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.deductions.index'))
            ->assertForbidden();
    }

    public function test_admin_can_crud_and_filter_deductions(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.deductions.create'))->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.deductions.store'), [
                'name' => 'Potongan BPJS',
                'description' => 'Iuran BPJS kesehatan',
                'type' => 'fixed',
                'amount' => 150000,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.deductions.index'));

        $this->actingAs($admin)
            ->post(route('admin.deductions.store'), [
                'name' => 'Potongan PPh 21',
                'description' => 'Pajak penghasilan',
                'type' => 'percentage',
                'amount' => 5,
            ])
            ->assertRedirect(route('admin.deductions.index'));

        $pph = Deduction::where('name', 'Potongan PPh 21')->firstOrFail();
        $this->assertFalse($pph->is_active);

        $this->actingAs($admin)
            ->get(route('admin.deductions.index', ['search' => 'BPJS', 'status' => '1']))
            ->assertOk()
            ->assertSee('Potongan BPJS')
            ->assertDontSee('Potongan PPh 21');

        $this->actingAs($admin)->get(route('admin.deductions.edit', $pph))->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.deductions.update', $pph), [
                'name' => 'Potongan Pajak',
                'description' => 'Update pajak',
                'type' => 'percentage',
                'amount' => 2.5,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.deductions.index'));

        $this->assertDatabaseHas('deductions', [
            'id' => $pph->id,
            'name' => 'Potongan Pajak',
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.deductions.destroy', $pph))
            ->assertRedirect(route('admin.deductions.index'));

        $this->assertDatabaseMissing('deductions', ['id' => $pph->id]);
    }

    public function test_percentage_deduction_cannot_exceed_100_percent(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.deductions.create'))
            ->post(route('admin.deductions.store'), [
                'name' => 'Potongan Tidak Valid',
                'type' => 'percentage',
                'amount' => 120,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('amount');
    }
}
