@props(['grade'])

@php
    $color = $grade >= 14 ? 'green' : ($grade >= 10 ? 'amber' : 'red');
    $classes = [
        'green' => 'pill-green',
        'amber' => 'pill-amber',
        'red' => 'pill-red',
    ];
@endphp

<span class="pill {{ $classes[$color] }}" style="display: inline-block; padding: 3px 9px; border-radius: 20px; font-size: 11px; font-weight: 600;
    @if($color === 'green') background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0;
    @elseif($color === 'amber') background: #fffbeb; color: #b45309; border: 1px solid #fde68a;
    @else background: #fff5f5; color: #dc2626; border: 1px solid #fecaca; @endif">
    {{ $grade }}/20
</span>
