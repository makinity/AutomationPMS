<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $legacyAdmin = User::query()
            ->where('email', 'admin@gmail.com')
            ->where('role', UserRole::Admin->value)
            ->first();

        if ($legacyAdmin && ! User::query()->where('email', 'admin@agency.gov')->exists()) {
            $legacyAdmin->forceFill([
                'email' => 'admin@agency.gov',
            ])->save();
        }

        User::query()
            ->where('email', 'admin@gmail.com')
            ->where('role', UserRole::Admin->value)
            ->delete();

        User::updateOrCreate(
            ['email' => 'admin@agency.gov'],
            [
                'employee_id' => null,
                'name' => 'System Admin',
                'role' => UserRole::Admin->value,
                'is_active' => true,
                'activated_at' => now(),
                'last_login_at' => null,
                'email_verified_at' => now(),
                'password' => 'Admin123',
                'profile_photo_path' => null,
            ],
        );
    }
}
