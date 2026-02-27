<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {

            $table->id();

            $table->foreignId('job_id')
                  ->constrained('jobs')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->text('cover_letter')->nullable();
            $table->string('resume')->nullable();

            $table->enum('status', [
                'pending',
                'shortlisted',
                'interviewed',
                'hired',
                'rejected'
            ])->default('pending');

            $table->text('notes')->nullable();
            $table->timestamp('viewed_at')->nullable();

            $table->unique(['job_id', 'user_id']); // prevent duplicate apply

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};