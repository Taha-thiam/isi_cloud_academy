@php
    $titles = [
        'dashboard' => 'Tableau de bord',
        'quiz.setup' => 'Configuration du quiz',
        'quiz.play' => 'Quiz en cours',
        'quiz.result' => 'Résultats',
        'history.index' => 'Mes résultats',
        'history.show' => 'Détail de la session',
        'admin.users.index' => 'Gestion des étudiants',
        'admin.users.create' => 'Nouvel étudiant',
        'admin.users.edit' => 'Modifier l\'étudiant',
        'admin.users.show' => 'Profil étudiant',
        'admin.perf.index' => 'Performances globales',
        'admin.sessions.index' => 'Toutes les sessions',
        'admin.questions.index' => 'Gestion des questions',
        'admin.questions.create' => 'Nouvelle question',
        'admin.questions.edit' => 'Modifier la question',
    ];
    $title = $titles[request()->route()->getName()] ?? 'ISI Cloud Academy';
@endphp

<div class="topbar" style="background: #fff; border-bottom: 1px solid var(--border); padding: .875rem 1.75rem; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 50; box-shadow: var(--shadow);">
    <div class="topbar-title" style="font-size: 16px; font-weight: 700; color: var(--text);">{{ $title }}</div>
    <div class="topbar-right" style="display: flex; align-items: center; gap: 8px;">
        <div class="xp-badge" style="background: var(--bg3); border: 1.5px solid rgba(30,64,175,0.2); padding: 4px 11px; border-radius: 20px; font-size: 12px; font-weight: 500; color: var(--text2);">
            Niv. <span style="color: #1e40af; font-weight: 700;">{{ auth()->user()->level }}</span>
        </div>
        <div class="xp-badge" style="background: var(--bg3); border: 1.5px solid rgba(30,64,175,0.2); padding: 4px 11px; border-radius: 20px; font-size: 12px; font-weight: 500; color: var(--text2);">
            <span style="color: #1e40af; font-weight: 700;">{{ auth()->user()->xp }}</span> XP
        </div>
    </div>
</div>
