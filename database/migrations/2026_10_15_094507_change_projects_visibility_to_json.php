<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Make the column a plain string so old values can be rewritten
        //    (works even if it was an enum). Needs doctrine/dbal on Laravel < 10.
        Schema::table('projects', function (Blueprint $table) {
            $table->text('visibility')->nullable()->change();
        });

        // 2. Convert old single values into JSON arrays
        DB::table('projects')->get()->each(function ($p) {
            $old = $p->visibility;
            $new = in_array($old, ['freelancer', 'employee', 'student'])
                ? [$old]
                : ['freelancer', 'employee', 'student']; // old "public"/null -> everyone

            DB::table('projects')->where('id', $p->id)
                ->update(['visibility' => json_encode($new)]);
        });

        // 3. Make it a real JSON column
        Schema::table('projects', function (Blueprint $table) {
            $table->json('visibility')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('projects')->get()->each(function ($p) {
            $arr = json_decode($p->visibility, true) ?: [];
            DB::table('projects')->where('id', $p->id)
                ->update(['visibility' => $arr[0] ?? 'freelancer']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->string('visibility')->nullable()->change();
        });
    }
};