<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'topic_id',
        'level',
        'question_text',
        'code_snippet',
        'explanation',
        'correct_option_index',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'correct_option_index' => 'integer',
    ];

    /**
     * Une question appartient à un thème
     */
    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    /**
     * Une question a plusieurs options de réponse
     */
    public function options()
    {
        return $this->hasMany(QuestionOption::class)->orderBy('option_index');
    }

    /**
     * Une question apparaît dans plusieurs réponses de session
     */
    public function sessionAnswers()
    {
        return $this->hasMany(SessionAnswer::class);
    }

    /**
     * Scope pour les questions actives uniquement
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope pour filtrer par niveau de difficulté
     */
    public function scopeByLevel($query, string $level)
    {
        return $query->where('level', $level);
    }

    /**
     * Scope pour filtrer par thème
     */
    public function scopeByTopic($query, int $topicId)
    {
        return $query->where('topic_id', $topicId);
    }

    /**
     * Récupère l'option correcte
     */
    public function correctOption()
    {
        return $this->options()
            ->where('option_index', $this->correct_option_index)
            ->first();
    }

    /**
     * Récupère les options formatées pour l'affichage (A, B, C, D)
     */
    public function getFormattedOptionsAttribute(): array
    {
        $letters = ['A', 'B', 'C', 'D'];
        return $this->options->map(function ($option) use ($letters) {
            return [
                'letter' => $letters[$option->option_index] ?? $option->option_index,
                'index' => $option->option_index,
                'text' => $option->option_text,
            ];
        })->toArray();
    }

    /**
     * Accesseur pour le texte complet avec le numéro de question
     */
    public function getFullTextAttribute(): string
    {
        return $this->question_text;
    }

    /**
     * Vérifie si une réponse donnée est correcte
     */
    public function isCorrectAnswer(int $chosenIndex): bool
    {
        return $chosenIndex === $this->correct_option_index;
    }

    /**
     * Calcule le taux de réussite de cette question
     */
    public function successRate(): float
    {
        $total = $this->sessionAnswers()->count();
        if ($total === 0) {
            return 0;
        }

        $correct = $this->sessionAnswers()->where('is_correct', true)->count();
        return round(($correct / $total) * 100, 1);
    }
}
