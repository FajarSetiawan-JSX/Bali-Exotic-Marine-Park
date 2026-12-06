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
        Schema::create('task_a_w_f_s', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_assign_awf_id')->constrained(
                table: 'booking_assign_a_w_f_s',
                indexName: 'task_a_w_f_s_booking_assign_awf_id'
            )->cascadeOnDelete();
            $table->foreignId('user_division_position_id')->constrained(
                table: 'user_division_positions',
                indexName: 'task_a_w_f_s_user_division_position_id'
            )->cascadeOnDelete();
            $table->boolean('done')->default(FALSE);
            $table->boolean('normal')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_a_w_f_s');
    }
};
