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
        Schema::create('arrives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('basic_information_id')->constrained(
                table: 'basic_information',
                indexName: 'arrives_basic_information_id'
            )->cascadeOnDelete();
            $table->foreignId('purchase_order_approval_id')->constrained(
                table: 'purchase_order_approvals',
                indexName: 'arrives_purchase_order_approval_id'
            )->cascadeOnDelete();
            $table->string('supplier');
            $table->string('item');
            $table->decimal('nominal', 15, 0);
            $table->integer('pcs');
            $table->text('remark');
            $table->text('img')->nullable();
            $table->boolean('approve')->nullable();
            $table->timestamp('approve_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arrives');
    }
};
