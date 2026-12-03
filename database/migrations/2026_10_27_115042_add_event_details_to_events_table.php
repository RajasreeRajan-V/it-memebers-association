<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('category', 60)->default('other');
            $table->string('short_description', 500)->default('');
            $table->longText('description')->nullable();
            $table->string('venue_address', 1000)->nullable();
            $table->string('format', 20)->default('offline');
            $table->string('online_platform', 100)->nullable();
            $table->string('meeting_link', 2048)->nullable();
            $table->date('registration_deadline')->nullable();
            $table->string('registration_type', 20)->default('free');
            $table->decimal('fee', 10, 2)->default(0);
            $table->unsignedInteger('max_participants')->nullable();
            $table->string('event_visibility', 20)->default('public');
            $table->string('organizer_type', 30)->default('tln');
            $table->string('organizer_name')->default('Tech Leaders Network');
            $table->string('organizer_email')->nullable();
            $table->text('speakers')->nullable();
            $table->boolean('certificate_available')->default(false);
            $table->string('status', 20)->default('draft')->index();
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn([
                'category',
                'short_description',
                'description',
                'venue_address',
                'format',
                'online_platform',
                'meeting_link',
                'registration_deadline',
                'registration_type',
                'fee',
                'max_participants',
                'event_visibility',
                'organizer_type',
                'organizer_name',
                'organizer_email',
                'speakers',
                'certificate_available',
                'status',
            ]);
        });
    }
};
