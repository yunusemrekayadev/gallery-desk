@extends('layouts.gallery')
@section('title', __('gallery.page_missing'))
@section('main-class', 'login-page')

@section('content')
    <div class="login-card">
        <h1>{{ __('gallery.page_missing') }}</h1>
        <a class="button secondary" href="{{ route('gallery.index', ['locale' => app()->getLocale()]) }}"><x-symbol name="back" />{{ __('gallery.back_to_gallery') }}</a>
    </div>
@endsection
