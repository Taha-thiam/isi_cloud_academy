<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SessionAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_session_id',
        'question_id',
        'chosen_option_index',
        'correct_option_index',
        'is_correct',
        'position',
        'time_spent_seconds',
    ];

    protected $casts = [
        'chosen_option_index' => 'integer',
        'correct_option_index' => 'integer',
        'is_correct' => 'boolean',
        'position' => 'integer',
        'time_spent_seconds' => 'integer',
    ];

    protected $table = 'session_answers';

    /**
     * Cette réponse appartient à une session de quiz
     */
    public function quizSession()
    {
        return $this->belongsTo(QuizSession::class);
    }

    /**
     * Cette réponse est liée à une question
     */
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Accesseur pour la lettre de l'option choisie (A, B, C, D)
     */
    public function getChosenOptionLetterAttribute(): ?string
    {
        if ($this->chosen_option_index === null) {
            return null;
        }
        $letters = ['A', 'B', 'C', 'D'];
        return $letters[$this->chosen_option_index] ?? (string) $this->chosen_option_index;
    }

    /**
     * Accesseur pour la lettre de l'option correcte
     */
    public function getCorrectOptionLetterAttribute(): string
    {
        $letters = ['A', 'B', 'C', 'D'];
        return $letters[$this->correct_option_index] ?? (string) $this->correct_option_index;
    }

    /**
     * Vérifie si la question a été répondue
     */
    public function isAnswered(): bool
    {
        return $this->chosen_option_index !== null;
    }

    /**
     * Vérifie si la réponse est correcte (déjà stocké mais utile pour la logique)
     */
    public function checkIsCorrect(): bool
    {
        return $this->chosen_option_index === $this->correct_option_index;
    }

    /**
     * Met à jour le statut is_correct basé sur la réponse choisie
     */
    public function updateCorrectStatus(): void
    {
        $this->is_correct = $this->checkIsCorrect();
    }

    /**
     * Formate le temps passé pour affichage
     */
    public function getTimeSpentFormattedAttribute(): string
    {
        if ($this->time_spent_seconds === null) {
            return '—';
        }

        if ($this->time_spent_seconds < 60) {
            return $this->time_spent_seconds . 's';
        }

        $minutes = floor($this->time_spent_seconds / 60);
        $seconds = $this->time_spent_seconds % 60;
        return $minutes . 'm' . ($seconds > 0 ? $seconds . 's' : '');
    }

    /**
     * Scope pour les réponses correctes
     */
    public function scopeCorrect($query)
    {
        return $query->where('is_correct', true);
    }

    /**
     * Scope pour les réponses incorrectes
     */
    public function scopeIncorrect($query)
    {
        return $query->where('is_correct', false);
    }

    /**
     * Scope pour les questions répondues
     */
    public function scopeAnswered($query)
    {
        return $query->whereNotNull('chosen_option_index');
    }

    /**
     * Scope pour les questions non répondues
     */
    public function scopeUnanswered($query)
    {
        return $query->whereNull('chosen_option_index');
    }
}
