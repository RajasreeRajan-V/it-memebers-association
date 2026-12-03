<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investment_pitches', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('opportunity_id');
            $table->unsignedBigInteger('owner_id');
            $table->string('owner_role', 30);
            $table->unsignedBigInteger('investor_id');
            $table->text('message')->nullable();
            $table->string('status', 20)->default('pending'); // pending | accepted | declined
            $table->text('investor_response')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            // one request per project per investor
            $table->unique(['opportunity_id', 'investor_id']);
            $table->index('investor_id');
            $table->index('owner_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investment_pitches');
    }
};
