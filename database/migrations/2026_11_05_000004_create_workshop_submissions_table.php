<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('workshop_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('registration_id')->constrained('workshop_registrations')->cascadeOnDelete();
            $table->string('file_path')->nullable();
            $table->string('github_url')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['submitted', 'reviewed', 'needs_changes'])->default('submitted');
            $table->unsignedTinyInteger('score')->nullable();
            $table->text('mentor_remarks')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->unique('registration_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshop_submissions');
    }
};