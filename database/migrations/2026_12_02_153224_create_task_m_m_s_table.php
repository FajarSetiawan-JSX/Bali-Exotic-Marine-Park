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
        Schema::create('task_m_m_s', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_assign_multimedia_id')->constrained(
                table: 'booking_assign_multimedia',
                indexName: 'task_m_m_s_booking_assign_multimedia_id'
            )->cascadeOnDelete();
            $table->foreignId('user_division_position_id')->constrained(
                table: 'user_division_positions',
                indexName: 'task_m_m_s_user_division_position_id'
            )->cascadeOnDelete();
            $table->boolean('done')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_m_m_s');
    }
};
