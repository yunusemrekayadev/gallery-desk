@extends('layouts.gallery')
@section('title', $artwork->exists ? __('gallery.edit_artwork') : __('gallery.new_artwork'))
@section('main-class', 'studio editor')

@section('content')
    @php($locale = app()->getLocale())
    <a class="backlink" href="{{ route('studio.exhibitions.edit', compact('locale', 'exhibition')) }}"><x-symbol name="back" />{{ __('gallery.back_to_exhibition') }}</a>
    <div class="studio-heading">
        <div><p class="eyebrow"><span></span>{{ $exhibition->localized('title') }}</p>
            <h1>{{ $artwork->exists ? $artwork->localized('title') : __('gallery.new_artwork') }}</h1></div>
    </div>
    <x-form-errors />
    <div class="editor-grid">
        <form class="studio-panel edit-form" method="post" enctype="multipart/form-data"
            action="{{ $artwork->exists ? route('studio.artworks.update', compact('locale', 'exhibition', 'artwork')) : route('studio.artworks.store', compact('locale', 'exhibition')) }}">
            @csrf
            @if($artwork->exists) @method('PUT') @endif
            <h2>{{ __('gallery.artwork_details') }}</h2>
            <x-field name="artist" :label="__('gallery.artist')" :value="$artwork->artist" :limit="120" required />
            <div class="form-grid">
                <x-field name="year" :label="__('gallery.year')" :value="$artwork->year" type="number" :minimum="1" :maximum="2200"/>
                <x-field name="dimensions" :label="__('gallery.dimensions')" :value="$artwork->dimensions" :limit="100" />
            </div>
            <div class="translation-forms">
                @foreach(['tr', 'en'] as $language)
                    <fieldset>
                        <legend>{{ __('gallery.translation_'.$language) }}</legend>
                        <x-field :name="'title_'.$language" :label="__('gallery.artwork_fields.title_'.$language)"
                            :value="$artwork->localized('title', $language)" :limit="120" required />
                        <x-field :name="'medium_'.$language" :label="__('gallery.artwork_fields.medium_'.$language)"
                            :value="$artwork->localized('medium', $language)" :limit="160" required />
                    </fieldset>
                @endforeach
            </div>
            <div class="form-grid artwork-settings">
                <x-field name="position" :label="__('gallery.artwork_fields.position')" :value="$artwork->position"
                    type="number" :minimum="0" :maximum="999" required />
                <x-field name="image" :label="__('gallery.image')" type="file" :help="__('gallery.image_help')" />
            </div>
            <div class="form-actions"><button type="submit" class="button primary">{{ __('gallery.save_artwork') }} <x-symbol name="arrow" /></button></div>
        </form>

        @if($artwork->exists)
            <div class="editor-sidebar">
                @if($artwork->image_path || $artwork->demoImageUrl())
                    <x-art-image :artwork="$artwork" :exhibition="$exhibition" studio class="artwork-preview" />
                @endif
                <div class="studio-panel">
                    <form method="post" data-confirm="{{ __('gallery.delete_prompt') }}" action="{{ route('studio.artworks.destroy', compact('locale', 'exhibition', 'artwork')) }}">
                        @csrf
                        @method('DELETE')
                        <button class="button danger" type="submit">{{ __('gallery.delete_artwork') }}</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection
