<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'label',
        'icon',
        'color',
        'active',
        'sort_order',
    ];

    protected $casts = [
        'active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function sessionTopics()
    {
        return $this->hasMany(SessionTopic::class);
    }

    public function quizSessions()
    {
        return $this->belongsToMany(QuizSession::class, 'session_topics')
            ->withPivot('question_count', 'correct_count', 'success_rate')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
