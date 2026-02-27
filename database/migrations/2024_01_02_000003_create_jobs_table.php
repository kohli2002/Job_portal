<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('jobs')) {
            return; // Already exists from previous migration
        }

        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->text('benefits')->nullable();
            $table->string('category');
            $table->string('type');                     // full-time, part-time, remote, contract
            $table->string('location');
            $table->string('experience')->nullable();   // e.g. "3-5 years"
            $table->string('skills')->nullable();       // comma-separated
            $table->unsignedBigInteger('salary_min')->nullable();
            $table->unsignedBigInteger('salary_max')->nullable();
            $table->unsignedInteger('vacancies')->default(1);
            $table->date('deadline')->nullable();
             $table->enum('status', ['open', 'closed'])
                  ->default('open');
    
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
