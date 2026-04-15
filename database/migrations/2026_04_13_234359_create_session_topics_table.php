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
        Schema::create('session_topics', function (Blueprint $table) {
            $table->id();

            // Clé étrangère vers la session de quiz
            $table->foreignId('quiz_session_id')
                ->constrained('quiz_sessions')
                ->onDelete('cascade');

            // Clé étrangère vers le thème
            $table->foreignId('topic_id')
                ->constrained('topics')
                ->onDelete('cascade');

            // Nombre de questions de ce thème dans la session
            $table->unsignedSmallInteger('question_count')->default(0);

            // Nombre de bonnes réponses pour ce thème
            $table->unsignedSmallInteger('correct_count')->default(0);

            // Pourcentage de réussite pour ce thème (0–100)
            $table->unsignedTinyInteger('success_rate')->default(0);

            $table->timestamps();

            // Une session ne peut avoir qu'une seule entrée par thème
            $table->unique(['quiz_session_id', 'topic_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('session_topics');
    }
};
