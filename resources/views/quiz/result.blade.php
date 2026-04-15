@extends('layouts.app')

@section('title', 'Résultats du quiz')

@push('styles')
    <style>
        .res-hero {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            margin-bottom: 1.25rem;
            max-width: 760px;
            margin-left: auto;
            margin-right: auto;
            box-shadow: var(--shadow-md);
        }
        .res-grade {
            font-size: 72px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: .2rem;
            letter-spacing: -2px;
        }
        .res-mention {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: .4rem;
        }
        .res-detail {
            font-size: 13px;
            color: var(--text2);
        }
        .res-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: .75rem;
            margin-top: 1.25rem;
        }
        .rs-box {
            background: var(--bg3);
            border-radius: var(--rs);
            padding: .875rem;
            text-align: center;
            border: 1px solid var(--border);
        }
        .rs-val {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.3px;
        }
        .rs-lbl {
            font-size: 11px;
            color: var(--text3);
            margin-top: 2px;
            font-weight: 500;
        }
    </style>
@endpush

@section('content')
    @php
        $gradeColor = $session->grade >= 14 ? 'var(--green)' : ($session->grade >= 10 ? 'var(--amber)' : 'var(--red)');
    @endphp

    <div class="res-hero">
        <div style="display: inline-block; background: #eef1fb; color: #1e40af; font-size: 11px; font-weight: 700; padding: 4px 14px; border-radius: 20px; margin-bottom: 1rem; letter-spacing: .5px; border: 1px solid rgba(30,64,175,0.2);">
            ISI CLOUD ACADEMY · RÉSULTATS
        </div>

        <div class="res-grade" style="color: {{ $gradeColor }};">{{ $session->grade }}/20</div>
        <div class="res-mention">{{ $session->mention }}</div>
        <div class="res-detail">
            +{{ $session->xp_earned }} XP · {{ $session->correct_count }}/{{ $session->question_count }} bonnes réponses
        </div>

        <div class="res-stats">
            <div class="rs-box">
                <div class="rs-val" style="color: var(--green);">{{ $session->correct_count }}</div>
                <div class="rs-lbl">Correctes</div>
            </div>
            <div class="rs-box">
                <div class="rs-val" style="color: var(--red);">{{ $session->question_count - $session->correct_count }}</div>
                <div class="rs-lbl">Incorrectes</div>
            </div>
            <div class="rs-box">
                <div class="rs-val">{{ $session->duration_formatted }}</div>
                <div class="rs-lbl">Temps</div>
            </div>
            <div class="rs-box">
                <div class="rs-val" style="color: var(--uahb);">+{{ $session->xp_earned }}</div>
                <div class="rs-lbl">XP gagnés</div>
            </div>
        </div>
    </div>

    <div class="card" style="max-width: 760px; margin: 0 auto 1.25rem;">
        <div class="card-title">Performance par thème</div>

        @foreach($session->sessionTopics as $sessionTopic)
            <x-progress-bar
                :label="$sessionTopic->topic->label"
                :percentage="$sessionTopic->success_rate"
                :color="$sessionTopic->topic->color"
                :value="$sessionTopic->correct_count . '/' . $sessionTopic->question_count"
            />
        @endforeach
    </div>

    <div style="max-width: 760px; margin: 0 auto; display: flex; gap: 10px;">
        <a href="{{ route('quiz.setup') }}" class="btn btn-primary">🔄 Nouveau quiz</a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">📊 Tableau de bord</a>
        <a href="{{ route('history.show', $session) }}" class="btn btn-secondary">📋 Voir le détail</a>
    </div>
@endsection
