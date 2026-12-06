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
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('answer_sheet_id')->nullable()->constrained(
                table: 'answer_sheets',
                indexName: 'answers_answer_sheet_id'
            )->cascadeOnDelete();
            $table->foreignId('patrol_area_id')->nullable()->constrained(
                table: 'patrol_areas',
                indexName: 'answers_patrol_area_id'
            )->cascadeOnDelete();
            $table->foreignId('question_id')->constrained(
                table: 'questions',
                indexName: 'answers_question_id'
            )->cascadeOnDelete();
            $table->boolean('answer_checklist')->nullable();
            $table->text('answer_text')->nullable();
            $table->text('answer_img')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};
