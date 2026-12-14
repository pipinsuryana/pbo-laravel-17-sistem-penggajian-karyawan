<?php

namespace Tests\Feature;

use App\Models\Allowance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllowanceManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_access_allowances(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.allowances.index'))
            ->assertForbidden();
    }

    public function test_admin_can_crud_and_filter_allowances(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.allowances.create'))->assertOk();

        // Store fixed active allowance
        $this->actingAs($admin)
            ->post(route('admin.allowances.store'), [
                'name' => 'Tunjangan Makan',
                'description' => 'Uang makan bulanan',
                'type' => 'fixed',
                'amount' => 500000,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.allowances.index'));

        // Store percentage inactive allowance (is_active omitted => false)
        $this->actingAs($admin)
            ->post(route('admin.allowances.store'), [
                'name' => 'Tunjangan Jabatan',
                'description' => 'Persentase gaji pokok',
                'type' => 'percentage',
                'amount' => 10,
            ])
            ->assertRedirect(route('admin.allowances.index'));

        $this->assertDatabaseHas('allowances', [
            'name' => 'Tunjangan Makan',
            'type' => 'fixed',
            'is_active' => true,
        ]);

        $jabatan = Allowance::where('name', 'Tunjangan Jabatan')->firstOrFail();
        $this->assertFalse($jabatan->is_active);

        // Filter index
        $this->actingAs($admin)
            ->get(route('admin.allowances.index', ['type' => 'percentage', 'status' => '0']))
            ->assertOk()
            ->assertSee('Tunjangan Jabatan')
            ->assertDontSee('Tunjangan Makan');

        // Edit & update
        $this->actingAs($admin)->get(route('admin.allowances.edit', $jabatan))->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.allowances.update', $jabatan), [
                'name' => 'Tunjangan Kinerja',
                'description' => 'Diperbarui',
                'type' => 'percentage',
                'amount' => 15,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.allowances.index'));

        $this->assertDatabaseHas('allowances', [
            'id' => $jabatan->id,
            'name' => 'Tunjangan Kinerja',
            'amount' => 15,
            'is_active' => true,
        ]);

        // Delete
        $this->actingAs($admin)
            ->delete(route('admin.allowances.destroy', $jabatan))
            ->assertRedirect(route('admin.allowances.index'));

        $this->assertDatabaseMissing('allowances', ['id' => $jabatan->id]);
    }

    public function test_percentage_allowance_cannot_exceed_100_percent(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.allowances.create'))
            ->post(route('admin.allowances.store'), [
                'name' => 'Tunjangan Tidak Valid',
                'type' => 'percentage',
                'amount' => 150,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('amount');
    }
}
