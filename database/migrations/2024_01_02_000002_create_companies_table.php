<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->string('company_name');

            $table->string('industry')->nullable();
            $table->string('size')->nullable();          // e.g. 1-10, 11-50
            $table->year('founded_year')->nullable();
            $table->string('website')->nullable();

            // Extra Profile Fields
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->string('location')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkedin')->nullable();

            $table->enum('status', [
                'active',
                'pending',
                'suspended'
            ])->default('active');

            $table->timestamps();
        });
        if (Schema::hasTable('companies')) {
            // Add missing columns if table already exists
            Schema::table('companies', function (Blueprint $table) {
                if (! Schema::hasColumn('companies', 'description')) {
                    $table->text('description')->nullable()->after('website');
                }
                if (! Schema::hasColumn('companies', 'logo')) {
                    $table->string('logo')->nullable()->after('description');
                }
                if (! Schema::hasColumn('companies', 'location')) {
                    $table->string('location')->nullable()->after('logo');
                }
                if (! Schema::hasColumn('companies', 'status')) {
                    $table->enum('status', ['active', 'pending', 'suspended'])->default('active')->after('location');
                }
                if (! Schema::hasColumn('companies', 'twitter')) {
                    $table->string('twitter')->nullable();
                }
                if (! Schema::hasColumn('companies', 'linkedin')) {
                    $table->string('linkedin')->nullable();
                }
            });
            return;
        }

        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('company_name');
            $table->string('industry')->nullable();
            $table->string('size')->nullable();         // e.g. "51-200"
            $table->year('founded_year')->nullable();
            $table->string('website')->nullable();
            $table->text('description')->nullable();
            $table->string('logo')->nullable();          // storage path
            $table->string('location')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkedin')->nullable();
            $table->enum('status', ['active', 'pending', 'suspended'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};