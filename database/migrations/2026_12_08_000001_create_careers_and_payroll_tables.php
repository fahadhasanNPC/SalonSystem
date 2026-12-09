<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pay details live on the existing team table.
        Schema::table('employees', function (Blueprint $table) {
            $table->decimal('monthly_salary', 10, 2)->nullable()->after('role');
            $table->date('joined_on')->nullable()->after('monthly_salary');
            $table->boolean('is_active')->default(true)->after('joined_on');
        });

        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salon_id')->constrained()->cascadeOnDelete();
            $table->string('title', 120);
            $table->string('employment_type', 20)->default('full_time');
            $table->string('location', 200)->nullable();
            $table->decimal('salary_min', 10, 2)->nullable();
            $table->decimal('salary_max', 10, 2)->nullable();
            $table->unsignedSmallInteger('openings')->default(1);
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->text('benefits')->nullable();
            $table->date('closes_on')->nullable();
            $table->string('status', 10)->default('open'); // open | closed | draft
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_posting_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 100);
            $table->string('email', 150);
            $table->string('phone', 30)->nullable();
            $table->text('message')->nullable();
            $table->string('cv_path')->nullable();
            $table->string('status', 15)->default('new'); // new | shortlisted | interview | hired | rejected
            $table->text('owner_note')->nullable();
            $table->timestamps();

            $table->unique(['job_posting_id', 'email']);
        });

        Schema::create('salary_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salon_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('period', 7); // YYYY-MM
            $table->decimal('base_amount', 10, 2);
            $table->decimal('bonus', 10, 2)->default(0);
            $table->decimal('deduction', 10, 2)->default(0);
            $table->decimal('net_amount', 10, 2);
            $table->string('status', 10)->default('pending'); // pending | paid
            $table->string('method', 20)->nullable();
            $table->string('reference', 60)->nullable();
            $table->string('note', 200)->nullable();
            $table->date('paid_on')->nullable();
            $table->timestamps();

            $table->unique(['employee_id', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_payments');
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('job_postings');
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn(['monthly_salary', 'joined_on', 'is_active']);
        });
    }
};
