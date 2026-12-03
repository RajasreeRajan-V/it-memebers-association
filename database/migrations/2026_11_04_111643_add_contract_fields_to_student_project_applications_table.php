<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_project_applications', function (Blueprint $table) {
            $table->string('contract_path')->nullable()->after('status');
            $table->timestamp('contract_sent_at')->nullable()->after('contract_path');

            $table->string('signed_contract_path')->nullable()->after('contract_sent_at');
            $table->timestamp('contract_signed_at')->nullable()->after('signed_contract_path');

            $table->timestamp('contract_cancelled_at')->nullable()->after('contract_signed_at');
            $table->text('contract_cancel_reason')->nullable()->after('contract_cancelled_at');
        });
    }

    public function down(): void
    {
        Schema::table('student_project_applications', function (Blueprint $table) {
            $table->dropColumn([
                'contract_path',
                'contract_sent_at',
                'signed_contract_path',
                'contract_signed_at',
                'contract_cancelled_at',
                'contract_cancel_reason',
            ]);
        });
    }
};