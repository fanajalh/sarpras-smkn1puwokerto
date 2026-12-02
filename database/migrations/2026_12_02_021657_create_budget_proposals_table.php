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
        Schema::create('budget_proposals', function (Blueprint $table) {
            $table->id();
            $table->string('proposal_number', 50)->unique();
            $table->unsignedSmallInteger('fiscal_year')->index();
            $table->string('proposal_type', 30)->index(); // pengadaan_baru, rehabilitasi_ruang, penggantian_aset
            $table->foreignId('department_id')->constrained('departments')->restrictOnDelete();
            $table->foreignId('proposer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->nullOnDelete();
            $table->foreignId('asset_id')->nullable()->constrained('assets')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('volume', 10, 2)->default(1);
            $table->string('unit', 30)->default('unit');
            $table->decimal('estimated_unit_cost', 15, 2)->default(0);
            $table->decimal('estimated_total_cost', 15, 2)->default(0);
            $table->string('planned_funding_source', 30); // bos, apbd, komite, hibah, lainnya
            $table->string('priority', 10)->default('P2')->index(); // P1, P2, P3
            $table->string('status', 30)->default('diajukan')->index(); // diajukan, direview, disetujui, ditolak, direalisasikan
            $table->decimal('approved_amount', 15, 2)->nullable();
            $table->text('revision_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('realized_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['fiscal_year', 'status']);
            $table->index(['department_id', 'fiscal_year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_proposals');
    }
};
