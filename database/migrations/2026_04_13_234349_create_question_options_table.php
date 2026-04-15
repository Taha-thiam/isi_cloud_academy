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
        Schema::create('question_options', function (Blueprint $table) {
            $table->id();

            // Clé étrangère vers la table questions
            $table->foreignId('question_id')
                ->constrained('questions')
                ->onDelete('cascade');

            // Position : 0 (A), 1 (B), 2 (C), 3 (D)
            $table->unsignedTinyInteger('option_index');

            // Texte de l'option
            $table->text('option_text');

            $table->timestamps();

            // Une question ne peut pas avoir deux fois le même index
            $table->unique(['question_id', 'option_index']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_options');
    }
};
