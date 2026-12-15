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
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('practice_area_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->longText('name');
            $table->longText('email');
            $table->longText('phone')->nullable();
            $table->string('meeting_mode', 30)->nullable();
            $table->longText('case_summary');
            $table->longText('internal_notes')->nullable();
            $table->string('status', 30)->default('new')->index();
            $table->timestamp('consent_at');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('availability_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lawyer_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('weekday');
            $table->time('starts_at');
            $table->time('ends_at');
            $table->unsignedSmallInteger('slot_duration_minutes')->default(30);
            $table->unsignedSmallInteger('capacity')->default(1);
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['lawyer_id', 'weekday', 'is_active']);
        });

        Schema::create('availability_exceptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lawyer_id')->nullable()->constrained()->nullOnDelete();
            $table->date('exception_date');
            $table->time('starts_at')->nullable();
            $table->time('ends_at')->nullable();
            $table->boolean('is_available')->default(false);
            $table->json('label')->nullable();
            $table->timestamps();
            $table->index(['lawyer_id', 'exception_date']);
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('general')->index();
            $table->foreignId('lawyer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('practice_area_id')->nullable()->constrained()->nullOnDelete();
            $table->longText('name');
            $table->longText('email');
            $table->longText('phone')->nullable();
            $table->string('meeting_mode', 30);
            $table->timestamp('starts_at')->nullable();
            $table->json('preferred_slots')->nullable();
            $table->string('timezone', 64)->default('Asia/Jakarta');
            $table->longText('case_summary')->nullable();
            $table->longText('internal_notes')->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->timestamp('consent_at');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['lawyer_id', 'starts_at']);
        });

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained('job_postings')->cascadeOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->longText('name');
            $table->longText('email');
            $table->longText('phone')->nullable();
            $table->longText('cover_letter')->nullable();
            $table->string('status', 30)->default('submitted')->index();
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->longText('name');
            $table->longText('email');
            $table->longText('phone')->nullable();
            $table->longText('message');
            $table->string('status', 30)->default('new')->index();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->longText('internal_notes')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->longText('email');
            $table->char('email_hash', 64)->unique();
            $table->char('confirmation_token_hash', 64)->nullable()->unique();
            $table->string('locale', 5)->default('id');
            $table->string('status', 20)->default('pending')->index();
            $table->timestamp('consent_at');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('availability_exceptions');
        Schema::dropIfExists('availability_rules');
        Schema::dropIfExists('consultations');
    }
};
