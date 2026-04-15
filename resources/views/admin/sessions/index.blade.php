@extends('layouts.app')

@section('title', 'Toutes les sessions')

@push('styles')
    <style>
        .cfg-sel {
            background: #fff;
            border: 1.5px solid var(--border2);
            border-radius: var(--rs);
            color: var(--text);
            padding: 9px 12px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            cursor: pointer;
            box-shadow: var(--shadow);
        }
    </style>
@endpush

@section('content')
    <div class="sec-title">Toutes les sessions</div>
    <div class="sec-sub">Historique complet de toutes les sessions</div>

    <div class="grid-4" style="margin-bottom: 1.5rem;">
        <x-stat-card icon="📊" :value="$stats['total']" label="Total sessions" color="#1e40af" />
        <x-stat-card icon="📅" :value="$stats['today']" label="Aujourd'hui" color="#16a34a" />
        <x-stat-card icon="✅" :value="$stats['passed']" label="Réussies" color="#16a34a" />
        <x-stat-card icon="❌" :value="$stats['failed']" label="Échouées" color="#dc2626" />
    </div>

    <div class="toolbar" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem; flex-wrap: wrap; gap: .5rem;">
        <form method="GET" action="{{ route('admin.sessions.index') }}" style="display: flex; gap: 8px; flex-wrap: wrap;">
            <input type="text" name="search" class="search-bar" placeholder="🔍 Rechercher un étudiant..." value="{{ request('search') }}" style="background: #fff; border: 1.5px solid var(--border2); border-radius: var(--rs); padding: 9px 14px; width: 260px;">

            <select name="niveau" class="cfg-sel" onchange="this.form.submit()">
                <option value="">Tous niveaux</option>
                <option value="bachelor" {{ request('niveau') === 'bachelor' ? 'selected' : '' }}>Licence</option>
                <option value="master" {{ request('niveau') === 'master' ? 'selected' : '' }}>Master</option>
            </select>

            <select name="status" class="cfg-sel" onchange="this.form.submit()">
                <option value="">Tous statuts</option>
                <option value="passed" {{ request('status') === 'passed' ? 'selected' : '' }}>✓ Réussi (≥10)</option>
                <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>✗ Échoué (<10)</option>
            </select>

            <select name="topic" class="cfg-sel" onchange="this.form.submit()">
                <option value="">Tous thèmes</option>
                @foreach($topics as $topic)
                    <option value="{{ $topic->id }}" {{ request('topic') == $topic->id ? 'selected' : '' }}>{{ $topic->label }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-secondary">Filtrer</button>
            @if(request()->anyFilled(['search', 'niveau', 'status', 'topic']))
                <a href="{{ route('admin.sessions.index') }}" class="btn btn-secondary">Réinitialiser</a>
            @endif
        </form>

        <a href="{{ route('admin.sessions.export', request()->query()) }}" class="btn btn-primary">📥 Exporter CSV</a>
    </div>

    <div class="card">
        @if($sessions->count() > 0)
            <table class="tbl" style="width: 100%;">
                <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Niveau</th>
                    <th>Classe</th>
                    <th>Date</th>
                    <th>Mode</th>
                    <th>Score</th>
                    <th>Note</th>
                    <th>Statut</th>
                    <th>Durée</th>
                    <th>Thèmes</th>
                </tr>
                </thead>
                <tbody>
                @foreach($sessions as $session)
                    <tr>
                        <td style="font-weight: 600;">{{ $session->user->full_name }}</td>
                        <td><x-niveau-pill :niveau="$session->user->niveau" /></td>
                        <td>{{ $session->user->classe ?? '—' }}</td>
                        <td>{{ $session->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $session->is_exam ? '📝 Examen' : '🏋️ Entraînement' }}</td>
                        <td>{{ $session->correct_count }}/{{ $session->question_count }}</td>
                        <td><x-grade-pill :grade="$session->grade" /></td>
                        <td>
                            @if($session->passed)
                                <span class="pill pill-green">✓ Réussi</span>
                            @else
                                <span class="pill pill-red">✗ Échoué</span>
                            @endif
                        </td>
                        <td>{{ $session->duration_formatted }}</td>
                        <td style="font-size: 11px; color: var(--text2);">
                            {{ $session->sessionTopics->take(3)->map(fn($st) => $st->topic->label)->join(', ') }}
                            @if($session->sessionTopics->count() > 3)…@endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div style="margin-top: 1.5rem;">
                {{ $sessions->withQueryString()->links() }}
            </div>
        @else
            <x-empty-state
                icon="🗃️"
                title="Aucune session"
                message="Aucune session ne correspond à vos critères."
            />
        @endif
    </div>
@endsection
