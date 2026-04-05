<?php

use App\Enums\UserRole;
use App\Models\Employee;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('seeds dummy employees and a standalone admin account', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Employee::count())->toBe(5);
    expect(User::count())->toBe(1);
    expect(User::where('role', UserRole::Admin)->exists())->toBeTrue();
    expect(User::where('role', UserRole::Admin)->value('employee_id'))->toBeNull();
    expect(Employee::where('assigned_role', UserRole::Supervisor)->value('role_activation_code'))->toBe('SPVR-2026-001');
    expect(Employee::where('assigned_role', UserRole::DeptHead)->value('role_activation_code'))->toBe('DHEAD-2026-001');
    expect(Employee::where('assigned_role', UserRole::Pmt)->value('role_activation_code'))->toBe('PMT-2026-001');
});

it('activates an employee account with employee number and gmail', function () {
    Storage::fake('public');

    $employee = Employee::factory()->create([
        'employee_number' => 'EMP-2026-101',
        'official_email' => 'mika.torres@agency.gov',
        'full_name' => 'Mika Torres',
        'assigned_role' => UserRole::Employee,
    ]);

    $response = $this->post(route('register.store'), [
        'auth_modal' => 'activation',
        'activation_id' => $employee->employee_number,
        'email' => $employee->official_email,
        'password' => 'Secret123',
        'password_confirmation' => 'Secret123',
        'profile_photo' => UploadedFile::fake()->image('avatar.jpg'),
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();

    $user = User::first();

    expect($user)->not->toBeNull();
    expect($user->employee_id)->toBe($employee->id);
    expect($user->role)->toBe(UserRole::Employee);
    expect($user->name)->toBe($employee->full_name);
    expect($user->email)->toBe($employee->official_email);
    expect($user->profile_photo_path)->not->toBeNull();

    Storage::disk('public')->assertExists($user->profile_photo_path);
});

it('activates a supervisor account with role activation code and gmail', function () {
    $employee = Employee::factory()->create([
        'employee_number' => 'EMP-2026-201',
        'official_email' => 'supervisor.one@agency.gov',
        'full_name' => 'Supervisor One',
        'assigned_role' => UserRole::Supervisor,
        'role_activation_code' => 'SPVR-2026-099',
        'role_activation_code_generated_at' => now(),
    ]);

    $response = $this->post(route('register.store'), [
        'auth_modal' => 'activation',
        'activation_id' => 'SPVR-2026-099',
        'email' => $employee->official_email,
        'password' => 'Secret123',
        'password_confirmation' => 'Secret123',
    ]);

    $response->assertRedirect(route('dashboard'));

    $user = User::first();

    expect($user->role)->toBe(UserRole::Supervisor);
    expect($employee->fresh()->role_activation_code)->toBeNull();
    expect($employee->fresh()->role_activation_code_generated_at)->toBeNull();
});

it('rejects activation when a managerial user uses employee number instead of role code', function () {
    $employee = Employee::factory()->create([
        'employee_number' => 'EMP-2026-301',
        'official_email' => 'manager@agency.gov',
        'assigned_role' => UserRole::DeptHead,
        'role_activation_code' => 'DHEAD-2026-055',
        'role_activation_code_generated_at' => now(),
    ]);

    $response = $this->from(route('welcome'))->post(route('register.store'), [
        'auth_modal' => 'activation',
        'activation_id' => $employee->employee_number,
        'email' => $employee->official_email,
        'password' => 'Secret123',
        'password_confirmation' => 'Secret123',
    ]);

    $response->assertRedirect(route('welcome'));
    $response->assertSessionHasErrors('activation_id');
    $this->assertGuest();
});

it('rejects activation for an unknown activation id', function () {
    $response = $this->from(route('welcome'))->post(route('register.store'), [
        'auth_modal' => 'activation',
        'activation_id' => 'UNKNOWN-2026-999',
        'email' => 'missing.employee@agency.gov',
        'password' => 'Secret123',
        'password_confirmation' => 'Secret123',
    ]);

    $response->assertRedirect(route('welcome'));
    $response->assertSessionHasErrors('activation_id');
    $this->assertGuest();
});

it('rejects activation when the gmail does not match the synced employee record', function () {
    $employee = Employee::factory()->create([
        'employee_number' => 'EMP-2026-111',
        'official_email' => 'elsa.ramos@agency.gov',
        'assigned_role' => UserRole::Employee,
    ]);

    $response = $this->from(route('welcome'))->post(route('register.store'), [
        'auth_modal' => 'activation',
        'activation_id' => $employee->employee_number,
        'email' => 'wrong.email@agency.gov',
        'password' => 'Secret123',
        'password_confirmation' => 'Secret123',
    ]);

    $response->assertRedirect(route('welcome'));
    $response->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('rejects reused managerial activation codes after activation', function () {
    $employee = Employee::factory()->create([
        'official_email' => 'pmt.one@agency.gov',
        'assigned_role' => UserRole::Pmt,
        'role_activation_code' => 'PMT-2026-011',
        'role_activation_code_generated_at' => now(),
    ]);

    $this->post(route('register.store'), [
        'auth_modal' => 'activation',
        'activation_id' => 'PMT-2026-011',
        'email' => $employee->official_email,
        'password' => 'Secret123',
        'password_confirmation' => 'Secret123',
    ])->assertRedirect(route('dashboard'));

    auth()->logout();

    $response = $this->from(route('welcome'))->post(route('register.store'), [
        'auth_modal' => 'activation',
        'activation_id' => 'PMT-2026-011',
        'email' => $employee->official_email,
        'password' => 'Secret123',
        'password_confirmation' => 'Secret123',
    ]);

    $response->assertRedirect(route('welcome'));
    $response->assertSessionHasErrors('activation_id');
    expect(User::count())->toBe(1);
});

it('logs in with the official gmail address', function () {
    $user = User::factory()->create([
        'password' => 'Secret123',
    ]);

    $response = $this->post(route('login.store'), [
        'auth_modal' => 'login',
        'login' => $user->email,
        'password' => 'Secret123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user->fresh());
});

it('logs in with the employee id', function () {
    $user = User::factory()->create([
        'password' => 'Secret123',
    ]);

    $response = $this->post(route('login.store'), [
        'auth_modal' => 'login',
        'login' => $user->employee->employee_number,
        'password' => 'Secret123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user->fresh());
});

it('rejects role activation codes as login identifiers', function () {
    $user = User::factory()->create([
        'password' => 'Secret123',
    ]);

    $user->employee->forceFill([
        'assigned_role' => UserRole::Supervisor,
        'role_activation_code' => 'SPVR-2026-222',
        'role_activation_code_generated_at' => now(),
    ])->save();

    $user->forceFill([
        'role' => UserRole::Supervisor,
    ])->save();

    $response = $this->from(route('welcome'))->post(route('login.store'), [
        'auth_modal' => 'login',
        'login' => 'SPVR-2026-222',
        'password' => 'Secret123',
    ]);

    $response->assertRedirect(route('welcome'));
    $response->assertSessionHasErrors('login');
    $this->assertGuest();
});

it('sends a password reset link for the official gmail address', function () {
    Notification::fake();

    $user = User::factory()->create();

    $response = $this->from(route('welcome'))->post(route('password.email'), [
        'auth_modal' => 'forgot',
        'email' => $user->email,
    ]);

    $response->assertRedirect(route('welcome'));
    $response->assertSessionHas('status');

    Notification::assertSentTo($user, ResetPasswordNotification::class);
});

it('rejects employee-number-only password reset requests', function () {
    Notification::fake();

    $user = User::factory()->create();

    $response = $this->from(route('welcome'))->post(route('password.email'), [
        'auth_modal' => 'forgot',
        'email' => $user->employee->employee_number,
    ]);

    $response->assertRedirect(route('welcome'));
    $response->assertSessionHasErrors('email');
    Notification::assertNothingSent();
});

it('shows the reset password page and updates the password', function () {
    $user = User::factory()->create([
        'password' => 'OldPassword1',
    ]);

    $token = Password::broker()->createToken($user);

    $this->get(route('password.reset', [
        'token' => $token,
        'email' => $user->email,
    ]))
        ->assertOk()
        ->assertSee('Reset Your Password');

    $response = $this->post(route('password.update'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'NewPassword1',
        'password_confirmation' => 'NewPassword1',
    ]);

    $response->assertRedirect(route('login'));

    expect(Hash::check('NewPassword1', $user->fresh()->password))->toBeTrue();
});

it('redirects guests away from the dashboard', function () {
    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});
