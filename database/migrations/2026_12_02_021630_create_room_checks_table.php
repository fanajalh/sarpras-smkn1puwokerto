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
        Schema::create('room_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monitoring_period_id')->constrained('monitoring_periods')->restrictOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->foreignId('checked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('roof_condition', 30)->default('baik'); // baik, rusak_ringan, rusak_berat
            $table->string('wall_condition', 30)->default('baik');
            $table->string('floor_condition', 30)->default('baik');
            $table->string('door_window_condition', 30)->default('baik');
            $table->string('electrical_condition', 30)->default('baik');
            $table->string('ventilation_condition', 30)->default('baik');
            $table->string('furniture_condition', 30)->default('baik');
            $table->json('extra_components')->nullable();
            $table->decimal('feasibility_score', 5, 2)->default(100);
            $table->string('feasibility_status', 30)->default('layak')->index(); // layak, perlu_perhatian, rusak_berat
            $table->text('notes')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamp('checked_at')->useCurrent();
            $table->timestamps();

            $table->unique(['monitoring_period_id', 'room_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_checks');
    }
};
