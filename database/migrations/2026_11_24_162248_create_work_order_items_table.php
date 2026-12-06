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
        Schema::create('work_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained(
                table: 'items',
                indexName: 'work_order_items_item_id'
            )->cascadeOnDelete();
            $table->foreignId('work_order_id')->constrained(
                table: 'work_orders',
                indexName: 'work_order_items_work_order_id'
            )->cascadeOnDelete();
            $table->integer('quantity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_order_items');
    }
};
