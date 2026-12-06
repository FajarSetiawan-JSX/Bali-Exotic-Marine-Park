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
        Schema::create('booking_assign_multimedia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_assign_awf_id')->constrained(
                table: 'booking_assign_a_w_f_s',
                indexName: 'booking_assign_multimedia_booking_assign_awf_id'
            )->cascadeOnDelete();
            $table->foreignId('user_division_position_id')->constrained(
                table: 'user_division_positions',
                indexName: 'booking_assign_multimedia_user_division_position_id'
            )->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_assign_multimedia');
    }
};
