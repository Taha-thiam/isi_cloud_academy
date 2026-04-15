@props(['label', 'percentage', 'color' => '#1e40af', 'value' => null])

<div class="prog-row" style="display: flex; align-items: center; gap: 10px; margin-bottom: 9px;">
    <div class="prog-name" style="font-size: 12px; font-weight: 600; color: var(--text); min-width: 95px;">{{ $label }}</div>
    <div class="prog-bg" style="flex: 1; height: 7px; background: #e8ecf8; border-radius: 4px; overflow: hidden;">
        <div class="prog-fill" style="height: 7px; border-radius: 4px; width: {{ $percentage }}%; background: {{ $color }}; transition: width .8s cubic-bezier(.4,0,.2,1);"></div>
    </div>
    <div class="prog-pct" style="font-size: 12px; color: var(--text2); font-weight: 600; min-width: 50px; text-align: right;">
        {{ $value ?? $percentage . '%' }}
    </div>
</div>
