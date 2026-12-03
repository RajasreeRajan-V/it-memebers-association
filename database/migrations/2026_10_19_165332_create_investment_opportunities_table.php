
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investment_opportunities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('owner_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('owner_role', 20);

            $table->foreignId('startup_profile_id')
                ->nullable()
                ->constrained('startup_profiles')
                ->nullOnDelete();

            // Polymorphic link to the original project record.
            // Explicitly shortened to support older MySQL index limits.
            $table->string('projectable_type', 100)->nullable();
            $table->unsignedBigInteger('projectable_id')->nullable();

            $table->index(
                ['projectable_type', 'projectable_id'],
                'inv_opp_projectable_idx'
            );

            $table->string('title');
            $table->string('industry');
            $table->text('summary');
            $table->text('problem')->nullable();
            $table->string('stage', 30);
            $table->string('business_model')->nullable();
            $table->text('target_customers')->nullable();

            $table->decimal('funding_amount', 14, 2);
            $table->text('funds_purpose');
            $table->text('traction')->nullable();
            $table->string('website')->nullable();

            $table->string('pitch_deck_path')->nullable();
            $table->string('confidential_document_path')->nullable();
            $table->boolean('ownership_confirmed')->default(false);

            $table->string('status', 20)->default('draft');
            $table->text('rejection_reason')->nullable();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('published_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'owner_role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investment_opportunities');
    }
};
