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
        Schema::create('work_order_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_item_assign_id')->constrained(
                table: 'work_order_item_assigns',
                indexName: 'work_order_results_work_order_item_assign_id'
            )->cascadeOnDelete();
            $table->foreignId('assign_supervisor_id')->nullable()->constrained(
                table: 'assign_supervisors',
                indexName: 'work_order_results_assign_supervisor_id'
            )->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->timestamp('done_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_order_results');
    }
};
