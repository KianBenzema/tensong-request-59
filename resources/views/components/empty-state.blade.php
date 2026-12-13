@props(['title', 'icon' => 'music', 'compact' => false])
<div {{ $attributes->class(['empty-state', 'compact-empty' => $compact]) }}>
    <x-icon :name="$icon" :size="28" class="empty-icon" />
    <h3>{{ $title }}</h3>
    <div class="empty-body">{{ $slot }}</div>
</div>
