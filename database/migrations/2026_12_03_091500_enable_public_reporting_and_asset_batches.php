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
        Schema::table('damage_tickets', function (Blueprint $table): void {
            $table->dropForeign(['reporter_id']);
            $table->unsignedBigInteger('reporter_id')->nullable()->change();
            $table->foreign('reporter_id')->references('id')->on('users')->nullOnDelete();

            $table->string('reporter_name', 120)->nullable()->after('reporter_id');
            $table->string('reporter_unit', 120)->nullable()->after('reporter_name');
            $table->string('reporter_phone', 40)->nullable()->after('reporter_unit');
        });

        Schema::table('assets', function (Blueprint $table): void {
            $table->string('batch_code', 40)->nullable()->index()->after('inventory_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table): void {
            $table->dropIndex(['batch_code']);
            $table->dropColumn('batch_code');
        });

        Schema::table('damage_tickets', function (Blueprint $table): void {
            $table->dropForeign(['reporter_id']);
            $table->dropColumn(['reporter_name', 'reporter_unit', 'reporter_phone']);
            $table->unsignedBigInteger('reporter_id')->nullable(false)->change();
            $table->foreign('reporter_id')->references('id')->on('users')->restrictOnDelete();
        });
    }
};

