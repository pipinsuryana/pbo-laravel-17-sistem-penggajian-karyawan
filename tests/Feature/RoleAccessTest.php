<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_user_login_redirects_to_user_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_admin_visiting_user_dashboard_is_redirected_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_regular_user_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('admin.positions.index'))
            ->assertForbidden();
    }

    public function test_user_dashboard_displays_linked_employee_information(): void
    {
        $user = User::factory()->create();
        $position = Position::create([
            'name' => 'Software Engineer',
            'description' => 'Pengembang aplikasi',
            'base_salary' => 7500000,
        ]);

        Employee::create([
            'user_id' => $user->id,
            'position_id' => $position->id,
            'employee_number' => 'EMP900',
            'name' => $user->name,
            'email' => $user->email,
            'employment_type' => 'permanent',
            'hire_date' => '2026-01-01',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('EMP900');
        $response->assertSee('Software Engineer');
        $response->assertSee('7.500.000');
    }

    public function test_user_dashboard_shows_notice_when_employee_is_not_linked(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Akun Belum Tertaut ke Data Karyawan');
    }

    public function test_admin_dashboard_displays_dynamic_statistics_from_database(): void
    {
        $admin = User::factory()->admin()->create();
        $position = Position::create([
            'name' => 'Lead QA',
            'description' => 'Quality assurance',
            'base_salary' => 8500000,
        ]);

        Employee::create([
            'position_id' => $position->id,
            'employee_number' => 'EMP902',
            'name' => 'Rina Kartika',
            'email' => 'rina@example.com',
            'employment_type' => 'permanent',
            'hire_date' => '2026-01-15',
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Lead QA');
        $response->assertSee('1 orang');
        $response->assertSee('1 karyawan berstatus aktif');
    }
}
