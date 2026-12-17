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
        Schema::create('basic_information_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('basic_information_id')->constrained(
                table: 'basic_information',
                indexName: 'basic_information_approvals_basic_information_id'
            )->cascadeOnDelete();
            $table->foreignId('user_division_position_id')->nullable()->constrained(
                table: 'user_division_positions',
                indexName: 'basic_information_approvals_user_division_position_id'
            )->cascadeOnDelete();
            $table->boolean('approved')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('basic_information_approvals');
    }
};
