<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->integer('loan_fee')->default(10000)->after('due_date');
        });

        // Ensure existing rows have the standard loan fee
        if (Schema::hasTable('loans')) {
            DB::table('loans')->whereNull('loan_fee')->update(['loan_fee' => 10000]);
        }
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('loan_fee');
        });
    }
};
