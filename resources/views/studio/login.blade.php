@extends('layouts.gallery')
@section('title', __('gallery.login'))
@section('main-class', 'login-page')

@section('content')
    <section class="login-card" aria-labelledby="login-title">
        <span class="studio-icon"><x-symbol name="arch" /></span>
        <h1 id="login-title">{{ __('gallery.login_heading') }}</h1>
        <p>{{ __('gallery.login_intro') }}</p>
        <x-form-errors />
        <form method="post" action="{{ route('login.store', ['locale' => app()->getLocale()]) }}">
            @csrf
            <x-field name="email" :label="__('gallery.email')" type="email" autocomplete="username" :limit="254" required />
            <x-field name="password" :label="__('gallery.password')" type="password" autocomplete="current-password" :limit="72" required />
            <button type="submit" class="button primary">{{ __('gallery.login') }} <x-symbol name="arrow" /></button>
        </form>
    </section>
@endsection
