@extends('layouts.app')

@section('title', 'Mes résultats')

@section('content')
    <div class="sec-title">Mes résultats</div>
    <div class="sec-sub">Historique complet de vos sessions de quiz</div>

    <div class="grid-4" style="margin-bottom: 1.5rem;">
        <x-stat-card icon="🎯" :value="$stats['total']" label="Total sessions" color="#1e40af" />
        <x-stat-card icon="✅" :value="$stats['passed']" label="Réussies" color="#16a34a" />
        <x-stat-card icon="❌" :value="$stats['failed']" label="Échouées" color="#dc2626" />
        <x-stat-card icon="📊" :value="number_format($stats['average'], 1) . '/20'" label="Moyenne" color="#7c3aed" />
    </div>

    <div class="card">
        @if($sessions->count() > 0)
            <table class="tbl" style="width: 100%; border-collapse: collapse;">
                <thead>
                <tr>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: .8px; color: var(--text3); font-weight: 700; padding: 9px 12px; border-bottom: 1.5px solid var(--border); text-align: left; background: var(--bg3);">Date</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: .8px; color: var(--text3); font-weight: 700; padding: 9px 12px; border-bottom: 1.5px solid var(--border); text-align: left; background: var(--bg3);">Mode</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: .8px; color: var(--text3); font-weight: 700; padding: 9px 12px; border-bottom: 1.5px solid var(--border); text-align: left; background: var(--bg3);">Niveau</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: .8px; color: var(--text3); font-weight: 700; padding: 9px 12px; border-bottom: 1.5px solid var(--border); text-align: left; background: var(--bg3);">Score</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: .8px; color: var(--text3); font-weight: 700; padding: 9px 12px; border-bottom: 1.5px solid var(--border); text-align: left; background: var(--bg3);">Note</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: .8px; color: var(--text3); font-weight: 700; padding: 9px 12px; border-bottom: 1.5px solid var(--border); text-align: left; background: var(--bg3);">Durée</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: .8px; color: var(--text3); font-weight: 700; padding: 9px 12px; border-bottom: 1.5px solid var(--border); text-align: left; background: var(--bg3);">Thèmes</th>
                    <th style="font-size: 11px; text-transform: uppercase; letter-spacing: .8px; color: var(--text3); font-weight: 700; padding: 9px 12px; border-bottom: 1.5px solid var(--border); text-align: center; background: var(--bg3);">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($sessions as $session)
                    <tr>
                        <td style="padding: 11px 12px; border-bottom: 1px solid var(--border); font-size: 13px; color: var(--text);">
                            {{ $session->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td style="padding: 11px 12px; border-bottom: 1px solid var(--border); font-size: 13px;">
                            {{ $session->is_exam ? '📝 Examen' : '🏋️ Entraînement' }}
                        </td>
                        <td style="padding: 11px 12px; border-bottom: 1px solid var(--border);">
                                <span class="pill pill-gray" style="display: inline-block; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 600; background: var(--bg3); color: var(--text2);">
                                    @switch($session->level_filter)
                                        @case('all') Tous @break
                                        @case('easy') Licence · Fond. @break
                                        @case('medium') Intermédiaire @break
                                        @case('hard') Master · Avancé @break
                                    @endswitch
                                </span>
                        </td>
                        <td style="padding: 11px 12px; border-bottom: 1px solid var(--border); font-size: 13px; font-weight: 600;">
                            {{ $session->correct_count }}/{{ $session->question_count }}
                            ({{ round($session->correct_count / $session->question_count * 100) }}%)
                        </td>
                        <td style="padding: 11px 12px; border-bottom: 1px solid var(--border);">
                            <x-grade-pill :grade="$session->grade" />
                        </td>
                        <td style="padding: 11px 12px; border-bottom: 1px solid var(--border); font-size: 13px; color: var(--text3);">
                            {{ $session->duration_formatted }}
                        </td>
                        <td style="padding: 11px 12px; border-bottom: 1px solid var(--border); font-size: 11px; color: var(--text2);">
                            {{ $session->sessionTopics->take(3)->map(fn($st) => $st->topic->label)->join(', ') }}
                            @if($session->sessionTopics->count() > 3)…@endif
                        </td>
                        <td style="padding: 11px 12px; border-bottom: 1px solid var(--border); text-align: center;">
                            <a href="{{ route('history.show', $session) }}" class="btn btn-sm btn-secondary">👁 Voir</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div style="margin-top: 1.5rem;">
                {{ $sessions->links() }}
            </div>
        @else
            <x-empty-state
                icon="📋"
                title="Aucune session"
                message="Vous n'avez pas encore passé de quiz. Lancez votre première session !"
            />
            <div style="text-align: center; margin-top: 1rem;">
                <a href="{{ route('quiz.setup') }}" class="btn btn-primary">🎯 Passer un quiz</a>
            </div>
        @endif
    </div>
@endsection
