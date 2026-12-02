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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained('buildings')->restrictOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('pic_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('code', 50)->unique();
            $table->uuid('qr_token')->unique();
            $table->string('name');
            $table->unsignedSmallInteger('floor')->default(1);
            $table->string('type', 30)->index(); // kelas, lab, bengkel, kantor, gudang, lainnya
            $table->decimal('area_sqm', 8, 2)->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->decimal('last_feasibility_score', 5, 2)->nullable();
            $table->string('last_feasibility_status', 30)->nullable()->index(); // layak, perlu_perhatian, rusak_berat
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['building_id', 'floor']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
