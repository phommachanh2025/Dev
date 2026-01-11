<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Job Postings Table
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->string('department');
            $table->string('position_type'); // Full-time, Part-time, Contract
            $table->decimal('salary_min', 12, 2)->nullable();
            $table->decimal('salary_max', 12, 2)->nullable();
            $table->string('currency')->default('USD');
            $table->date('posted_date');
            $table->date('closing_date')->nullable();
            $table->string('status')->default('active'); // active, closed, archived
            $table->integer('vacancy_count')->default(1);
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        // Candidates Table
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->text('summary')->nullable();
            $table->string('location');
            $table->string('current_position')->nullable();
            $table->string('experience_years')->nullable();
            $table->string('qualification_level'); // High School, Bachelor, Master, PhD
            $table->text('skills')->nullable();
            $table->string('source'); // Job board, Referral, Direct, LinkedIn
            $table->string('status')->default('new'); // new, screening, shortlisted, interviewed, offered, hired, rejected
            $table->text('notes')->nullable();
            $table->string('resume_path')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Job Applications Table
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_posting_id')->constrained('job_postings')->onDelete('cascade');
            $table->foreignId('candidate_id')->constrained('candidates')->onDelete('cascade');
            $table->string('status')->default('applied'); // applied, screening, interview, offer, hired, rejected
            $table->text('application_notes')->nullable();
            $table->date('applied_date');
            $table->date('interview_date')->nullable();
            $table->text('interview_feedback')->nullable();
            $table->string('interview_rating')->nullable(); // 1-5 stars
            $table->decimal('offered_salary', 12, 2)->nullable();
            $table->date('offer_date')->nullable();
            $table->date('offer_expiry')->nullable();
            $table->string('offer_status')->nullable(); // pending, accepted, rejected
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->date('reviewed_date')->nullable();
            $table->timestamps();
            $table->unique(['job_posting_id', 'candidate_id']);
        });

        // Interview Feedback Table
        Schema::create('interview_feedbacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_application_id')->constrained('job_applications')->onDelete('cascade');
            $table->foreignId('interviewer_id')->constrained('users')->onDelete('cascade');
            $table->text('technical_skills_feedback')->nullable();
            $table->text('soft_skills_feedback')->nullable();
            $table->text('cultural_fit_feedback')->nullable();
            $table->integer('overall_rating'); // 1-5
            $table->string('recommendation'); // recommend, maybe, not_recommend
            $table->text('notes')->nullable();
            $table->timestamp('interview_at');
            $table->timestamps();
        });

        // Multi-tenancy Support Table
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('domain')->unique()->nullable();
            $table->text('settings')->nullable(); // JSON
            $table->string('status')->default('active');
            $table->date('subscription_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Tenant Users Pivot Table
        Schema::create('tenant_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('role')->default('user');
            $table->timestamps();
            $table->unique(['tenant_id', 'user_id']);
        });

        // Email Notifications Table
        Schema::create('email_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // resignation_submitted, exit_interview, settlement, job_posting, application_status
            $table->string('recipient_email');
            $table->string('subject');
            $table->longText('body');
            $table->morphs('notifiable');
            $table->string('status')->default('pending'); // pending, sent, failed
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->integer('retry_count')->default(0);
            $table->timestamps();
        });

        // PDF Documents Table
        Schema::create('pdf_documents', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // settlement_letter, offer_letter, termination_letter, experience_cert
            $table->morphs('documentable');
            $table->string('file_path');
            $table->string('file_name');
            $table->string('status')->default('generated'); // generated, sent, viewed
            $table->timestamp('generated_at');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->timestamps();
        });

        // Reports Table
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // employee_turnover, recruitment_pipeline, salary_analysis, exit_analysis
            $table->text('description')->nullable();
            $table->json('filters')->nullable();
            $table->string('format')->default('pdf'); // pdf, excel, json
            $table->string('file_path')->nullable();
            $table->foreignId('generated_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('generated_at');
            $table->timestamps();
            $table->softDeletes();
        });

        // Backup Records Table
        Schema::create('backup_records', function (Blueprint $table) {
            $table->id();
            $table->string('backup_name');
            $table->string('file_path');
            $table->string('type')->default('full'); // full, incremental
            $table->integer('file_size'); // in bytes
            $table->string('status')->default('completed'); // pending, completed, failed
            $table->text('error_message')->nullable();
            $table->timestamp('backed_up_at');
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // Restore History Table
        Schema::create('restore_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('backup_record_id')->constrained('backup_records')->onDelete('cascade');
            $table->string('status')->default('pending'); // pending, in_progress, completed, failed
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->text('error_message')->nullable();
            $table->foreignId('restored_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        // API Tokens for Multi-tenancy
        Schema::create('api_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->onDelete('cascade');
            $table->string('name');
            $table->text('token')->unique();
            $table->json('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_tokens');
        Schema::dropIfExists('restore_history');
        Schema::dropIfExists('backup_records');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('pdf_documents');
        Schema::dropIfExists('email_notifications');
        Schema::dropIfExists('tenant_users');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('interview_feedbacks');
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('candidates');
        Schema::dropIfExists('job_postings');
    }
};
