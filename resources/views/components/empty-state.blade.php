@props(['icon' => '📋', 'title' => 'Aucune donnée', 'message' => 'Aucun élément à afficher pour le moment.'])

<div class="empty" style="text-align: center; padding: 3rem; color: var(--text3);">
    <div class="empty-ico" style="font-size: 36px; margin-bottom: .75rem;">{{ $icon }}</div>
    <div class="empty-txt" style="font-size: 13px; line-height: 1.6;">
        <strong>{{ $title }}</strong><br>
        {{ $message }}
    </div>
</div>
