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
        Schema::create('damage_ticket_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('damage_ticket_id')->constrained('damage_tickets')->cascadeOnDelete();
            $table->string('photo_type', 20)->default('evidence'); // evidence, after_repair
            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->string('mime_type', 100);
            $table->unsignedInteger('file_size');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['damage_ticket_id', 'photo_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('damage_ticket_photos');
    }
};
