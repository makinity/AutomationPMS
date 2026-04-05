<?php

use App\Enums\UserRole;
use App\Models\AuditTrail;
use App\Models\Employee;
use App\Models\Office;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows admins to create offices and records an audit trail', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.manage-offices.store'), [
            'code' => 'FIN',
            'name' => 'Finance Office',
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.manage-offices.index'));

    $office = Office::query()->where('code', 'FIN')->first();

    expect($office)->not->toBeNull();
    expect($office->name)->toBe('Finance Office');
    expect($office->is_active)->toBeTrue();

    $auditTrail = AuditTrail::query()
        ->where('module', 'admin.offices')
        ->where('event', 'created')
        ->first();

    expect($auditTrail)->not->toBeNull();
    expect($auditTrail->actor?->is($admin))->toBeTrue();
    expect($auditTrail->auditable_id)->toBe($office->id);
});

it('allows admins to update offices and records an audit trail', function () {
    $admin = User::factory()->admin()->create();
    $office = Office::factory()->create([
        'code' => 'ICTU',
        'name' => 'Information Technology Unit',
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->put(route('admin.manage-offices.update', $office), [
            'code' => 'ICTD',
            'name' => 'Information and Communications Technology Division',
            'is_active' => '0',
        ])
        ->assertRedirect(route('admin.manage-offices.index'));

    $office->refresh();

    expect($office->code)->toBe('ICTD');
    expect($office->name)->toBe('Information and Communications Technology Division');
    expect($office->is_active)->toBeFalse();

    $auditTrail = AuditTrail::query()
        ->where('module', 'admin.offices')
        ->where('event', 'updated')
        ->first();

    expect($auditTrail)->not->toBeNull();
    expect($auditTrail->old_values['code'])->toBe('ICTU');
    expect($auditTrail->new_values['code'])->toBe('ICTD');
});

it('allows admins to update employee master data and linked account status', function () {
    $admin = User::factory()->admin()->create();
    $oldOffice = Office::factory()->create();
    $newOffice = Office::factory()->create();
    $employee = Employee::factory()->create([
        'office_id' => $oldOffice->id,
        'position_title' => 'Administrative Assistant II',
        'employment_status' => 'active',
    ]);

    $user = User::factory()->for($employee)->create([
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->put(route('admin.manage-users.update', $employee), [
            'office_id' => $newOffice->id,
            'position_title' => 'Supervising Administrative Officer',
            'employment_status' => 'on_leave',
            'user_is_active' => '0',
        ])
        ->assertRedirect(route('admin.manage-users.index'));

    $employee->refresh();
    $user->refresh();

    expect($employee->office_id)->toBe($newOffice->id);
    expect($employee->position_title)->toBe('Supervising Administrative Officer');
    expect($employee->employment_status)->toBe('on_leave');
    expect($user->is_active)->toBeFalse();

    $auditTrail = AuditTrail::query()
        ->where('module', 'admin.users')
        ->where('event', 'updated')
        ->first();

    expect($auditTrail)->not->toBeNull();
    expect($auditTrail->new_values['employment_status'])->toBe('on_leave');
    expect($auditTrail->new_values['user_is_active'])->toBeFalse();
});

it('records an audit trail when role assignments are updated', function () {
    $admin = User::factory()->admin()->create();
    $employee = Employee::factory()->create([
        'assigned_role' => UserRole::Employee,
        'role_activation_code' => null,
    ]);

    $this->actingAs($admin)
        ->put(route('admin.role-assignments.update', $employee), [
            'assigned_role' => UserRole::Supervisor->value,
        ])
        ->assertRedirect(route('admin.role-assignments.index'));

    $auditTrail = AuditTrail::query()
        ->where('module', 'admin.role-assignments')
        ->where('event', 'updated')
        ->first();

    expect($auditTrail)->not->toBeNull();
    expect($auditTrail->new_values['assigned_role'])->toBe(UserRole::Supervisor->value);
    expect($auditTrail->new_values['role_activation_code'])->toStartWith('SPVR-');
});
