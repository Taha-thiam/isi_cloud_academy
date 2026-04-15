@props(['niveau'])

@php
    $config = [
        'bachelor' => ['class' => 'pill-blue', 'label' => 'Licence', 'style' => 'background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;'],
        'master' => ['class' => 'pill-master', 'label' => 'Master', 'style' => 'background: #fff7ed; color: #ea580c; border: 1px solid #fed7aa;'],
        'admin' => ['class' => 'pill-uahb', 'label' => 'Admin', 'style' => 'background: #eef1fb; color: #1e40af; border: 1px solid rgba(30,64,175,0.25);'],
    ][$niveau] ?? ['class' => 'pill-gray', 'label' => $niveau, 'style' => 'background: var(--bg3); color: var(--text2); border: 1px solid var(--border2);'];
@endphp

<span class="pill {{ $config['class'] }}" style="display: inline-block; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 600; {{ $config['style'] }}">
    {{ $config['label'] }}
</span>
