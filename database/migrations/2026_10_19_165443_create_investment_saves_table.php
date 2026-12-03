
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investment_saves', function (Blueprint $table) {
            $table->id();

            $table->foreignId('opportunity_id')
                ->constrained('investment_opportunities')
                ->cascadeOnDelete();

            $table->foreignId('investor_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['opportunity_id', 'investor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investment_saves');
    }
};
