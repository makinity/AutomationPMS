<?php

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
            $table->foreignId('office_id')
                ->nullable()
                ->after('full_name')
                ->constrained()
                ->nullOnDelete();
            $table->string('position_title')->nullable()->after('office_id');
            $table->string('employment_status')->default('active')->after('position_title');
            $table->timestamp('hrms_synced_at')->nullable()->after('employment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropConstrainedForeignId('office_id');
            $table->dropColumn([
                'position_title',
                'employment_status',
                'hrms_synced_at',
            ]);
        });
    }
};
