@props(['item', 'large' => false])
<div {{ $attributes->class(['song-art', 'song-art-large' => $large]) }}>
    @if($item->album_artwork_url)
        <img src="{{ $item->album_artwork_url }}" alt="" loading="lazy" referrerpolicy="no-referrer">
    @else
        <x-icon name="music" :size="$large ? 32 : 22" />
    @endif
</div>
