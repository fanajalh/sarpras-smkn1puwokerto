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
        Schema::create('asset_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monitoring_period_id')->constrained('monitoring_periods')->restrictOnDelete();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->foreignId('checked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('previous_condition', 30)->nullable(); // baik, rusak_ringan, rusak_berat, hilang
            $table->string('condition', 30)->index(); // baik, rusak_ringan, rusak_berat, hilang
            $table->boolean('is_degraded')->default(false)->index();
            $table->text('notes')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamp('checked_at')->useCurrent();
            $table->timestamps();

            $table->unique(['monitoring_period_id', 'asset_id']);
            $table->index(['monitoring_period_id', 'room_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_checks');
    }
};
