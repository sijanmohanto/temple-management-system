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
        // 1. Service Categories
        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name_en', 100);
            $table->string('name_bn', 100);
            $table->string('slug', 100)->unique();
            $table->text('description_en')->nullable();
            $table->text('description_bn')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('display_order')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 2. Volunteer Profiles (Extends Person for Sevak/Volunteer service attributes)
        Schema::create('volunteer_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->unique()->constrained('people')->cascadeOnDelete();
            $table->string('service_status', 30)->default('active')->index();
            $table->date('registration_date');
            $table->text('availability_notes')->nullable();
            $table->string('emergency_contact_name', 150)->nullable();
            $table->string('emergency_contact_relation', 50)->nullable();
            $table->string('emergency_contact_phone', 30)->nullable();
            $table->text('experience_notes')->nullable();
            $table->text('remarks')->nullable();
            $table->text('status_change_reason')->nullable();
            $table->foreignId('status_changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('status_changed_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // 3. Volunteer Skills (Pivot: volunteer_profiles <-> service_categories)
        Schema::create('volunteer_profile_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('volunteer_profile_id')->constrained('volunteer_profiles')->cascadeOnDelete();
            $table->foreignId('service_category_id')->constrained('service_categories')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['volunteer_profile_id', 'service_category_id'], 'vol_prof_skill_unique');
        });

        // 4. Duty Assignments
        Schema::create('duty_assignments', function (Blueprint $table) {
            $table->id();
            $table->string('assignment_code', 50)->unique();
            $table->foreignId('event_id')->constrained('events')->restrictOnDelete();
            $table->foreignId('service_category_id')->nullable()->constrained('service_categories')->nullOnDelete();
            $table->string('title_en', 200);
            $table->string('title_bn', 200)->nullable();
            $table->date('duty_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('location', 200)->nullable();
            $table->text('instructions')->nullable();
            $table->string('priority', 20)->default('medium');
            $table->string('status', 20)->default('scheduled')->index();
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->text('completion_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['event_id', 'duty_date', 'status'], 'duty_event_date_status_idx');
        });

        // 5. Duty Assignment Members (Many-to-Many: duty_assignments <-> people)
        Schema::create('duty_assignment_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('duty_assignment_id')->constrained('duty_assignments')->cascadeOnDelete();
            $table->foreignId('person_id')->constrained('people')->restrictOnDelete();
            $table->string('role', 50)->default('member');
            $table->string('status', 20)->default('assigned');
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['duty_assignment_id', 'person_id'], 'duty_member_unique');
        });

        // 6. Duty Attendance
        Schema::create('duty_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('duty_assignment_id')->constrained('duty_assignments')->cascadeOnDelete();
            $table->foreignId('person_id')->constrained('people')->restrictOnDelete();
            $table->string('attendance_status', 20)->default('present')->index();
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['duty_assignment_id', 'person_id'], 'duty_attendance_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('duty_attendances');
        Schema::dropIfExists('duty_assignment_members');
        Schema::dropIfExists('duty_assignments');
        Schema::dropIfExists('volunteer_profile_skills');
        Schema::dropIfExists('volunteer_profiles');
        Schema::dropIfExists('service_categories');
    }
};
