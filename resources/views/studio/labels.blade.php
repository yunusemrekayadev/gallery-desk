@extends('layouts.gallery')
@section('title', __('gallery.labels_title'))
@section('main-class', 'studio labels-page')

@section('content')
    @php
        $locale = app()->getLocale();
        $activeLanguage = count($languages) === 2 ? 'both' : $languages[0];
    @endphp
    <div class="print-toolbar">
        <a class="backlink" href="{{ route('studio.exhibitions.edit', compact('locale', 'exhibition')) }}"><x-symbol name="back" />{{ __('gallery.back_to_exhibition') }}</a>
        <div class="studio-heading">
            <div><p class="eyebrow"><span></span>{{ $exhibition->localized('title') }}</p>
                <h1>{{ __('gallery.labels_title') }}</h1><p>{{ __('gallery.labels_intro') }}</p></div>
            @if($artworks->isNotEmpty())
                <button class="button primary" type="button" data-print><x-symbol name="print" />{{ __('gallery.print') }}</button>
            @endif
        </div>
        <nav class="filters label-filters" aria-label="{{ __('gallery.label_language') }}">
            @foreach(['both' => __('gallery.both'), 'tr' => 'Türkçe', 'en' => 'English'] as $option => $label)
                <a href="{{ route('studio.exhibitions.labels', ['locale' => $locale, 'exhibition' => $exhibition, 'language' => $option, 'artwork' => $artworkId]) }}"
                    @if($option === $activeLanguage) aria-current="page" @endif
                    @if($option !== 'both') lang="{{ $option }}" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>
    @if($artworks->isEmpty())
        <p class="empty">{{ __('gallery.no_labels') }}</p>
    @else
        <div class="labels-grid">
            @foreach($artworks as $artwork)
                <article class="wall-label">
                    <p class="label-artist">{{ $artwork->artist }}</p>
                    @foreach($languages as $language)
                        <div class="label-language" lang="{{ $language }}">
                            <h2>{{ $artwork->localized('title', $language) }}@if($artwork->year), {{ $artwork->year }}@endif</h2>
                            <p>{{ $artwork->localized('medium', $language) }}</p>
                        </div>
                    @endforeach
                    @if($artwork->dimensions)<p class="label-dimensions">{{ $artwork->dimensions }}</p>@endif
                </article>
            @endforeach
        </div>
    @endif
@endsection
