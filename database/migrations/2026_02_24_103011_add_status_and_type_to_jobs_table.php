<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {

            if (!Schema::hasColumn('jobs','category')) {
                $table->string('category')->nullable();
            }

            if (!Schema::hasColumn('jobs','type')) {
                $table->string('type')->nullable();
            }

            if (!Schema::hasColumn('jobs','status')) {
                $table->enum('status',['open','closed','draft'])
                      ->default('open');
            }

        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {

            $table->dropColumn(['category','type','status']);

        });
    }

};