<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {

            if (!Schema::hasColumn('jobs','title')) {
                $table->string('title');
            }

            if (!Schema::hasColumn('jobs','description')) {
                $table->text('description');
            }

            if (!Schema::hasColumn('jobs','category')) {
                $table->string('category')->nullable();
            }

            if (!Schema::hasColumn('jobs','type')) {
                $table->string('type')->nullable();
            }

            if (!Schema::hasColumn('jobs','location')) {
                $table->string('location')->nullable();
            }

            if (!Schema::hasColumn('jobs','experience')) {
                $table->string('experience')->nullable();
            }

            if (!Schema::hasColumn('jobs','salary_min')) {
                $table->integer('salary_min')->nullable();
            }

            if (!Schema::hasColumn('jobs','salary_max')) {
                $table->integer('salary_max')->nullable();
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

            $table->dropColumn([
                'title',
                'description',
                'category',
                'type',
                'location',
                'experience',
                'salary_min',
                'salary_max',
                'status'
            ]);

        });
    }

};