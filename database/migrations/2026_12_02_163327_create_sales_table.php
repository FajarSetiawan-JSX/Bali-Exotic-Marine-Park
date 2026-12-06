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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_mm_id')->constrained(
                table: 'task_m_m_s',
                indexName: 'sales_task_mm_id'
            )->cascadeOnDelete();
            $table->foreignId('product_id')->constrained(
                table: 'products',
                indexName: 'sales_product_id'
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
        Schema::dropIfExists('sales');
    }
};
