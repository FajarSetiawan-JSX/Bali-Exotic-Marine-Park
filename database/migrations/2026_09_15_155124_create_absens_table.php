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
        Schema::create('absens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained(
                table: 'schedules',
                indexName: 'absens_schedule_id'
            )->cascadeOnDelete();
            $table->foreignId('reason_id')->constrained(
                table: 'reasons',
                indexName: 'absens_reason_id'
            )->cascadeOnDelete();
            $table->text('information', 255)->nullable();
            $table->text('img')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absens');
    }
};
