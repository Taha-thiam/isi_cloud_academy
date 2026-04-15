@props(['topic', 'selected' => false])

<div class="topic-card {{ $selected ? 'sel' : '' }}"
     data-topic-id="{{ $topic->id }}"
     style="padding: 9px 11px; border-radius: var(--rs); border: 1.5px solid {{ $selected ? $topic->color : 'var(--border)' }}; cursor: pointer; transition: all .15s; display: flex; align-items: center; gap: 7px; background: #fff; {{ $selected ? 'box-shadow: 0 0 0 3px '.$topic->color.'20;' : '' }}">
    <span class="topic-ico" style="font-size: 15px;">{{ $topic->icon }}</span>
    <span class="topic-name" style="font-size: 12px; font-weight: 600; color: var(--text);">{{ $topic->label }}</span>
</div>
