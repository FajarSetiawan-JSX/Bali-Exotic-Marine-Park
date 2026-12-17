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
        Schema::create('reschedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_schedule_id')->constrained(
                table: 'schedules',
                indexName: 'reschedules_from_schedule_id'
            )->cascadeOnDelete();
            $table->foreignId('to_schedule_id')->constrained(
                table: 'schedules',
                indexName: 'reschedules_to_schedule_id'
            )->cascadeOnDelete();
            $table->foreignId('reason_id')->constrained(
                table: 'reasons',
                indexName: 'reschedules_reason_id'
            )->cascadeOnDelete();
            $table->text('note')->nullable();
            $table->text('img')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reschedules');
    }
};
