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
        Schema::create('chimestries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('basic_information_id')->constrained(
                table: 'basic_information',
                indexName: 'chimestry_basic_information_id'
            )->cascadeOnDelete();
            $table->foreignId('mammal_id')->constrained(
                table: 'mamals',
                indexName: 'chimestry_mammal_id'
            )->cascadeOnDelete();
            $table->foreignId('blood_check_id')->constrained(
                table: 'blood_checks',
                indexName: 'chimestry_blood_check_id'
            )->cascadeOnDelete();
            $table->decimal('alb', 15, 2);
            $table->decimal('alp', 15, 2);
            $table->decimal('alt', 15, 2);
            $table->decimal('amy', 15, 2);
            $table->decimal('tbil', 15, 2);
            $table->decimal('bun', 15, 2);
            $table->decimal('ca', 15, 2);
            $table->decimal('phos', 15, 2);
            $table->decimal('cre', 15, 2);
            $table->decimal('glu', 15, 2);
            $table->decimal('na_plus', 15, 2);
            $table->decimal('k_plus', 15, 2);
            $table->decimal('tp', 15, 2);
            $table->decimal('glob', 15, 2);
            $table->decimal('hem', 15, 2);
            $table->decimal('lip', 15, 2);
            $table->decimal('ict', 15, 2);
            $table->text('note')->nullable();
            $table->text('img')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chimestries');
    }
};
