<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {

            if (Schema::hasColumn('jobs', 'queue')) {
                $table->dropColumn('queue');
            }

            if (Schema::hasColumn('jobs', 'payload')) {
                $table->dropColumn('payload');
            }

            if (Schema::hasColumn('jobs', 'attempts')) {
                $table->dropColumn('attempts');
            }

            if (Schema::hasColumn('jobs', 'reserved_at')) {
                $table->dropColumn('reserved_at');
            }

            if (Schema::hasColumn('jobs', 'available_at')) {
                $table->dropColumn('available_at');
            }

        });
    }

    public function down(): void
    {
        // Not restoring queue columns
    }
};