<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'option_index',
        'option_text',
    ];

    protected $casts = [
        'option_index' => 'integer',
    ];

    /**
     * Une option appartient à une question
     */
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Accesseur pour la lettre de l'option (A, B, C, D)
     */
    public function getLetterAttribute(): string
    {
        $letters = ['A', 'B', 'C', 'D'];
        return $letters[$this->option_index] ?? (string) $this->option_index;
    }

    /**
     * Vérifie si cette option est la bonne réponse
     */
    public function isCorrect(): bool
    {
        return $this->option_index === $this->question->correct_option_index;
    }

    /**
     * Scope pour trier par index d'option
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('option_index');
    }
}
