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
        Schema::create('sheet_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('answer_sheet_id')->constrained(
                table: 'answer_sheets',
                indexName: 'sheet_approvals_answer_sheet_id'
            )->cascadeOnDelete();
            $table->foreignId('user_division_position_id')->constrained(
                table: 'user_division_positions',
                indexName: 'sheet_approvals_user_division_position_id'
            )->cascadeOnDelete();
            $table->boolean('approve');
            $table->boolean('revised')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sheet_approvals');
    }
};
