<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {

            if (!Schema::hasColumn('jobs','experience')) {
                $table->string('experience')->nullable()->after('location');
            }

            if (!Schema::hasColumn('jobs','requirements')) {
                $table->text('requirements')->nullable()->after('experience');
            }

            if (!Schema::hasColumn('jobs','benefits')) {
                $table->text('benefits')->nullable()->after('requirements');
            }

            if (!Schema::hasColumn('jobs','skills')) {
                $table->text('skills')->nullable()->after('benefits');
            }

            if (!Schema::hasColumn('jobs','salary_min')) {
                $table->integer('salary_min')->nullable()->after('skills');
            }

            if (!Schema::hasColumn('jobs','salary_max')) {
                $table->integer('salary_max')->nullable()->after('salary_min');
            }

            if (!Schema::hasColumn('jobs','vacancies')) {
                $table->integer('vacancies')->default(1)->after('salary_max');
            }

            if (!Schema::hasColumn('jobs','deadline')) {
                $table->date('deadline')->nullable()->after('vacancies');
            }

        });
    }

    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn([
                'experience',
                'requirements',
                'benefits',
                'skills',
                'salary_min',
                'salary_max',
                'vacancies',
                'deadline',
            ]);
        });
    }
};