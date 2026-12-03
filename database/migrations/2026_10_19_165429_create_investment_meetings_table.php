<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investment_meetings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('opportunity_id')
                ->constrained('investment_opportunities')
                ->cascadeOnDelete();

            $table->foreignId('investor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->dateTime('proposed_at');
            $table->string('mode', 20)->default('online');
            $table->text('note')->nullable();
            $table->string('status', 20)->default('requested');
            $table->string('meeting_link')->nullable();
            $table->text('owner_note')->nullable();
            $table->timestamp('responded_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investment_meetings');
    }
};
