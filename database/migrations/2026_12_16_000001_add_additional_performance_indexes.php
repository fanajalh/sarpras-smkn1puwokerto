<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('activity_log')) {
            Schema::table('activity_log', function (Blueprint $table): void {
                $table->index(['created_at', 'id'], 'activity_log_created_id_idx');
            });
        }

        Schema::table('assets', function (Blueprint $table): void {
            $table->index(['deleted_at', 'inventory_code'], 'assets_deleted_code_idx');
        });

        Schema::table('damage_tickets', function (Blueprint $table): void {
            $table->index(['deleted_at', 'reported_at'], 'tickets_deleted_reported_idx');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('activity_log')) {
            Schema::table('activity_log', function (Blueprint $table): void {
                $table->dropIndex('activity_log_created_id_idx');
            });
        }

        Schema::table('assets', function (Blueprint $table): void {
            $table->dropIndex('assets_deleted_code_idx');
        });

        Schema::table('damage_tickets', function (Blueprint $table): void {
            $table->dropIndex('tickets_deleted_reported_idx');
        });
    }
};
