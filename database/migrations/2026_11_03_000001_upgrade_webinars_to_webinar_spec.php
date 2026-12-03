
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Speaker Details
        |--------------------------------------------------------------------------
        */

        $columns = [
            'speaker_name' => fn ($table) => $table->string('speaker_name')->nullable()->after('title'),
            'speaker_designation' => fn ($table) => $table->string('speaker_designation')->nullable(),
            'speaker_company' => fn ($table) => $table->string('speaker_company')->nullable(),
            'speaker_photo' => fn ($table) => $table->string('speaker_photo')->nullable(),
            'speaker_bio' => fn ($table) => $table->text('speaker_bio')->nullable(),
            'speaker_is_mentor' => fn ($table) => $table->boolean('speaker_is_mentor')->default(false),

            /*
            |--------------------------------------------------------------------------
            | Audience & Learning
            |--------------------------------------------------------------------------
            */

            'target_audience' => fn ($table) => $table->json('target_audience')->nullable(),
            'language' => fn ($table) => $table->string('language')->nullable(),
            'prerequisites' => fn ($table) => $table->text('prerequisites')->nullable(),

            /*
            |--------------------------------------------------------------------------
            | Schedule
            |--------------------------------------------------------------------------
            */

            'end_time' => fn ($table) => $table->time('end_time')->nullable()->after('scheduled_time'),
            'timezone' => fn ($table) => $table->string('timezone')->default('Asia/Kolkata'),
            'registration_deadline' => fn ($table) => $table->date('registration_deadline')->nullable(),

            /*
            |--------------------------------------------------------------------------
            | Additional Settings
            |--------------------------------------------------------------------------
            */

            'qa_enabled' => fn ($table) => $table->boolean('qa_enabled')->default(false),
            'recording_enabled' => fn ($table) => $table->boolean('recording_enabled')->default(false),
            'certificate_enabled' => fn ($table) => $table->boolean('certificate_enabled')->default(false),
            'additional_instructions' => fn ($table) => $table->text('additional_instructions')->nullable(),

            /*
            |--------------------------------------------------------------------------
            | Registration State
            |--------------------------------------------------------------------------
            */

            'registration_status' => fn ($table) => $table->string('registration_status')->default('open'),
        ];

        foreach ($columns as $column => $callback) {
            if (!Schema::hasColumn('webinars', $column)) {
                Schema::table('webinars', function (Blueprint $table) use ($callback) {
                    $callback($table);
                });
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Update Existing Webinar Records
        |--------------------------------------------------------------------------
        */

        if (Schema::hasColumn('webinars', 'status')) {
            DB::table('webinars')
                ->where('status', 'pending')
                ->update(['status' => 'pending_approval']);
        }

        if (Schema::hasColumn('webinars', 'type')) {
            DB::table('webinars')
                ->where(function ($query) {
                    $query->whereNull('type')
                          ->orWhere('type', '!=', 'webinar');
                })
                ->update(['type' => 'webinar']);
        }

        /*
        |--------------------------------------------------------------------------
        | Webinar Questions Table
        |--------------------------------------------------------------------------
        */

        if (!Schema::hasTable('webinar_questions')) {
            Schema::create('webinar_questions', function (Blueprint $table) {
                $table->id();

                $table->foreignId('webinar_id')
                    ->constrained('webinars')
                    ->cascadeOnDelete();

                $table->unsignedBigInteger('user_id');
                $table->text('question');
                $table->text('answer')->nullable();
                $table->timestamp('answered_at')->nullable();
                $table->boolean('is_hidden')->default(false);

                $table->timestamps();

                $table->index(['webinar_id', 'is_hidden']);
            });
        }
    }

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Remove Webinar Questions
        |--------------------------------------------------------------------------
        */

        Schema::dropIfExists('webinar_questions');

        /*
        |--------------------------------------------------------------------------
        | Remove Only Columns Added By This Migration
        |--------------------------------------------------------------------------
        */

        $columns = [
            'speaker_name',
            'speaker_designation',
            'speaker_company',
            'speaker_photo',
            'speaker_bio',
            'speaker_is_mentor',
            'target_audience',
            'language',
            'prerequisites',
            'end_time',
            'timezone',
            'registration_deadline',
            'qa_enabled',
            'recording_enabled',
            'certificate_enabled',
            'additional_instructions',
            'registration_status',
        ];

        foreach ($columns as $column) {
            if (Schema::hasColumn('webinars', $column)) {
                Schema::table('webinars', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
