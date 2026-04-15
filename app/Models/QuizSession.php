<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mode',
        'level_filter',
        'question_count',
        'correct_count',
        'grade',
        'duration_seconds',
        'duration_formatted',
        'xp_earned',
        'mention',
        'passed',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'question_count' => 'integer',
        'correct_count' => 'integer',
        'grade' => 'float',
        'duration_seconds' => 'integer',
        'xp_earned' => 'integer',
        'passed' => 'boolean',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    /**
     * Une session appartient à un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Une session a plusieurs réponses détaillées
     */
    public function sessionAnswers()
    {
        return $this->hasMany(SessionAnswer::class);
    }

    /**
     * Une session a plusieurs statistiques par thème
     */
    public function sessionTopics()
    {
        return $this->hasMany(SessionTopic::class);
    }

    /**
     * Les thèmes couverts par cette session
     */
    public function topics()
    {
        return $this->belongsToMany(Topic::class, 'session_topics')
            ->withPivot('question_count', 'correct_count', 'success_rate')
            ->withTimestamps();
    }

    /**
     * Calcule la mention en fonction de la note
     */
    public static function calculateMention(float $grade): string
    {
        return match (true) {
            $grade >= 16 => 'Très Bien',
            $grade >= 14 => 'Bien',
            $grade >= 12 => 'Assez Bien',
            $grade >= 10 => 'Passable',
            default => 'Insuffisant',
        };
    }

    /**
     * Calcule les XP gagnés pour cette session
     */
    public static function calculateXp(int $correctCount, float $grade): int
    {
        $xp = $correctCount * 5;           // 5 XP par bonne réponse
        if ($grade >= 10) $xp += 50;        // +50 XP si réussi
        if ($grade >= 16) $xp += 100;       // +100 XP bonus si mention Très Bien
        return $xp;
    }

    /**
     * Formate la durée en secondes vers un format lisible
     */
    public static function formatDuration(int $seconds): string
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        if ($hours > 0) {
            return sprintf('%dh%02dm', $hours, $minutes);
        }
        return sprintf('%dm%02ds', $minutes, $secs);
    }

    /**
     * Scope pour les sessions réussies
     */
    public function scopePassed($query)
    {
        return $query->where('passed', true);
    }

    /**
     * Scope pour les sessions échouées
     */
    public function scopeFailed($query)
    {
        return $query->where('passed', false);
    }

    /**
     * Scope pour filtrer par mode
     */
    public function scopeByMode($query, string $mode)
    {
        return $query->where('mode', $mode);
    }

    /**
     * Scope pour les sessions récentes
     */
    public function scopeRecent($query, int $limit = 10)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    /**
     * Récupère les sessions d'un utilisateur
     */
    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Accesseur pour le pourcentage de réussite
     */
    public function getSuccessPercentageAttribute(): float
    {
        if ($this->question_count === 0) {
            return 0;
        }
        return round(($this->correct_count / $this->question_count) * 100, 1);
    }

    /**
     * Accesseur pour savoir si la session est en mode examen
     */
    public function getIsExamAttribute(): bool
    {
        return $this->mode === 'exam';
    }

    /**
     * Accesseur pour savoir si la session est en mode entraînement
     */
    public function getIsTrainAttribute(): bool
    {
        return $this->mode === 'train';
    }
}
