@props(['rank', 'user', 'average', 'sessions'])

@php
    $medals = [1 => '🥇', 2 => '🥈', 3 => '🥉'];
    $gradeColor = $average >= 14 ? 'var(--green)' : ($average >= 10 ? 'var(--amber)' : 'var(--red)');
@endphp

<div style="display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid var(--border);">
    <div style="min-width: 24px; text-align: center;">
        {{ $medals[$rank] ?? '#' . $rank }}
    </div>
    <div style="flex: 1;">
        <div style="font-size: 13px; font-weight: 600;">{{ $user->full_name }}</div>
        <div style="font-size: 11px; color: var(--text3);">
            <x-niveau-pill :niveau="$user->niveau" />
            {{ $user->classe }} · {{ $sessions }} quiz
        </div>
    </div>
    <div style="font-size: 15px; font-weight: 800; color: {{ $gradeColor }};">{{ $average }}/20</div>
</div>
