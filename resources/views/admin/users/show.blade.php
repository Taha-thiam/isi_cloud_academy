@extends('layouts.app')

@section('title', 'Profil étudiant')

@section('content')
    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 1.5rem;">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">← Retour</a>
        <h1 class="sec-title" style="margin: 0;">{{ $user->full_name }}</h1>
        <x-niveau-pill :niveau="$user->niveau" />
    </div>

    <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 1.5rem; padding: 1.25rem; background: #fff; border: 1.5px solid var(--border); border-radius: var(--r);">
        <div style="width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, #1e40af, #f97316); display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: 700; color: #fff;">
            {{ $user->initials }}
        </div>
        <div>
            <div style="font-size: 18px; font-weight: 700;">{{ $user->full_name }}</div>
            <div style="font-size: 13px; color: var(--text2);">@ {{ $user->login }} · {{ $user->classe ?? 'Non assigné' }}</div>
            <div style="margin-top: 8px;">
                <span style="background: var(--bg3); padding: 4px 12px; border-radius: 20px; font-size: 12px;">
                    Niv. {{ $user->level }} · {{ $user->xp }} XP
                </span>
                @if(!$user->active)
                    <span style="background: #fff5f5; color: var(--red); padding: 4px 12px; border-radius: 20px; font-size: 12px; margin-left: 8px;">Compte inactif</span>
                @endif
            </div>
        </div>
        <div style="margin-left: auto;">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-primary">✏️ Modifier</a>
        </div>
    </div>

    <div class="grid-4" style="margin-bottom: 1.5rem;">
        <x-stat-card icon="🎯" :value="$stats['total_sessions']" label="Quiz complétés" color="#1e40af" />
        <x-stat-card icon="📊" :value="number_format($stats['average_grade'], 1) . '/20'" label="Moyenne" color="#16a34a" />
        <x-stat-card icon="⭐" :value="$stats['best_grade'] ? $stats['best_grade'] . '/20' : '—'" label="Meilleur score" color="#7c3aed" />
        <x-stat-card icon="🏆" :value="$stats['total_xp']" label="Total XP" color="#d97706" />
    </div>

    <div class="grid-2" style="margin-bottom: 1.5rem;">
        <div class="card">
            <div class="card-title">Progression par thème</div>
            @if(count($topicProgress) > 0)
                @foreach($topicProgress as $progress)
                    <x-progress-bar
                        :label="$progress['topic']->label"
                        :percentage="$progress['rate']"
                        :color="$progress['topic']->color"
                        :value="$progress['correct'] . '/' . $progress['total']"
                    />
                @endforeach
            @else
                <x-empty-state icon="🌿" message="Aucune donnée de progression." />
            @endif
        </div>

        <div class="card">
            <div class="card-title">Statistiques</div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div>
                    <div style="font-size: 11px; color: var(--text3); margin-bottom: 4px;">Questions totales</div>
                    <div style="font-size: 20px; font-weight: 700;">{{ $stats['total_questions'] }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; color: var(--text3); margin-bottom: 4px;">Réponses correctes</div>
                    <div style="font-size: 20px; font-weight: 700; color: var(--green);">{{ $stats['total_correct'] }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; color: var(--text3); margin-bottom: 4px;">Taux de réussite</div>
                    <div style="font-size: 20px; font-weight: 700;">
                        {{ $stats['total_questions'] > 0 ? round(($stats['total_correct'] / $stats['total_questions']) * 100) : 0 }}%
                    </div>
                </div>
                <div>
                    <div style="font-size: 11px; color: var(--text3); margin-bottom: 4px;">Sessions réussies</div>
                    <div style="font-size: 20px; font-weight: 700; color: var(--green);">{{ $stats['passed_sessions'] }}/{{ $stats['total_sessions'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Dernières sessions</div>
        @if($recentSessions->count() > 0)
            <table class="tbl" style="width: 100%;">
                <thead>
                <tr>
                    <th>Date</th>
                    <th>Mode</th>
                    <th>Questions</th>
                    <th>Score</th>
                    <th>Note</th>
                    <th>Durée</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($recentSessions as $session)
                    <tr>
                        <td>{{ $session->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $session->is_exam ? '📝 Examen' : '🏋️ Entraînement' }}</td>
                        <td>{{ $session->question_count }}</td>
                        <td>{{ $session->correct_count }}/{{ $session->question_count }}</td>
                        <td><x-grade-pill :grade="$session->grade" /></td>
                        <td>{{ $session->duration_formatted }}</td>
                        <td>
                            <a href="{{ route('admin.sessions.show', $session) }}" class="btn btn-sm btn-secondary">👁 Voir</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @if($stats['total_sessions'] > 10)
                <div style="text-align: center; margin-top: 1rem;">
                    <a href="{{ route('admin.sessions.index', ['user_id' => $user->id]) }}" class="btn btn-secondary btn-sm">Voir tout l'historique →</a>
                </div>
            @endif
        @else
            <x-empty-state icon="📋" message="Aucune session enregistrée." />
        @endif
    </div>
@endsection
