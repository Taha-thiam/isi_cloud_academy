<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'login',
        'password',
        'firstname',
        'lastname',
        'niveau',
        'role',
        'classe',
        'xp',
        'level',
        'active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'active' => 'boolean',
        'xp' => 'integer',
        'level' => 'integer',
    ];

    /**
     * Un utilisateur (étudiant) a passé plusieurs sessions de quiz
     */
    public function quizSessions()
    {
        return $this->hasMany(QuizSession::class);
    }

    /**
     * Vérifie si l'utilisateur est un administrateur
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Vérifie si l'utilisateur est un étudiant
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /**
     * Calcule le niveau à partir des XP
     */
    public function calculateLevel(): int
    {
        return floor($this->xp / 500) + 1;
    }

    /**
     * Met à jour le niveau automatiquement
     */
    public function updateLevel(): void
    {
        $this->level = $this->calculateLevel();
        $this->save();
    }

    /**
     * Ajoute des XP et met à jour le niveau
     */
    public function addXp(int $amount): void
    {
        $this->xp += $amount;
        $this->level = $this->calculateLevel();
        $this->save();
    }

    /**
     * Accesseur pour le nom complet
     */
    public function getFullNameAttribute(): string
    {
        return $this->firstname . ' ' . $this->lastname;
    }

    /**
     * Accesseur pour les initiales
     */
    public function getInitialsAttribute(): string
    {
        return strtoupper(
            mb_substr($this->firstname, 0, 1) . mb_substr($this->lastname, 0, 1)
        );
    }
}
