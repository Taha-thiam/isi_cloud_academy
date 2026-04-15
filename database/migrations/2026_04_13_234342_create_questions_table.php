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

            // Clé étrangère vers la table topics
            $table->foreignId('topic_id')
                ->constrained('topics')
                ->onDelete('cascade');

            // Niveau de difficulté
            $table->enum('level', ['easy', 'medium', 'hard'])->default('easy');

            // Texte de la question
            $table->text('question_text');

            // Bloc de code optionnel (snippet JSON, YAML, HCL, bash...)
            $table->text('code_snippet')->nullable();

            // Explication affichée après réponse (mode entraînement)
            $table->text('explanation')->nullable();

            // Index de la bonne réponse (0 = A, 1 = B, 2 = C, 3 = D)
            $table->unsignedTinyInteger('correct_option_index');

            $table->boolean('active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            // Index pour les filtres fréquents
            $table->index('level');
            $table->index('topic_id');
            $table->index(['topic_id', 'level']); // Index composite pour requêtes fréquentes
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
