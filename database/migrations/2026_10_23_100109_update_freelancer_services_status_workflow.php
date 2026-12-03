<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    // Convert enum to string first to avoid enum-alteration issues
    Schema::table('freelancer_services', function (Blueprint $table) {
        $table->string('status', 20)->default('pending')->change();
    });

    // Map old values to the new workflow
    DB::table('freelancer_services')->where('status', 'active')->update(['status' => 'approved']);
    DB::table('freelancer_services')->where('status', 'inactive')->update(['status' => 'pending']);

    Schema::table('freelancer_services', function (Blueprint $table) {
        $table->string('rejection_reason', 500)->nullable()->after('status');
        $table->unsignedBigInteger('reviewed_by')->nullable()->after('rejection_reason');
        $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
    });
}

public function down(): void
{
    Schema::table('freelancer_services', function (Blueprint $table) {
        $table->dropColumn(['rejection_reason', 'reviewed_by', 'reviewed_at']);
    });
}
};
