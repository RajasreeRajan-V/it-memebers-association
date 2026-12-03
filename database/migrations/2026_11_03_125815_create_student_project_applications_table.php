<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_project_applications', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('project_id')->index();
            $table->unsignedBigInteger('user_id')->index();

            $table->text('cover_letter');
            $table->string('resume')->nullable();
            $table->string('github')->nullable();
            $table->string('linkedin')->nullable();

            $table->string('availability');
            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_project_applications');
    }
};