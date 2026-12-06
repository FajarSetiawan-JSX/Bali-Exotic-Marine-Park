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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->nullable()->constrained(
                table: 'divisions',
                indexName: 'items_division_id'
            );
            $table->string('name');
            $table->string('slug');
            $table->integer('maintenance')->default(0);
            $table->integer('damaged')->default(0);
            $table->enum('category', ['Perlengkapan', 'Persediaan', 'Peralatan']);
            $table->integer('total');
            $table->text('img')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
