<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim')->unique()->nullable()->after('name');
            $table->boolean('is_member')->default(false)->after('role');
            $table->string('phone')->nullable()->after('is_member');
            $table->text('address')->nullable()->after('phone');
            $table->timestamp('member_until')->nullable()->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nim', 'is_member', 'phone', 'address', 'member_until']);
        });
    }
};
