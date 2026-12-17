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
        Schema::create('reschedule_approves', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reschedule_id')->constrained(
                table: 'reschedules',
                indexName: 'reschedule_approves_reschedule_id'
            )->cascadeOnDelete();
            $table->foreignId('user_division_position_id')->constrained(
                table: 'user_division_positions',
                indexName: 'reschedule_approves_user_division_position_id'
            )->cascadeOnDelete();
            $table->enum('approve', ['approved', 'rejected'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reschedule_approves');
    }
};
