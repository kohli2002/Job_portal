<?php
// FILE: database/migrations/2024_01_04_000001_add_preferences_to_users_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'job_alerts')) {
                $table->text('job_alerts')->nullable()->after('portfolio');
            }
            if (! Schema::hasColumn('users', 'preferences')) {
                $table->text('preferences')->nullable()->after('job_alerts');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['job_alerts', 'preferences']);
        });
    }
};