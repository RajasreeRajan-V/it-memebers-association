<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('workshops', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mentor_id')->index();

            // Section 01 - Basic information
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category');
            $table->string('short_description', 300);
            $table->longText('description');
            $table->string('banner_image')->nullable();
            $table->text('learning_outcomes');
            $table->enum('target_audience', ['students', 'employees', 'both'])->default('both');
            $table->string('language')->nullable();

            // Section 03 - Schedule & location
            $table->date('workshop_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('duration_minutes')->default(0);
            $table->enum('mode', ['online', 'offline', 'hybrid'])->default('online');
            $table->string('platform')->nullable();
            $table->string('meeting_link')->nullable();
            $table->string('venue')->nullable();
            $table->date('registration_deadline')->nullable();
            $table->unsignedInteger('max_participants');

            // Section 04 - Participant requirements
            $table->text('prerequisites')->nullable();
            $table->text('required_skills')->nullable();
            $table->text('required_software')->nullable();
            $table->text('equipment')->nullable();
            $table->text('preparation_instructions')->nullable();

            // Section 05 - Submission & evaluation
            $table->boolean('submission_required')->default(false);
            $table->enum('submission_type', ['file', 'zip', 'pdf', 'github_url'])->nullable();
            $table->date('submission_deadline')->nullable();
            $table->boolean('mentor_evaluation')->default(false);

            // Section 06 - Additional settings
            $table->boolean('certificate_available')->default(false);
            $table->boolean('recording_available')->default(false);
            $table->string('recording_url')->nullable();
            $table->text('additional_instructions')->nullable();
            $table->boolean('allow_qa')->default(false);

            // Published immediately, no admin approval
            $table->enum('status', ['published', 'completed', 'cancelled'])->default('published')->index();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshops');
    }
};