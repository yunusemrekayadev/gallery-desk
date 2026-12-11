@props(['paginator'])

@if($paginator->hasPages())
    <nav class="pagination" aria-label="{{ __('gallery.pages') }}">
        @if($paginator->previousPageUrl())
            <a class="button secondary" href="{{ $paginator->previousPageUrl() }}"><x-symbol name="back" />{{ __('gallery.previous') }}</a>
        @endif
        <span>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if($paginator->nextPageUrl())
            <a class="button secondary" href="{{ $paginator->nextPageUrl() }}">{{ __('gallery.next') }}<x-symbol name="arrow" /></a>
        @endif
    </nav>
@endif
