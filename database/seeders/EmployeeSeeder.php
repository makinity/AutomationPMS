<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Employee;
use App\Models\Office;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $offices = Office::query()
            ->whereIn('code', ['ICTU', 'HRMO', 'ODG'])
            ->get()
            ->keyBy('code');

        collect([
            [
                'employee_number' => 'EMP-2026-001',
                'official_email' => 'maria.santos@agency.gov',
                'full_name' => 'Maria Santos',
                'office_id' => $offices['ICTU']->id,
                'position_title' => 'Administrative Assistant III',
                'employment_status' => 'active',
                'hrms_synced_at' => now(),
                'assigned_role' => UserRole::Employee->value,
                'role_activation_code' => null,
                'role_activation_code_generated_at' => null,
            ],
            [
                'employee_number' => 'EMP-2026-002',
                'official_email' => 'juan.delacruz@agency.gov',
                'full_name' => 'Juan Dela Cruz',
                'office_id' => $offices['ICTU']->id,
                'position_title' => 'Supervising Administrative Officer',
                'employment_status' => 'active',
                'hrms_synced_at' => now(),
                'assigned_role' => UserRole::Supervisor->value,
                'role_activation_code' => 'SPVR-2026-001',
                'role_activation_code_generated_at' => now(),
            ],
            [
                'employee_number' => 'EMP-2026-003',
                'official_email' => 'ana.reyes@agency.gov',
                'full_name' => 'Ana Reyes',
                'office_id' => $offices['HRMO']->id,
                'position_title' => 'Department Head',
                'employment_status' => 'active',
                'hrms_synced_at' => now(),
                'assigned_role' => UserRole::DeptHead->value,
                'role_activation_code' => 'DHEAD-2026-001',
                'role_activation_code_generated_at' => now(),
            ],
            [
                'employee_number' => 'EMP-2026-004',
                'official_email' => 'carlo.garcia@agency.gov',
                'full_name' => 'Carlo Garcia',
                'office_id' => $offices['ODG']->id,
                'position_title' => 'Planning Officer IV',
                'employment_status' => 'active',
                'hrms_synced_at' => now(),
                'assigned_role' => UserRole::Pmt->value,
                'role_activation_code' => 'PMT-2026-001',
                'role_activation_code_generated_at' => now(),
            ],
            [
                'employee_number' => 'EMP-2026-005',
                'official_email' => 'liza.flores@agency.gov',
                'full_name' => 'Liza Flores',
                'office_id' => $offices['HRMO']->id,
                'position_title' => 'Administrative Officer II',
                'employment_status' => 'active',
                'hrms_synced_at' => now(),
                'assigned_role' => UserRole::Employee->value,
                'role_activation_code' => null,
                'role_activation_code_generated_at' => null,
            ],
        ])->each(fn (array $employee) => Employee::updateOrCreate(
            ['employee_number' => $employee['employee_number']],
            $employee,
        ));
    }
}
