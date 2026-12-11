@props(['exhibition'])

<div class="exhibition-meta">
    <span><x-symbol name="calendar" />
        <span><time datetime="{{ $exhibition->starts_on->toDateString() }}">{{ $exhibition->starts_on->locale(app()->getLocale())->isoFormat('D MMM YYYY') }}</time>
        <span aria-hidden="true"> — </span>
        <time datetime="{{ $exhibition->ends_on->toDateString() }}">{{ $exhibition->ends_on->locale(app()->getLocale())->isoFormat('D MMM YYYY') }}</time></span>
    </span>
    <span><x-symbol name="pin" />{{ $exhibition->localized('venue') }}</span>
</div>
