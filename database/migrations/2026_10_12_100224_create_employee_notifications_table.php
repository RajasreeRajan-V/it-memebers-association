<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('employee_notifications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('category', 30);   // jobs, articles, trainings, webinars, mentorship, sessions, resume, support, interviews, applications
            $t->string('type', 60);
            $t->string('title');
            $t->text('message');
            $t->string('url')->nullable();
            $t->json('data')->nullable();
            $t->string('dedupe_key');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();

            $t->unique(['user_id', 'dedupe_key']);
            $t->index(['user_id', 'read_at']);
            $t->index(['user_id', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_notifications');
    }
};