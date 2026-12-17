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
        Schema::create('basic_information_acknowledgeds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('basic_information_approval_id')->constrained(
                table: 'basic_information_approvals',
                indexName: 'basic_information_acknowledgeds_basic_information_approval_id'
            )->cascadeOnDelete();
            $table->foreignId('spv_id')->constrained(
                table: 'assign_supervisors',
                indexName: 'basic_information_acknowledgeds_spv_id'
            )->cascadeOnDelete();
            $table->boolean('acknowledged')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('basic_information_acknowledgeds');
    }
};
