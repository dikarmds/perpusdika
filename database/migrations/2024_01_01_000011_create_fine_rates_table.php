<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fine_rates', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., 'Daily Overdue Fine'
            $table->integer('amount_per_day'); // in cents
            $table->integer('max_fine')->nullable(); // max fine limit
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fine_rates');
    }
};
