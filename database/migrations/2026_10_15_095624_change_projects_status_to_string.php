<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::table('projects', function (Blueprint $table) {
        $table->string('status', 20)->default('active')->change();
    });
}

public function down(): void
{
    // Left empty on purpose: restoring the old enum could truncate rows
    // that now hold 'active' or 'deactive'.
}
};
