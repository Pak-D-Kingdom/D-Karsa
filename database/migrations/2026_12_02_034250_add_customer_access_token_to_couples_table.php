<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('couples', function (Blueprint $table) {
            $table->string('customer_access_token', 64)->nullable()->unique()->after('customer_phone');
        });

        DB::table('couples')
            ->whereNull('customer_access_token')
            ->orderBy('id')
            ->eachById(function (object $couple): void {
                DB::table('couples')
                    ->where('id', $couple->id)
                    ->update(['customer_access_token' => Str::random(64)]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('couples', function (Blueprint $table) {
            $table->dropUnique(['customer_access_token']);
            $table->dropColumn('customer_access_token');
        });
    }
};
