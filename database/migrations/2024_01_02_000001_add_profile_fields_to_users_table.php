<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone',20)->nullable()->after('email');
            }

            if (! Schema::hasColumn('users', 'category')) {
                $table->string('category')->nullable()->after('phone');
            }

            if (! Schema::hasColumn('users', 'resume')) {
                $table->string('resume')->nullable()->after('category');
            }

            if (! Schema::hasColumn('users', 'skills')) {
                $table->string('skills')->nullable()->after('resume');
            }

            if (! Schema::hasColumn('users', 'bio')) {
                $table->text('bio')->nullable()->after('skills');
            }

            if (! Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('bio');
            }

            if (! Schema::hasColumn('users', 'location')) {
                $table->string('location')->nullable()->after('avatar');
            }

            if (! Schema::hasColumn('users', 'linkedin')) {
                $table->string('linkedin')->nullable()->after('location');
            }

            if (! Schema::hasColumn('users', 'portfolio')) {
                $table->string('portfolio')->nullable()->after('linkedin');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'category',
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