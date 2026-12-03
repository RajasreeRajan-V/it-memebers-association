<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('workshop_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('member_id')->index();
            $table->enum('member_type', ['student', 'employee']);
            $table->enum('attendance', ['pending', 'present', 'absent'])->default('pending');
            $table->timestamp('certificate_issued_at')->nullable();
            $table->timestamps();

            $table->unique(['workshop_id', 'member_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshop_registrations');
    }
};