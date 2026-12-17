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
        Schema::create('job_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained(
                table: 'users',
                indexName: 'job_histories_user_id'
            )->cascadeOnDelete();
            $table->string('job_id')->nullable()->index();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->string('queue');
            $table->enum('status', ['pending', 'processing', 'ready', 'completed', 'failed']);
            $table->enum('action', ['download', 'upload']);
            $table->enum('type', ['xlsx', 'pdf']);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_histories');
    }
};
