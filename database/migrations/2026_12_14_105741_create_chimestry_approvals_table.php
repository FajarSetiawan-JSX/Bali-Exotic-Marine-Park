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
        Schema::create('chimestry_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chimestry_id')->constrained(
                table: 'chimestries',
                indexName: 'chimestry_approvals_chimestry_id'
            )->cascadeOnDelete();
            $table->foreignId('user_division_position_id')->constrained(
                table: 'user_division_positions',
                indexName: 'chimestry_approvals_user_division_position_id'
            )->cascadeOnDelete();
            $table->boolean('approve')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chimestry_approvals');
    }
};
