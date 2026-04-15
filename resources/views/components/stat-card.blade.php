@props(['icon', 'value', 'label', 'color' => '#1e40af'])

<div class="stat-card" style="background: #fff; border: 1.5px solid var(--border); border-radius: var(--r); padding: 1.1rem 1.25rem; box-shadow: var(--shadow); position: relative; overflow: hidden;">
    <div style="position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: {{ $color }}; border-radius: 4px 0 0 4px;"></div>
    <div class="stat-ico" style="font-size: 20px; margin-bottom: 6px;">{{ $icon }}</div>
    <div class="stat-val" style="font-size: 26px; font-weight: 800; color: var(--text); letter-spacing: -.5px;">{{ $value }}</div>
    <div class="stat-lbl" style="font-size: 11px; color: var(--text2); margin-top: 2px; font-weight: 500;">{{ $label }}</div>
</div>
