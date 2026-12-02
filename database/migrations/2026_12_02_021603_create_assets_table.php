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
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('inventory_code', 60)->unique();
            $table->uuid('qr_token')->unique();
            $table->string('name');
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('brand')->nullable();
            $table->string('serial_number')->nullable()->index();
            $table->string('funding_source', 30)->index(); // bos, apbd, komite, hibah, lainnya
            $table->unsignedSmallInteger('procurement_year')->index();
            $table->decimal('acquisition_cost', 15, 2)->default(0);
            $table->string('initial_condition', 30)->default('baik'); // baik, rusak_ringan, rusak_berat, hilang
            $table->string('current_condition', 30)->default('baik')->index(); // baik, rusak_ringan, rusak_berat, hilang
            $table->string('status', 30)->default('aktif')->index(); // aktif, dalam_perbaikan, afkir, hilang
            $table->string('photo_path')->nullable();
            $table->text('specifications')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['room_id', 'current_condition']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
