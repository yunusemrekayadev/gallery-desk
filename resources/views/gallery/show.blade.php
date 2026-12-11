@extends('layouts.gallery')
@section('title', $exhibition->localized('title'))
@section('main-class', 'gallery-show')

@section('content')
    @php($locale = app()->getLocale())
    <a class="backlink" href="{{ route('gallery.index', ['locale' => $locale]) }}"><x-symbol name="back" />{{ __('gallery.back_to_gallery') }}</a>
    <section class="feature detail-feature" aria-labelledby="exhibition-title">
        <div class="feature-copy">
            <p class="eyebrow"><span></span>{{ __('gallery.program') }}</p>
            <h1 id="exhibition-title">{{ $exhibition->localized('title') }}</h1>
            <p class="feature-summary long-description">{{ $exhibition->localized('description') }}</p>
            <x-exhibition-meta :exhibition="$exhibition" />
        </div>
        <x-art-image :artwork="$exhibition->cover" :exhibition="$exhibition" eager class="feature-image" />
    </section>

    <section class="artwork-section" aria-labelledby="works-title">
        <div class="section-heading"><h2 id="works-title">{{ __('gallery.works') }}</h2><span>{{ trans_choice('gallery.artwork_count', $artworks->total()) }}</span></div>
        @if($artworks->isEmpty())
            <p class="empty">{{ __('gallery.no_works') }}</p>
        @else
            <div class="artwork-grid">
                @foreach($artworks as $artwork)
                    <article class="work-card">
                        <x-art-image :artwork="$artwork" :exhibition="$exhibition" />
                        <div>
                            <p class="work-artist">{{ $artwork->artist }}</p>
                            <h3>{{ $artwork->localized('title') }}@if($artwork->year), <span>{{ $artwork->year }}</span>@endif</h3>
                            <p>{{ $artwork->localized('medium') }}@if($artwork->dimensions) · {{ $artwork->dimensions }}@endif</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
        <x-pagination :paginator="$artworks" />
    </section>
@endsection
