<?php

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->string('assigned_role')
                ->default(UserRole::Employee->value)
                ->after('full_name');
            $table->string('role_activation_code')
                ->nullable()
                ->unique()
                ->after('assigned_role');
            $table->timestamp('role_activation_code_generated_at')
                ->nullable()
                ->after('role_activation_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'assigned_role',
                'role_activation_code',
                'role_activation_code_generated_at',
            ]);
        });
    }
};
