@props(['item'])
{{ $item->destination === 'event' ? ($item->event->event_name ?? 'Event') : 'RADOS' }}
