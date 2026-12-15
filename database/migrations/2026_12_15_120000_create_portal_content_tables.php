<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('legal_documents', function (Blueprint $table) {
            $table->id();
            $table->string('collection', 30)->index();
            $table->string('number');
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('type');
            $table->json('legal_status');
            $table->json('summary');
            $table->unsignedSmallInteger('year');
            $table->date('issued_at');
            $table->string('source_url', 2048)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('is_sample')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('regulatory_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_document_id')->nullable()->constrained()->nullOnDelete();
            $table->json('title');
            $table->json('area');
            $table->string('impact', 10)->default('mid');
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('is_sample')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('clinic_categories', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('clinic_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinic_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('legal_document_id')->nullable()->constrained()->nullOnDelete();
            $table->json('title');
            $table->string('slug')->unique();
            $table->json('excerpt');
            $table->json('content');
            $table->text('legal_basis')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_sample')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('format');
            $table->json('location')->nullable();
            $table->dateTime('starts_at')->index();
            $table->string('registration_url', 2048)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('is_sample')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('topic');
            $table->json('level');
            $table->unsignedSmallInteger('modules')->default(1);
            $table->string('registration_url', 2048)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('is_sample')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('analysis_series', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('summary');
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        // Only texts that differ from lang/{locale}/portal.php are stored.
        Schema::create('site_texts', function (Blueprint $table) {
            $table->id();
            $table->string('locale', 5);
            $table->string('key', 150);
            $table->json('value');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['locale', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['site_texts', 'analysis_series', 'courses', 'events', 'clinic_questions', 'clinic_categories', 'regulatory_updates', 'legal_documents'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
