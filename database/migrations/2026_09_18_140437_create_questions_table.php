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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->nullable()->constrained(
                table: 'areas',
                indexName: 'questions_area_id'
            )->cascadeOnDelete();
            $table->foreignId('division_report_id')->constrained(
                table: 'division_reports',
                indexName: 'questions_division_report_id'
            )->cascadeOnDelete();
            $table->foreignId('reference_question_id')->nullable()->constrained(
                table: 'questions',
                indexName: 'questions_reference_question_id'
            )->cascadeOnDelete();
            $table->text('question');
            $table->enum('type', ['Checklist', 'Text', 'Upload']);
            $table->enum('case', ['Normal', 'Incident', 'Additional', 'Case']);
            $table->boolean('required_answer');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
