@props(['name'])

@php
    $role = auth()->user()?->role?->role_name;
    $folder = $role ? data_get(config('dashboard.icon_directories'), $role) : null;
    $relative = $folder ? "images/icons/page/{$folder}/{$name}.svg" : "images/icons/page/admin/{$name}.svg";
    if (! file_exists(public_path($relative))) {
        $relative = "images/icons/page/admin/{$name}.svg";
    }
    $hasAsset = file_exists(public_path($relative));
@endphp

@if ($hasAsset)
    <img
        src="{{ asset($relative) }}"
        alt=""
        draggable="false"
        {{ $attributes->except(['fill', 'stroke', 'stroke-width', 'stroke-linecap', 'stroke-linejoin'])->merge(['class' => 'h-6 w-6', 'aria-hidden' => 'true']) }}
    >
@else
<svg
    {{ $attributes->merge([
        'class' => 'h-6 w-6',
        'fill' => 'none',
        'stroke' => 'currentColor',
        'stroke-width' => '1.8',
        'stroke-linecap' => 'round',
        'stroke-linejoin' => 'round',
        'aria-hidden' => 'true',
    ]) }}
    viewBox="0 0 24 24"
>
    @switch($name)
        @case('bars-3')
            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            @break

        @case('x-mark')
            <path d="M6 18 18 6M6 6l12 12" />
            @break

        @case('cube')
            <path d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
            @break

        @case('clock')
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7.5V12l3 1.5" />
            @break

        @case('shield-lock')
            <path d="M12 3 4.5 5.75v5.25c0 3.79 2.49 7.14 6.63 8.83" />
            <path d="M12 3l7.5 2.75v5.25c0 .87-.12 1.71-.34 2.5" />
            <path d="M16.4 14.2v-1.15a1.85 1.85 0 0 1 3.7 0v1.15" />
            <rect x="14.8" y="14.3" width="6.8" height="4.9" rx="1.35" fill="currentColor" stroke="none" />
            @break

        @case('sync')
            <path d="M8.3 4.2C12.5 3.2 17.3 5.7 19.1 10.9" />
            <path d="M14.7 19.9C10.6 20.2 6.8 17.9 5.4 13.5" />
            <path d="M14.9 10.6 21.6 12.8 17.1 16.1Z" fill="currentColor" stroke="none" />
            <path d="M2 12.9 8.9 13 4.8 8.3Z" fill="currentColor" stroke="none" />
            @break

        @case('pencil')
            <path transform="rotate(-45 12 12)" fill-rule="evenodd" d="M4.4 8h15.2a4 4 0 0 1 0 8H4.4a4 4 0 0 1 0-8ZM6.5 11.3h8.9a.7.7 0 0 1 0 1.4H6.5a.7.7 0 0 1 0-1.4Z" fill="currentColor" stroke="none" />
            @break

        @case('message-square')
            <path d="M5.5 4.5h13a2 2 0 0 1 2 2v8.5a2 2 0 0 1-2 2h-3.2L12 20.4 8.7 17H5.5a2 2 0 0 1-2-2V6.5a2 2 0 0 1 2-2Z" />
            @break

        @case('bell')
            <rect x="10.6" y="3.2" width="2.8" height="2.2" rx="1" fill="currentColor" stroke="none" />
            <path d="M5 15c1.4-.9 2-3.4 2-5.6C7 6 9.2 4 12 4s5 2 5 5.4c0 2.2.6 4.7 2 5.6" />
            <rect x="3.5" y="14.8" width="17" height="3.2" rx="1.6" />
            <circle cx="12" cy="19.1" r="1.15" />
            @break

        @case('settings')
            <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.38a2 2 0 0 0-.73-2.73l-.15-.1a2 2 0 0 1-1-1.72v-.51a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z" />
            <circle cx="12" cy="12" r="3" />
            @break

        @case('arrow-right-circle')
            <circle cx="12" cy="12" r="9" />
            <path d="M5.8 12h12.7m0 0-3.8-3.8m3.8 3.8-3.8 3.8" />
            @break
    @endswitch
</svg>
@endif
