<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionTopic extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_session_id',
        'topic_id',
        'question_count',
        'correct_count',
        'success_rate',
    ];

    protected $casts = [
        'question_count' => 'integer',
        'correct_count' => 'integer',
        'success_rate' => 'integer',
    ];

    protected $table = 'session_topics';

    /**
     * Cette entrée appartient à une session de quiz
     */
    public function quizSession()
    {
        return $this->belongsTo(QuizSession::class);
    }

    /**
     * Cette entrée appartient à un thème
     */
    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    /**
     * Calcule le taux de réussite et met à jour l'attribut
     */
    public function calculateAndSetSuccessRate(): void
    {
        if ($this->question_count > 0) {
            $this->success_rate = (int) round(($this->correct_count / $this->question_count) * 100);
        } else {
            $this->success_rate = 0;
        }
    }

    /**
     * Accesseur pour le pourcentage formaté avec symbole %
     */
    public function getSuccessRateFormattedAttribute(): string
    {
        return $this->success_rate . '%';
    }

    /**
     * Accesseur pour la couleur du taux de réussite
     */
    public function getSuccessColorAttribute(): string
    {
        return match (true) {
            $this->success_rate >= 70 => 'green',
            $this->success_rate >= 50 => 'amber',
            default => 'red',
        };
    }

    /**
     * Incrémente le nombre de réponses correctes
     */
    public function incrementCorrect(): void
    {
        $this->correct_count++;
        $this->calculateAndSetSuccessRate();
    }

    /**
     * Définit le nombre total de questions
     */
    public function setQuestionCount(int $count): void
    {
        $this->question_count = $count;
        $this->calculateAndSetSuccessRate();
    }
}
