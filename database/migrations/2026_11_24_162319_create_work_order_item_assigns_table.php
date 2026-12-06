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
        Schema::create('work_order_item_assigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_item_id')->constrained(
                table: 'work_order_items',
                indexName: 'work_order_item_assigns_work_order_item_id'
            )->cascadeOnDelete();
            $table->foreignId('user_division_position_id')->constrained(
                table: 'user_division_positions',
                indexName: 'work_order_item_assigns_user_division_position_id'
            )->cascadeOnDelete();
            $table->enum('status', ['pending', 'done', 'process'])->default('pending');
            $table->timestamp('done_at')->nullable();
            $table->timestamp('start_at')->nullable();
            $table->timestamp('end_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_order_item_assigns');
    }
};
