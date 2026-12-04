<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table): void {
            $table->json('photo_paths')->nullable()->after('photo_path');
        });

        Schema::table('room_checks', function (Blueprint $table): void {
            $table->json('photo_paths')->nullable()->after('photo_path');
        });

        Schema::table('asset_checks', function (Blueprint $table): void {
            $table->json('photo_paths')->nullable()->after('photo_path');
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table): void {
            $table->dropColumn('photo_paths');
        });

        Schema::table('room_checks', function (Blueprint $table): void {
            $table->dropColumn('photo_paths');
        });

        Schema::table('asset_checks', function (Blueprint $table): void {
            $table->dropColumn('photo_paths');
        });
    }
};

