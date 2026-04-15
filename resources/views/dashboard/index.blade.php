@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
    <div class="sec-title">Bonjour, {{ auth()->user()->firstname }} 👋</div>
    <div class="sec-sub">Bienvenue sur ISI Cloud Academy. Suivez votre progression.</div>

    <div class="grid-4">
        <x-stat-card icon="🎯" :value="$stats['total_sessions']" label="Quiz complétés" color="#1e40af" />
        <x-stat-card icon="📈" :value="number_format($stats['average_grade'], 1) . '/20'" label="Moyenne générale" color="#16a34a" />
        <x-stat-card icon="⭐" :value="$stats['best_grade'] ? $stats['best_grade'] . '/20' : '—'" label="Meilleur score" color="#7c3aed" />
        <x-stat-card icon="✅" :value="$stats['success_rate'] . '%'" label="Taux de réussite" color="#d97706" />
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-title">Progression par thème</div>
            @if(count($topicProgress) > 0)
                @foreach($topicProgress as $progress)
                    <x-progress-bar
                        :label="$progress['topic']->label"
                        :percentage="$progress['success_rate']"
                        :color="$progress['topic']->color"
                    />
                @endforeach
            @else
                <x-empty-state icon="🌿" title="Aucune progression" message="Passez votre premier quiz pour voir votre progression par thème." />
            @endif
        </div>

        <div class="card">
            <div class="card-title">Sessions récentes</div>
            @if($recentSessions->count() > 0)
                @foreach($recentSessions as $session)
                    <div style="display: flex; align-items: center; gap: 10px; background: var(--bg3); border-radius: var(--rs); padding: 9px 12px; margin-bottom: 7px; border: 1px solid var(--border);">
                        <div style="font-size: 15px; font-weight: 800; min-width: 44px; color: {{ $session->grade >= 14 ? 'var(--green)' : ($session->grade >= 10 ? 'var(--amber)' : 'var(--red)') }};">
                            {{ $session->grade }}/20
                        </div>
                        <div style="flex: 1;">
                            <div style="font-size: 12px; font-weight: 600;">
                                {{ $session->is_exam ? '📝 Examen' : '🏋️ Entraînement' }} · {{ $session->question_count }} questions
                            </div>
                            <div style="font-size: 11px; color: var(--text3);">
                                {{ $session->created_at->format('d/m/Y') }} · {{ $session->duration_formatted }}
                            </div>
                        </div>
                        <x-grade-pill :grade="$session->grade" />
                    </div>
                @endforeach
                <a href="{{ route('history.index') }}" style="display: block; text-align: center; margin-top: 1rem; font-size: 12px; color: var(--uahb); text-decoration: none;">Voir tout l'historique →</a>
            @else
                <x-empty-state icon="📋" title="Aucune session" message="Lancez votre premier quiz !" />
            @endif
        </div>
    </div>
@endsection
