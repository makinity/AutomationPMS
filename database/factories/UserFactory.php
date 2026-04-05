<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->name();
        $email = fake()->unique()->userName().'@agency.gov';

        return [
            'employee_id' => Employee::factory()->state([
                'full_name' => $name,
                'official_email' => $email,
                'assigned_role' => UserRole::Employee,
            ]),
            'name' => $name,
            'email' => $email,
            'role' => UserRole::Employee,
            'is_active' => true,
            'activated_at' => now(),
            'last_login_at' => null,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'profile_photo_path' => null,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user is an administrator.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'employee_id' => null,
            'role' => UserRole::Admin,
            'name' => 'System Admin',
            'email' => 'admin@agency.gov',
            'is_active' => true,
            'activated_at' => now(),
        ]);
    }
}
