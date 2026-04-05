<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\Employee;
use App\Models\Office;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_number' => strtoupper(fake()->unique()->bothify('EMP-2026-###')),
            'official_email' => fake()->unique()->userName().'@agency.gov',
            'full_name' => fake()->name(),
            'office_id' => Office::factory(),
            'position_title' => fake()->jobTitle(),
            'employment_status' => 'active',
            'hrms_synced_at' => now(),
            'assigned_role' => UserRole::Employee,
            'role_activation_code' => null,
            'role_activation_code_generated_at' => null,
        ];
    }
}
