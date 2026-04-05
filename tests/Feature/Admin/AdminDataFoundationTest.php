<?php

use App\Models\ActivationCredentialLog;
use App\Models\AuditTrail;
use App\Models\Employee;
use App\Models\HrmsSyncBatch;
use App\Models\HrmsSyncBatchRow;
use App\Models\Office;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

it('creates the admin foundation tables and columns', function () {
    expect(Schema::hasTable('offices'))->toBeTrue();
    expect(Schema::hasTable('hrms_sync_batches'))->toBeTrue();
    expect(Schema::hasTable('hrms_sync_batch_rows'))->toBeTrue();
    expect(Schema::hasTable('activation_credential_logs'))->toBeTrue();
    expect(Schema::hasTable('audit_trails'))->toBeTrue();

    expect(Schema::hasColumns('employees', [
        'office_id',
        'position_title',
        'employment_status',
        'hrms_synced_at',
    ]))->toBeTrue();

    expect(Schema::hasColumns('users', [
        'is_active',
        'activated_at',
        'last_login_at',
    ]))->toBeTrue();
});

it('seeds offices and employees with admin management metadata', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Office::count())->toBe(3);
    expect(Employee::count())->toBe(5);
    expect(User::where('email', 'admin@agency.gov')->exists())->toBeTrue();
    expect(Employee::query()->whereNull('office_id')->count())->toBe(0);
    expect(Employee::query()->whereNull('position_title')->count())->toBe(0);
    expect(Employee::query()->whereNull('hrms_synced_at')->count())->toBe(0);
});

it('stores admin audit, credential, and hrms sync records', function () {
    $admin = User::factory()->admin()->create();
    $employee = Employee::factory()->create();

    $batch = HrmsSyncBatch::create([
        'operation' => 'import',
        'sync_year' => 2026,
        'sync_semester' => '1st',
        'initiated_by_user_id' => $admin->id,
        'source_name' => 'hrms-sem1.xlsx',
        'status' => 'completed',
        'total_rows' => 1,
        'processed_rows' => 1,
        'successful_rows' => 1,
        'failed_rows' => 0,
        'started_at' => now()->subMinute(),
        'completed_at' => now(),
    ]);

    $row = HrmsSyncBatchRow::create([
        'hrms_sync_batch_id' => $batch->id,
        'employee_id' => $employee->id,
        'employee_number' => $employee->employee_number,
        'official_email' => $employee->official_email,
        'full_name' => $employee->full_name,
        'office_code' => $employee->office?->code,
        'office_name' => $employee->office?->name,
        'position_title' => $employee->position_title,
        'action' => 'updated',
        'payload' => ['source' => 'hrms'],
    ]);

    $credentialLog = ActivationCredentialLog::create([
        'employee_id' => $employee->id,
        'sent_by_user_id' => $admin->id,
        'recipient_email' => $employee->official_email,
        'activation_identifier' => $employee->role_activation_code ?? $employee->employee_number,
        'status' => 'sent',
        'sent_at' => now(),
    ]);

    $auditTrail = AuditTrail::create([
        'actor_user_id' => $admin->id,
        'module' => 'admin',
        'event' => 'role.assignments.updated',
        'auditable_type' => Employee::class,
        'auditable_id' => $employee->id,
        'description' => 'Updated role assignments.',
        'new_values' => ['assigned_role' => $employee->assigned_role->value],
        'occurred_at' => now(),
    ]);

    expect($batch->rows)->toHaveCount(1);
    expect($row->employee?->is($employee))->toBeTrue();
    expect($credentialLog->sentBy?->is($admin))->toBeTrue();
    expect($auditTrail->actor?->is($admin))->toBeTrue();
});

it('blocks inactive users from logging in and records last login for active users', function () {
    $inactiveUser = User::factory()->create([
        'password' => 'Secret123',
        'is_active' => false,
    ]);

    $this->from(route('welcome'))
        ->post(route('login.store'), [
            'auth_modal' => 'login',
            'login' => $inactiveUser->email,
            'password' => 'Secret123',
        ])
        ->assertRedirect(route('welcome'))
        ->assertSessionHasErrors('login');

    $this->assertGuest();

    $activeUser = User::factory()->create([
        'password' => 'Secret123',
        'last_login_at' => null,
    ]);

    $this->post(route('login.store'), [
        'auth_modal' => 'login',
        'login' => $activeUser->email,
        'password' => 'Secret123',
    ])->assertRedirect(route('dashboard'));

    expect($activeUser->fresh()->last_login_at)->not->toBeNull();
});
