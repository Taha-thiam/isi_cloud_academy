@extends('layouts.app')

@section('title', 'Performances globales')

@section('content')
    <div class="sec-title">Performances globales</div>
    <div class="sec-sub">Vue d'ensemble des résultats Licence &amp; Master</div>

    <div class="grid-4" style="margin-bottom: 1.5rem;">
        <x-stat-card icon="👥" :value="$stats['total_students']" label="Étudiants inscrits" color="#1e40af" />
        <x-stat-card icon="🎯" :value="$stats['total_sessions']" label="Sessions totales" color="#d97706" />
        <x-stat-card icon="📈" :value="number_format($stats['average_grade'], 1) . '/20'" label="Moyenne globale" color="#16a34a" />
        <x-stat-card icon="✅" :value="$stats['pass_rate'] . '%'" label="Taux de réussite" color="#7c3aed" />
    </div>

    <div class="grid-2" style="margin-bottom: 1.5rem;">
        <div class="card">
            <div class="card-title">🏆 Classement général</div>
            @if(count($ranking) > 0)
                @foreach($ranking as $item)
                    <x-ranking-row
                        :rank="$item['rank']"
                        :user="$item['user']"
                        :average="$item['avg_grade']"
                        :sessions="$item['sessions_count']"
                    />
                @endforeach
            @else
                <x-empty-state icon="🏆" message="Aucune donnée de classement." />
            @endif
        </div>

        <div class="card">
            <div class="card-title">📊 Réussite par thème</div>
            @if(count($topicPerformance) > 0)
                @foreach($topicPerformance as $perf)
                    <x-progress-bar
                        :label="$perf['topic']->label"
                        :percentage="$perf['success_rate']"
                        :color="$perf['success_rate'] >= 70 ? 'var(--green)' : ($perf['success_rate'] >= 50 ? 'var(--amber)' : 'var(--red)')"
                        :value="$perf['success_rate'] . '%'"
                    />
                @endforeach
            @else
                <x-empty-state message="Aucune donnée par thème." />
            @endif
        </div>
    </div>

    <div class="grid-2" style="margin-bottom: 1.5rem;">
        <div class="card">
            <div class="card-title">🎓 Licence — Résultats</div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <div style="font-size: 11px; color: var(--text3);">Étudiants</div>
                    <div style="font-size: 24px; font-weight: 700;">{{ $bachelorStats['student_count'] }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; color: var(--text3);">Sessions</div>
                    <div style="font-size: 24px; font-weight: 700;">{{ $bachelorStats['total_sessions'] }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; color: var(--text3);">Moyenne</div>
                    <div style="font-size: 24px; font-weight: 700;">{{ number_format($bachelorStats['average_grade'], 1) }}/20</div>
                </div>
                <div>
                    <div style="font-size: 11px; color: var(--text3);">Taux réussite</div>
                    <div style="font-size: 24px; font-weight: 700; color: var(--green);">{{ $bachelorStats['pass_rate'] }}%</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-title">🏅 Master — Résultats</div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <div style="font-size: 11px; color: var(--text3);">Étudiants</div>
                    <div style="font-size: 24px; font-weight: 700;">{{ $masterStats['student_count'] }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; color: var(--text3);">Sessions</div>
                    <div style="font-size: 24px; font-weight: 700;">{{ $masterStats['total_sessions'] }}</div>
                </div>
                <div>
                    <div style="font-size: 11px; color: var(--text3);">Moyenne</div>
                    <div style="font-size: 24px; font-weight: 700;">{{ number_format($masterStats['average_grade'], 1) }}/20</div>
                </div>
                <div>
                    <div style="font-size: 11px; color: var(--text3);">Taux réussite</div>
                    <div style="font-size: 24px; font-weight: 700; color: var(--green);">{{ $masterStats['pass_rate'] }}%</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Détail par étudiant</div>
        @if(count($studentDetails) > 0)
            <table class="tbl" style="width: 100%;">
                <thead>
                <tr>
                    <th>Étudiant</th>
                    <th>Niveau</th>
                    <th>Classe</th>
                    <th>Quiz</th>
                    <th>✓ Réussis</th>
                    <th>✗ Échoués</th>
                    <th>Taux</th>
                    <th>Moyenne</th>
                    <th>Meilleur</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($studentDetails as $detail)
                    <tr>
                        <td style="font-weight: 600;">{{ $detail['user']->full_name }}</td>
                        <td><x-niveau-pill :niveau="$detail['user']->niveau" /></td>
                        <td>{{ $detail['user']->classe ?? '—' }}</td>
                        <td>{{ $detail['sessions_count'] }}</td>
                        <td style="color: var(--green); font-weight: 600;">{{ $detail['passed_count'] }}</td>
                        <td style="color: var(--red); font-weight: 600;">{{ $detail['failed_count'] }}</td>
                        <td>
                            @if($detail['sessions_count'] > 0)
                                <span class="pill {{ $detail['pass_rate'] >= 50 ? 'pill-green' : 'pill-red' }}">
                                        {{ $detail['pass_rate'] }}%
                                    </span>
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if($detail['average_grade'] > 0)
                                <x-grade-pill :grade="$detail['average_grade']" />
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if($detail['best_grade'] > 0)
                                <x-grade-pill :grade="$detail['best_grade']" />
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.users.show', $detail['user']) }}" class="btn btn-sm btn-secondary">👁 Voir</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <x-empty-state message="Aucun étudiant avec des sessions." />
        @endif
    </div>
@endsection
