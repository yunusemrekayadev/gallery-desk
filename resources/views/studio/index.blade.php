@extends('layouts.gallery')
@section('title', __('gallery.dashboard_title'))
@section('main-class', 'studio')

@section('content')
    @php($locale = app()->getLocale())
    <div class="studio-heading">
        <div><h1>{{ __('gallery.dashboard_title') }}</h1><p>{{ __('gallery.dashboard_intro') }}</p></div>
        <a class="button primary" href="{{ route('studio.exhibitions.create', ['locale' => $locale]) }}"><x-symbol name="plus" />{{ __('gallery.new_exhibition') }}</a>
    </div>
    <dl class="studio-stats">
        <div><dt><x-symbol name="check" />{{ __('gallery.published') }}</dt><dd>{{ $publishedCount }}</dd></div>
        <div><dt><x-symbol name="edit" />{{ __('gallery.draft') }}</dt><dd>{{ $draftCount }}</dd></div>
        <div><dt><x-symbol name="layers" />{{ __('gallery.artwork_total') }}</dt><dd>{{ $allArtwork }}</dd></div>
    </dl>
    <section class="studio-panel" aria-labelledby="studio-list-title">
        <div class="section-heading studio-section-heading"><h2 id="studio-list-title">{{ __('gallery.home') }}</h2>
            <nav class="filters" aria-label="{{ __('gallery.publication') }}">
                @foreach(['all', 'published', 'draft'] as $option)
                    <a href="{{ route('studio.index', ['locale' => $locale, 'status' => $option]) }}"
                        @if(($status ?? 'all') === $option) aria-current="page" @endif>{{ __('gallery.'.$option) }}</a>
                @endforeach
            </nav>
        </div>
        @if($exhibitions->isEmpty())
            <p class="empty">{{ __('gallery.no_studio_exhibitions') }}</p>
        @else
            <ul class="studio-list">
                @foreach($exhibitions as $exhibition)
                    <li>
                        <x-art-image :artwork="$exhibition->cover" :exhibition="$exhibition" studio class="studio-thumb" />
                        <div class="studio-list-text">
                            <h3><a href="{{ route('studio.exhibitions.edit', compact('locale', 'exhibition')) }}">{{ $exhibition->localized('title') }}</a></h3>
                            <p>{{ $exhibition->localized('venue') }} · {{ trans_choice('gallery.artwork_count', $exhibition->artworks_count) }}</p>
                        </div>
                        <div class="studio-row-tools">
                            <span @class(['status-badge', 'published' => $exhibition->visible()])>{{ __('gallery.'.($exhibition->visible() ? 'published' : 'draft')) }}</span>
                            <a class="icon-link" href="{{ route('studio.exhibitions.edit', compact('locale', 'exhibition')) }}"
                                aria-label="{{ __('gallery.edit_exhibition') }} · {{ $exhibition->localized('title') }}"><x-symbol name="arrow" /></a>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
        <x-pagination :paginator="$exhibitions" />
    </section>
@endsection
