@extends('layouts.gallery')
@section('title', $exhibition->exists ? __('gallery.edit_exhibition') : __('gallery.new_exhibition'))
@section('main-class', 'studio editor')

@section('content')
    @php($locale = app()->getLocale())
    <a class="backlink" href="{{ route('studio.index', ['locale' => $locale]) }}"><x-symbol name="back" />{{ __('gallery.back_to_studio') }}</a>
    <div class="studio-heading">
        <div>
            <p class="eyebrow"><span></span>{{ __('gallery.exhibition_details') }}</p>
            <h1>{{ $exhibition->exists ? $exhibition->localized('title') : __('gallery.new_exhibition') }}</h1>
        </div>
        @if($exhibition->exists && $exhibition->visible())
            <a class="button secondary" href="{{ route('gallery.show', ['locale' => $locale, 'exhibition' => $exhibition->slug]) }}">{{ __('gallery.public_page') }} <x-symbol name="arrow" /></a>
        @endif
    </div>
    <x-form-errors />
    <div class="editor-grid">
        <form class="studio-panel edit-form" method="post"
            action="{{ $exhibition->exists ? route('studio.exhibitions.update', compact('locale', 'exhibition')) : route('studio.exhibitions.store', ['locale' => $locale]) }}">
            @csrf
            @if($exhibition->exists) @method('PUT') @endif
            <h2>{{ __('gallery.exhibition_details') }}</h2>
            <x-field name="slug" :label="__('gallery.exhibition_fields.slug')" :value="$exhibition->slug"
                :help="__('gallery.slug_help')" :limit="80" required />
            <div class="form-grid">
                <x-field name="starts_on" :label="__('gallery.date_from')" :value="$exhibition->starts_on?->toDateString()" type="date" required />
                <x-field name="ends_on" :label="__('gallery.date_to')" :value="$exhibition->ends_on?->toDateString()" type="date" required />
            </div>
            <div class="translation-forms">
                @foreach(['tr', 'en'] as $language)
                    <fieldset>
                        <legend>{{ __('gallery.translation_'.$language) }}</legend>
                        <x-field :name="'title_'.$language" :label="__('gallery.exhibition_fields.title_'.$language)"
                            :value="$exhibition->localized('title', $language)" :limit="120" required />
                        <x-field :name="'description_'.$language" :label="__('gallery.exhibition_fields.description_'.$language)"
                            :value="$exhibition->localized('description', $language)" :limit="4000" type="textarea" required />
                        <x-field :name="'venue_'.$language" :label="__('gallery.exhibition_fields.venue_'.$language)"
                            :value="$exhibition->localized('venue', $language)" :limit="120" required />
                    </fieldset>
                @endforeach
            </div>
            <div class="form-actions">
                <button type="submit" class="button primary">{{ $exhibition->exists ? __('gallery.save_exhibition') : __('gallery.new_draft') }}<x-symbol name="arrow" /></button>
            </div>
        </form>

        @if($exhibition->exists)
            <div class="editor-sidebar">
                <section class="studio-panel publish-panel" aria-labelledby="publish-title">
                    <div class="section-heading"><h2 id="publish-title">{{ __('gallery.publication') }}</h2>
                        <span @class(['status-badge', 'published' => $exhibition->visible()])>{{ __('gallery.'.($exhibition->visible() ? 'published' : 'draft')) }}</span>
                    </div>
                    <p>{{ __($exhibition->visible() ? 'gallery.publish_help' : 'gallery.draft_help') }}</p>
                    <form method="post" action="{{ route('studio.exhibitions.publication', compact('locale', 'exhibition')) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="published" value="{{ $exhibition->visible() ? 0 : 1 }}">
                        <button type="submit" @class(['button', $exhibition->visible() ? 'secondary' : 'primary'])>
                            {{ __($exhibition->visible() ? 'gallery.unpublish' : 'gallery.publish') }}
                        </button>
                    </form>
                </section>
                <section class="studio-panel work-panel" aria-labelledby="studio-works-title">
                    <div class="section-heading"><h2 id="studio-works-title">{{ __('gallery.works') }}</h2>
                        <span>{{ trans_choice('gallery.artwork_count', $artworks->total()) }}</span>
                    </div>
                    <div class="work-actions">
                        <a class="button secondary" href="{{ route('studio.artworks.create', compact('locale', 'exhibition')) }}"><x-symbol name="plus" />{{ __('gallery.new_artwork') }}</a>
                        @if($artworks->total())
                            <a class="button secondary" href="{{ route('studio.exhibitions.labels', compact('locale', 'exhibition')) }}"><x-symbol name="print" />{{ __('gallery.print_labels') }}</a>
                        @endif
                    </div>
                    @forelse($artworks as $artwork)
                        <div class="mini-work">
                            <strong><a href="{{ route('studio.artworks.edit', compact('locale', 'exhibition', 'artwork')) }}">{{ $artwork->localized('title') }}</a></strong>
                            <span>{{ $artwork->artist }}</span>
                            <a class="small-link" href="{{ route('studio.exhibitions.labels', ['locale' => $locale, 'exhibition' => $exhibition, 'artwork' => $artwork->id]) }}">{{ __('gallery.print_one') }}</a>
                        </div>
                    @empty
                        <p>{{ __('gallery.no_studio_works') }}</p>
                    @endforelse
                    <x-pagination :paginator="$artworks" />
                </section>
            </div>
        @endif
    </div>
@endsection
