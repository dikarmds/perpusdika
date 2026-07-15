<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('file_path')->nullable()->after('available');
            $table->text('description')->nullable()->after('file_path');
            $table->string('isbn')->unique()->nullable()->after('description');
            $table->boolean('is_active')->default(true)->after('isbn');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['file_path', 'description', 'isbn', 'is_active']);
        });
    }
};
