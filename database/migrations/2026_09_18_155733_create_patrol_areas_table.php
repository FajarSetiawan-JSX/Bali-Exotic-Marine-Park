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
        Schema::create('patrol_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('answer_sheet_id')->constrained(
                table: 'answer_sheets',
                indexName: 'patrol_areas_answer_sheet_id'
            )->cascadeOnDelete();
            $table->foreignId('area_id')->constrained(
                table: 'areas',
                indexName: 'patrol_areas_area_id'
            )->cascadeOnDelete();
            $table->boolean('check')->default(FALSE);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patrol_areas');
    }
};
