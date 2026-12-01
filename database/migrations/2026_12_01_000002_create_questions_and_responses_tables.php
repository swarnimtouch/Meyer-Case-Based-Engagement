<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->text('question_text');
            $table->enum('answer_type', ['text', 'textarea', 'radio', 'checkbox']);
            $table->json('options')->nullable();
            $table->json('correct_answer')->nullable();
            $table->text('correct_answer_description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('doctor_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->json('answer');
            $table->boolean('is_correct')->nullable();
            $table->timestamp('answered_at');
            $table->timestamps();
            $table->unique(['doctor_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_responses');
        Schema::dropIfExists('questions');
    }
};
