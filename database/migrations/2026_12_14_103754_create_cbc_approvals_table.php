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
        Schema::create('cbc_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cbc_id')->constrained(
                table: 'cbcs',
                indexName: 'cbcs_cbc_id'
            )->cascadeOnDelete();
            $table->foreignId('user_division_position_id')->constrained(
                table: 'user_division_positions',
                indexName: 'cbcs_user_division_positions_id'
            )->cascadeOnDelete();
            $table->boolean('approve')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cbc_approvals');
    }
};
