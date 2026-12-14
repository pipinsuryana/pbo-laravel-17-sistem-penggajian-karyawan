<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PositionManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_positions_index_and_search(): void
    {
        $admin = User::factory()->admin()->create();
        Position::create([
            'name' => 'Manager Keuangan',
            'description' => 'Mengelola anggaran',
            'base_salary' => 9000000,
        ]);
        Position::create([
            'name' => 'IT Support',
            'description' => 'Pemeliharaan sistem',
            'base_salary' => 6000000,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.positions.index', ['search' => 'Keuangan']));

        $response->assertOk();
        $response->assertSee('Manager Keuangan');
        $response->assertSee('9.000.000');
        $response->assertDontSee('IT Support');
    }

    public function test_admin_can_view_create_position_page(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.positions.create'));

        $response->assertOk();
        $response->assertSee('Tambah Jabatan');
    }

    public function test_admin_can_store_new_position(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.positions.store'), [
            'name' => 'Supervisor Produksi',
            'description' => 'Mengawasi lini produksi',
            'base_salary' => 7000000,
        ]);

        $response->assertRedirect(route('admin.positions.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('positions', [
            'name' => 'Supervisor Produksi',
            'base_salary' => 7000000,
        ]);
    }

    public function test_store_position_validates_input(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->from(route('admin.positions.create'))
            ->post(route('admin.positions.store'), [
                'name' => '',
                'base_salary' => -5000,
            ]);

        $response->assertRedirect(route('admin.positions.create'));
        $response->assertSessionHasErrors(['name', 'base_salary']);
    }

    public function test_admin_can_edit_and_update_position(): void
    {
        $admin = User::factory()->admin()->create();
        $position = Position::create([
            'name' => 'Staff Gudang',
            'description' => 'Logistik',
            'base_salary' => 4500000,
        ]);

        $editResponse = $this->actingAs($admin)->get(route('admin.positions.edit', $position));
        $editResponse->assertOk()->assertSee('Staff Gudang');

        $updateResponse = $this->actingAs($admin)->put(route('admin.positions.update', $position), [
            'name' => 'Kepala Gudang',
            'description' => 'Koordinator logistik',
            'base_salary' => 6200000,
        ]);

        $updateResponse->assertRedirect(route('admin.positions.index'));
        $this->assertDatabaseHas('positions', [
            'id' => $position->id,
            'name' => 'Kepala Gudang',
            'base_salary' => 6200000,
        ]);
    }

    public function test_admin_can_delete_unused_position(): void
    {
        $admin = User::factory()->admin()->create();
        $position = Position::create([
            'name' => 'Magang',
            'description' => 'Sementara',
            'base_salary' => 2000000,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.positions.destroy', $position));

        $response->assertRedirect(route('admin.positions.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('positions', ['id' => $position->id]);
    }

    public function test_admin_cannot_delete_position_used_by_employees(): void
    {
        $admin = User::factory()->admin()->create();
        $position = Position::create([
            'name' => 'Staff Administrasi',
            'description' => 'Admin',
            'base_salary' => 5000000,
        ]);

        Employee::create([
            'position_id' => $position->id,
            'employee_number' => 'EMP901',
            'name' => 'Karyawan Uji',
            'email' => 'karyawan.uji@example.com',
            'employment_type' => 'permanent',
            'hire_date' => '2026-01-01',
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.positions.destroy', $position));

        $response->assertRedirect(route('admin.positions.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('positions', ['id' => $position->id]);
    }
}
