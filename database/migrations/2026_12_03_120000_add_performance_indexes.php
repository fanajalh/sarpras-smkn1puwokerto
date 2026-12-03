<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table): void {
            $table->index(['status', 'procurement_year'], 'assets_status_year_idx');
            $table->index(['status', 'funding_source'], 'assets_status_funding_idx');
        });

        Schema::table('damage_tickets', function (Blueprint $table): void {
            $table->index(['status', 'completed_at'], 'tickets_status_completed_idx');
            $table->index(['urgency', 'status'], 'tickets_urgency_status_idx');
        });

        Schema::table('maintenance_tasks', function (Blueprint $table): void {
            $table->index('assigned_at', 'tasks_assigned_at_idx');
            $table->index(['status', 'completed_at'], 'tasks_status_completed_idx');
        });

        Schema::table('rooms', function (Blueprint $table): void {
            $table->index(['is_active', 'last_feasibility_status'], 'rooms_active_feasibility_idx');
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table): void {
            $table->dropIndex('assets_status_year_idx');
            $table->dropIndex('assets_status_funding_idx');
        });

        Schema::table('damage_tickets', function (Blueprint $table): void {
            $table->dropIndex('tickets_status_completed_idx');
            $table->dropIndex('tickets_urgency_status_idx');
        });

        Schema::table('maintenance_tasks', function (Blueprint $table): void {
            $table->dropIndex('tasks_assigned_at_idx');
            $table->dropIndex('tasks_status_completed_idx');
        });

        Schema::table('rooms', function (Blueprint $table): void {
            $table->dropIndex('rooms_active_feasibility_idx');
        });
    }
};

