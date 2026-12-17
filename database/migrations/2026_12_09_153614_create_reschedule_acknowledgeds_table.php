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
        Schema::create('reschedule_acknowledgeds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reschedule_approve_id')->constrained(
                table: 'reschedule_approves',
                indexName: 'reschedule_acknowledgeds_reschedule_approve_id'
            )->cascadeOnDelete();
            $table->foreignId('spv_id')->constrained(
                table: 'assign_supervisors',
                indexName: 'reschedule_acknowledgeds_spv_id'
            )->cascadeOnDelete();
            $table->boolean('acknowledged')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reschedule_acknowledgeds');
    }
};
