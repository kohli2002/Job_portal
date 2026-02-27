<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (!Schema::hasColumn('users','resume')) {
                $table->string('resume')->nullable();
            }

            if (!Schema::hasColumn('users','skills')) {
                $table->string('skills')->nullable();
            }

            if (!Schema::hasColumn('users','bio')) {
                $table->text('bio')->nullable();
            }

            if (!Schema::hasColumn('users','avatar')) {
                $table->string('avatar')->nullable();
            }

            if (!Schema::hasColumn('users','location')) {
                $table->string('location')->nullable();
            }

            if (!Schema::hasColumn('users','linkedin')) {
                $table->string('linkedin')->nullable();
            }

            if (!Schema::hasColumn('users','portfolio')) {
                $table->string('portfolio')->nullable();
            }

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'resume',
                'skills',
                'bio',
                'avatar',
                'location',
                'linkedin',
                'portfolio'
            ]);
        });
    }
};