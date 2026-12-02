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
        Schema::create('maintenance_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('damage_ticket_id')->unique()->constrained('damage_tickets')->cascadeOnDelete();
            $table->foreignId('assigned_by')->constrained('users')->restrictOnDelete();
            $table->string('assignee_type', 20)->default('internal'); // internal, vendor
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('vendor_name')->nullable();
            $table->string('vendor_contact', 100)->nullable();
            $table->text('work_instructions')->nullable();
            $table->date('due_date')->nullable()->index();
            $table->string('status', 30)->default('ditugaskan')->index(); // ditugaskan, dikerjakan, selesai, dibatalkan
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->text('action_notes')->nullable();
            $table->string('after_photo_path')->nullable();
            $table->string('final_condition', 30)->nullable(); // baik, rusak_ringan, rusak_berat, hilang
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->timestamp('assigned_at')->useCurrent();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['technician_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_tasks');
    }
};
