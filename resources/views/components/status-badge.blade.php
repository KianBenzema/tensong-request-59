@props(['status', 'label' => null])
<span {{ $attributes->class(['status-badge', 'status-' . $status]) }}>{{ $label ?? ucfirst($status) }}</span>
