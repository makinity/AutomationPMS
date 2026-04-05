<?php

use App\Enums\UserRole;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('protects the role assignments screen from non-admin users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.role-assignments.index'))
        ->assertForbidden();
});

it('shows the role assignments screen to admins', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.role-assignments.index'))
        ->assertOk()
        ->assertSee('Role Assignments');
});

it('generates a managerial activation code when admin assigns a supervisor role', function () {
    $admin = User::factory()->admin()->create();
    $employee = Employee::factory()->create([
        'assigned_role' => UserRole::Employee,
    ]);

    $this->actingAs($admin)
        ->put(route('admin.role-assignments.update', $employee), [
            'assigned_role' => UserRole::Supervisor->value,
        ])
        ->assertRedirect(route('admin.role-assignments.index'));

    $employee->refresh();

    expect($employee->assigned_role)->toBe(UserRole::Supervisor);
    expect($employee->role_activation_code)->toStartWith('SPVR-');
    expect($employee->role_activation_code_generated_at)->not->toBeNull();
});

it('syncs the activated users role and clears access code when downgraded to employee', function () {
    $admin = User::factory()->admin()->create();
    $employee = Employee::factory()->create([
        'assigned_role' => UserRole::Supervisor,
        'role_activation_code' => 'SPVR-2026-001',
        'role_activation_code_generated_at' => now(),
    ]);

    $user = User::factory()->for($employee)->create([
        'role' => UserRole::Supervisor,
    ]);

    $this->actingAs($admin)
        ->put(route('admin.role-assignments.update', $employee), [
            'assigned_role' => UserRole::Employee->value,
        ])
        ->assertRedirect(route('admin.role-assignments.index'));

    $employee->refresh();
    $user->refresh();

    expect($employee->assigned_role)->toBe(UserRole::Employee);
    expect($employee->role_activation_code)->toBeNull();
    expect($employee->role_activation_code_generated_at)->toBeNull();
    expect($user->role)->toBe(UserRole::Employee);
});

it('renders only the active users sidebar section', function () {
    $employeeUser = User::factory()->create([
        'role' => UserRole::Employee,
    ]);

    $this->actingAs($employeeUser)
        ->followingRedirects()
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Employee Panel')
        ->assertDontSee('Admin Panel')
        ->assertDontSee('Supervisor Panel');

    auth()->logout();

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->followingRedirects()
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Admin Panel')
        ->assertDontSee('Employee Panel');
});
