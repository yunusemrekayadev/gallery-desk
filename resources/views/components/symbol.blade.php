@props(['name'])

<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.55" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
@switch($name)
    @case('arch')
        <path d="M4 4h16v16H4zM8 17v-5a4 4 0 0 1 8 0v5z" />
        @break
    @case('arrow')
        <path d="M4 12h15m-5-5 5 5-5 5" />
        @break
    @case('back')
        <path d="M20 12H5m5 5-5-5 5-5" />
        @break
    @case('calendar')
        <path d="M4 6h16v14H4zM8 4v4m8-4v4M4 10h16" />
        @break
    @case('pin')
        <path d="M19 10c0 4-7 10-7 10S5 14 5 10a7 7 0 1 1 14 0Z" /><circle cx="12" cy="10" r="2" />
        @break
    @case('plus')
        <path d="M12 5v14M5 12h14" />
        @break
    @case('check')
        <path d="m5 12 4 4L19 6" />
        @break
    @case('print')
        <path d="M7 8V3h10v5M7 16H4V8h16v8h-3m-10-3h10v8H7zM17 11h.01" />
        @break
    @case('image')
        <rect x="3" y="4" width="18" height="16" rx="2" /><circle cx="9" cy="9" r="2" /><path d="m3 17 5-4 3 2 5-5 5 4" />
        @break
    @case('edit')
        <path d="m5 16-1 4 4-1L19 8l-3-3L5 16Zm9-9 3 3" />
        @break
    @case('layers')
        <path d="m3 8 9-5 9 5-9 5-9-5Zm0 4 9 5 9-5M3 16l9 5 9-5" />
        @break
    @case('sun')
        <circle cx="12" cy="12" r="4" /><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
        @break
    @case('moon')
        <path d="M20.5 14.1A8.5 8.5 0 1 1 9.9 3.5a6.6 6.6 0 0 0 10.6 10.6Z" />
        @break
@endswitch
</svg>
