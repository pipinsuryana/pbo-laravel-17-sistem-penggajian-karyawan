<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_access_employee_management(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.employees.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_employees_with_search_and_filters(): void
    {
        $admin = User::factory()->admin()->create();
        $manager = Position::create(['name' => 'Manager', 'base_salary' => 8000000]);
        $staff = Position::create(['name' => 'Staff', 'base_salary' => 5000000]);

        Employee::create([
            'position_id' => $manager->id,
            'employee_number' => 'EMP101',
            'name' => 'Andi Wijaya',
            'email' => 'andi@example.com',
            'employment_type' => 'permanent',
            'hire_date' => '2025-01-10',
            'status' => 'active',
        ]);

        Employee::create([
            'position_id' => $staff->id,
            'employee_number' => 'EMP102',
            'name' => 'Siti Rahma',
            'email' => 'siti@example.com',
            'employment_type' => 'contract',
            'hire_date' => '2025-03-10',
            'status' => 'inactive',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.employees.index', [
            'search' => 'Andi',
            'position_id' => $manager->id,
            'employment_type' => 'permanent',
            'status' => 'active',
        ]));

        $response->assertOk();
        $response->assertSee('Andi Wijaya');
        $response->assertSee('Manager');
        $response->assertDontSee('Siti Rahma');
    }

    public function test_admin_can_create_employees_with_unique_user_link_and_multiple_null_user_links(): void
    {
        $admin = User::factory()->admin()->create();
        $userAccount = User::factory()->create(['email' => 'pegawai@example.com']);
        $position = Position::create(['name' => 'IT Support', 'base_salary' => 6000000]);

        $this->actingAs($admin)->get(route('admin.employees.create'))->assertOk();

        // Store first employee linked to userAccount
        $this->actingAs($admin)
            ->post(route('admin.employees.store'), [
                'user_id' => $userAccount->id,
                'position_id' => $position->id,
                'employee_number' => 'EMP201',
                'name' => 'Pegawai Satu',
                'email' => 'pegawai@example.com',
                'phone' => '08123456789',
                'address' => 'Bandar Lampung',
                'employment_type' => 'permanent',
                'hire_date' => '2026-01-15',
                'bank_account' => '1234567890',
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.employees.index'));

        $this->assertDatabaseHas('employees', [
            'employee_number' => 'EMP201',
            'user_id' => $userAccount->id,
        ]);

        // Store two employees without user_id (null must be allowed for multiple employees)
        foreach (['EMP202', 'EMP203'] as $index => $empNumber) {
            $this->actingAs($admin)
                ->post(route('admin.employees.store'), [
                    'user_id' => '',
                    'position_id' => $position->id,
                    'employee_number' => $empNumber,
                    'name' => 'Tanpa Akun '.$index,
                    'email' => "tanpa{$index}@example.com",
                    'employment_type' => 'contract',
                    'hire_date' => '2026-02-01',
                    'status' => 'active',
                ])
                ->assertRedirect(route('admin.employees.index'));
        }

        // Verify linked user sees their employee info on user dashboard
        $this->actingAs($userAccount)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('EMP201')
            ->assertSee('IT Support');
    }

    public function test_one_user_account_cannot_be_linked_to_multiple_employees_or_admin_account(): void
    {
        $admin = User::factory()->admin()->create();
        $userAccount = User::factory()->create();
        $position = Position::create(['name' => 'Staff', 'base_salary' => 5000000]);

        Employee::create([
            'user_id' => $userAccount->id,
            'position_id' => $position->id,
            'employee_number' => 'EMP301',
            'name' => 'Pegawai Pertama',
            'email' => 'pertama@example.com',
            'employment_type' => 'permanent',
            'hire_date' => '2026-01-01',
            'status' => 'active',
        ]);

        // Attempt to link the same userAccount to a second employee
        $this->actingAs($admin)
            ->from(route('admin.employees.create'))
            ->post(route('admin.employees.store'), [
                'user_id' => $userAccount->id,
                'position_id' => $position->id,
                'employee_number' => 'EMP302',
                'name' => 'Pegawai Kedua',
                'email' => 'kedua@example.com',
                'employment_type' => 'contract',
                'hire_date' => '2026-01-02',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('user_id');

        // Attempt to link an admin account
        $this->actingAs($admin)
            ->from(route('admin.employees.create'))
            ->post(route('admin.employees.store'), [
                'user_id' => $admin->id,
                'position_id' => $position->id,
                'employee_number' => 'EMP303',
                'name' => 'Pegawai Admin',
                'email' => 'pegawai.admin@example.com',
                'employment_type' => 'permanent',
                'hire_date' => '2026-01-03',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('user_id');
    }

    public function test_admin_can_view_detail_edit_and_delete_employee_safely(): void
    {
        $admin = User::factory()->admin()->create();
        $userAccount = User::factory()->create();
        $position = Position::create(['name' => 'Keuangan', 'base_salary' => 5500000]);

        $employee = Employee::create([
            'user_id' => $userAccount->id,
            'position_id' => $position->id,
            'employee_number' => 'EMP401',
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'employment_type' => 'permanent',
            'hire_date' => '2025-05-01',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.employees.show', $employee))
            ->assertOk()
            ->assertSee('EMP401')
            ->assertSee($userAccount->email);

        $this->actingAs($admin)
            ->get(route('admin.employees.edit', $employee))
            ->assertOk()
            ->assertSee($userAccount->email);

        // Update keeping own user_id, employee_number, email
        $this->actingAs($admin)
            ->put(route('admin.employees.update', $employee), [
                'user_id' => $userAccount->id,
                'position_id' => $position->id,
                'employee_number' => 'EMP401',
                'name' => 'Budi Santoso Updated',
                'email' => 'budi@example.com',
                'employment_type' => 'contract',
                'hire_date' => '2025-05-01',
                'status' => 'active',
            ])
            ->assertRedirect(route('admin.employees.index'));

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'name' => 'Budi Santoso Updated',
            'employment_type' => 'contract',
        ]);

        // Employee with payroll history cannot be deleted
        Payroll::create([
            'employee_id' => $employee->id,
            'period' => '2026-12',
            'basic_salary' => 5500000,
            'total_allowances' => 0,
            'total_deductions' => 0,
            'net_salary' => 5500000,
            'status' => 'draft',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.employees.destroy', $employee))
            ->assertRedirect(route('admin.employees.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('employees', ['id' => $employee->id]);

        // Employee without payroll history can be deleted
        $deletable = Employee::create([
            'position_id' => $position->id,
            'employee_number' => 'EMP402',
            'name' => 'Sementara',
            'email' => 'sementara@example.com',
            'employment_type' => 'contract',
            'hire_date' => '2026-01-01',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.employees.destroy', $deletable))
            ->assertRedirect(route('admin.employees.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('employees', ['id' => $deletable->id]);
    }
}
