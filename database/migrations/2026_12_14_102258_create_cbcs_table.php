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
        Schema::create('cbcs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('basic_information_id')->constrained(
                table: 'basic_information',
                indexName: 'cbcs_basic_information_id'
            )->cascadeOnDelete();
            $table->foreignId('mammal_id')->constrained(
                table: 'mamals',
                indexName: 'cbcs_mammal_id'
            )->cascadeOnDelete();
            $table->foreignId('blood_check_id')->constrained(
                table: 'blood_checks',
                indexName: 'cbcs_blood_check_id'
            )->cascadeOnDelete();
            $table->decimal('rbc', 15, 2);
            $table->decimal('hct', 15, 2);
            $table->decimal('hgb', 15, 2);
            $table->decimal('mcv', 15, 2);
            $table->decimal('mch', 15, 2);
            $table->decimal('mchc', 15, 2);
            $table->decimal('rdw', 15, 2);
            $table->decimal('retic_percent', 15, 2);
            $table->decimal('retic', 15, 2);
            $table->decimal('wbc', 15, 2);
            $table->decimal('neu_percent', 15, 2);
            $table->decimal('lym_percent', 15, 2);
            $table->decimal('mono_percent', 15, 2);
            $table->decimal('eos_percent', 15, 2);
            $table->decimal('baso_percent', 15, 2);
            $table->decimal('neu', 15, 2);
            $table->decimal('lym', 15, 2);
            $table->decimal('mono', 15, 2);
            $table->decimal('eos', 15, 2);
            $table->decimal('baso', 15, 2);
            $table->decimal('plt', 15, 2);
            $table->decimal('mpv', 15, 2);
            $table->decimal('pdw', 15, 2);
            $table->decimal('pct', 15, 2);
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
        Schema::dropIfExists('cbcs');
    }
};
