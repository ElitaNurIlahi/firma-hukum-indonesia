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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->string('slug_id')->unique();
            $table->string('slug_en')->unique();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->string('slug_id')->unique();
            $table->string('slug_en')->unique();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('practice_areas', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->string('slug_id')->unique();
            $table->string('slug_en')->unique();
            $table->json('summary')->nullable();
            $table->json('content')->nullable();
            $table->json('services')->nullable();
            $table->json('faqs')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lawyers', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->string('slug_id')->unique();
            $table->string('slug_en')->unique();
            $table->json('position');
            $table->json('bio')->nullable();
            $table->json('education')->nullable();
            $table->json('experience')->nullable();
            $table->json('memberships')->nullable();
            $table->json('languages')->nullable();
            $table->string('public_email')->nullable();
            $table->string('public_phone')->nullable();
            $table->boolean('accepts_direct_booking')->default(false);
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lawyer_practice_area', function (Blueprint $table) {
            $table->foreignId('lawyer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('practice_area_id')->constrained()->cascadeOnDelete();
            $table->primary(['lawyer_id', 'practice_area_id']);
        });

        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->string('website')->nullable();
            $table->string('display_mode', 20)->default('name_only');
            $table->timestamp('consent_at')->nullable();
            $table->boolean('is_active')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->json('quote');
            $table->json('person_name');
            $table->json('person_role')->nullable();
            $table->timestamp('consent_at')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('awards', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->json('issuer');
            $table->unsignedSmallInteger('award_year');
            $table->string('source_url')->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('practice_area_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->json('title');
            $table->string('slug_id')->unique();
            $table->string('slug_en')->unique();
            $table->json('summary')->nullable();
            $table->json('content');
            $table->boolean('is_anonymized')->default(true);
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('insights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('title');
            $table->string('slug_id')->unique();
            $table->string('slug_en')->unique();
            $table->json('excerpt')->nullable();
            $table->json('content');
            $table->string('status', 20)->default('draft')->index();
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('insight_tag', function (Blueprint $table) {
            $table->foreignId('insight_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['insight_id', 'tag_id']);
        });

        Schema::create('insight_practice_area', function (Blueprint $table) {
            $table->foreignId('insight_id')->constrained()->cascadeOnDelete();
            $table->foreignId('practice_area_id')->constrained()->cascadeOnDelete();
            $table->primary(['insight_id', 'practice_area_id']);
        });

        Schema::create('insight_lawyer', function (Blueprint $table) {
            $table->foreignId('insight_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lawyer_id')->constrained()->cascadeOnDelete();
            $table->primary(['insight_id', 'lawyer_id']);
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->string('slug_id')->unique();
            $table->string('slug_en')->unique();
            $table->json('excerpt')->nullable();
            $table->json('content');
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('home_sections', function (Blueprint $table) {
            $table->id();
            $table->string('block_type', 80);
            $table->json('content');
            $table->json('settings')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_enabled')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->string('slug_id')->unique();
            $table->string('slug_en')->unique();
            $table->json('summary')->nullable();
            $table->json('description');
            $table->json('requirements')->nullable();
            $table->json('location')->nullable();
            $table->string('employment_type', 40)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('closes_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('offices', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->json('address');
            $table->json('opening_hours')->nullable();
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('directions_url')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_active')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offices');
        Schema::dropIfExists('job_postings');
        Schema::dropIfExists('home_sections');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('insight_lawyer');
        Schema::dropIfExists('insight_practice_area');
        Schema::dropIfExists('insight_tag');
        Schema::dropIfExists('insights');
        Schema::dropIfExists('case_studies');
        Schema::dropIfExists('awards');
        Schema::dropIfExists('testimonials');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('lawyer_practice_area');
        Schema::dropIfExists('lawyers');
        Schema::dropIfExists('practice_areas');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('categories');
    }
};
