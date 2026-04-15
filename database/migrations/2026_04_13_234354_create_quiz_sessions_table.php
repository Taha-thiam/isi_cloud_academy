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
        Schema::create('quiz_sessions', function (Blueprint $table) {
            $table->id();

            // Clé étrangère vers l'utilisateur
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            // Mode : 'train' (entraînement) ou 'exam'
            $table->enum('mode', ['train', 'exam'])->default('train');

            // Filtre niveau utilisé lors du quiz
            $table->enum('level_filter', ['all', 'easy', 'medium', 'hard'])->default('all');

            // Nombre total de questions dans le quiz
            $table->unsignedSmallInteger('question_count');

            // Nombre de bonnes réponses
            $table->unsignedSmallInteger('correct_count')->default(0);

            // Note sur 20 (ex: 14.5)
            $table->decimal('grade', 4, 1);

            // Durée en secondes
            $table->unsignedInteger('duration_seconds')->default(0);

            // Durée formatée pour affichage ex: "12m30s"
            $table->string('duration_formatted', 20)->nullable();

            // XP gagnés lors de cette session
            $table->unsignedSmallInteger('xp_earned')->default(0);

            // Mention : 'Très Bien', 'Bien', 'Assez Bien', 'Passable', 'Insuffisant'
            $table->string('mention', 30)->nullable();

            // Statut : true = réussi (note >= 10), false = échoué
            $table->boolean('passed')->default(false);

            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            // Index pour les requêtes fréquentes
            $table->index('user_id');
            $table->index('mode');
            $table->index('grade');
            $table->index('passed');
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_sessions');
    }
};
