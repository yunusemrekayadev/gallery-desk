@extends('layouts.gallery')
@section('title', __('gallery.home'))
@section('main-class', 'gallery-home')

@section('content')
    @php($locale = app()->getLocale())
    <section class="page-intro" aria-labelledby="home-title">
        <p class="eyebrow"><span></span>{{ __('gallery.program') }}</p>
        <h1 id="home-title">{{ __('gallery.home') }}</h1>
        <p>{{ __('gallery.home_intro') }}</p>
    </section>

    @if($featured)
        <article class="feature" aria-labelledby="featured-title">
            <div class="feature-copy">
                <p class="eyebrow"><span></span>{{ __('gallery.featured') }}</p>
                <h2 id="featured-title">{{ $featured->localized('title') }}</h2>
                <p class="feature-summary">{{ \Illuminate\Support\Str::limit($featured->localized('description'), 228) }}</p>
                <x-exhibition-meta :exhibition="$featured" />
                <a class="button feature-button" href="{{ route('gallery.show', ['locale' => $locale, 'exhibition' => $featured->slug]) }}">
                    {{ __('gallery.open_exhibition') }} <x-symbol name="arrow" />
                </a>
            </div>
            <x-art-image :artwork="$featured->cover" :exhibition="$featured" eager class="feature-image" />
        </article>
    @endif

    @if($exhibitions->isNotEmpty())
        <section class="archive" aria-labelledby="archive-title">
            <h2 id="archive-title">{{ __('gallery.more_exhibitions') }}</h2>
            <div class="archive-grid">
                @foreach($exhibitions as $exhibition)
                    <article class="archive-card">
                        <x-art-image :artwork="$exhibition->cover" :exhibition="$exhibition" />
                        <div class="archive-copy">
                            <h3><a href="{{ route('gallery.show', ['locale' => $locale, 'exhibition' => $exhibition->slug]) }}">{{ $exhibition->localized('title') }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit($exhibition->localized('description'), 190) }}</p>
                            <x-exhibition-meta :exhibition="$exhibition" />
                            <span class="card-arrow"><x-symbol name="arrow" /></span>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @elseif(!$featured)
        <p class="empty">{{ __('gallery.no_exhibitions') }}</p>
    @endif
    <x-pagination :paginator="$exhibitions" />
@endsection
