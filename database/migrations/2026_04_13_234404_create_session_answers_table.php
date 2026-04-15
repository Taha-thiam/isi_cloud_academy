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
        Schema::create('session_answers', function (Blueprint $table) {
            $table->id();

            // Clé étrangère vers la session de quiz
            $table->foreignId('quiz_session_id')
                ->constrained('quiz_sessions')
                ->onDelete('cascade');

            // Clé étrangère vers la question
            $table->foreignId('question_id')
                ->constrained('questions')
                ->onDelete('cascade');

            // Réponse choisie par l'étudiant (null si pas répondu)
            $table->unsignedTinyInteger('chosen_option_index')->nullable();

            // Bonne réponse au moment de la session (snapshot)
            $table->unsignedTinyInteger('correct_option_index');

            // true si la réponse est correcte
            $table->boolean('is_correct')->default(false);

            // Position de la question dans le quiz (ordre d'affichage)
            $table->unsignedSmallInteger('position')->default(0);

            // Temps passé sur cette question en secondes (optionnel)
            $table->unsignedSmallInteger('time_spent_seconds')->nullable();

            $table->timestamps();

            // Index pour les requêtes fréquentes
            $table->index('quiz_session_id');
            $table->index('question_id');
            $table->index('is_correct');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_answers');
    }
};
