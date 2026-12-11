@props(['artwork' => null, 'exhibition', 'studio' => false, 'eager' => false])

@php
    $source = null;
    if ($artwork?->image_path) {
        $source = $studio
            ? route('studio.artworks.image', ['locale' => app()->getLocale(), 'exhibition' => $exhibition, 'artwork' => $artwork])
            : route('gallery.image', ['locale' => app()->getLocale(), 'exhibition' => $exhibition->slug, 'artwork' => $artwork->id]);
    } elseif ($artwork) {
        $source = $artwork->demoImageUrl();
    }
@endphp
<div {{ $attributes->class(['art-image']) }}>
    @if($source)
        <img src="{{ $source }}" alt="{{ $artwork->localized('title') }} · {{ $artwork->artist }}"
            @if($eager) fetchpriority="high" @else loading="lazy" decoding="async" @endif>
    @else
        <span class="image-placeholder"><x-symbol name="image" /></span>
    @endif
</div>
