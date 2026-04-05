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
        Schema::create('hrms_sync_batch_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hrms_sync_batch_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('employee_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->string('employee_number');
            $table->string('official_email')->nullable();
            $table->string('full_name')->nullable();
            $table->string('office_code')->nullable();
            $table->string('office_name')->nullable();
            $table->string('position_title')->nullable();
            $table->string('action');
            $table->text('message')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();

            $table->index(['hrms_sync_batch_id', 'employee_number'], 'hrms_sync_rows_batch_employee_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hrms_sync_batch_rows');
    }
};
