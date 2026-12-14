@props([
    'label',
    'icon',
    'route' => null,
    'activePattern' => null,
    'badge' => null,
    'method' => 'get',
])

@php
    $isActive = $activePattern !== null && request()->routeIs($activePattern);
    $baseClasses = 'group flex h-[42px] w-full items-center gap-4 rounded-xl px-3 text-left text-[17px] font-medium transition [@media(max-height:820px)]:h-[36px] [@media(max-height:820px)]:gap-3 [@media(max-height:820px)]:text-[16px]';
    $iconClasses = $isActive
        ? 'h-5 w-5 shrink-0 text-logisys-ink'
        : 'h-5 w-5 shrink-0 text-logisys-muted';
    $stateClasses = $isActive
        ? 'bg-logisys-primary-soft text-logisys-ink'
        : 'text-[#324054] hover:bg-[#FFF5F0] hover:text-logisys-ink';
@endphp

@if ($route === null)
    <span
        class="{{ $baseClasses }} text-[#324054]"
        aria-disabled="true"
        title="Segera hadir"
    >
        <x-dashboard.icon :name="$icon" class="{{ $iconClasses }}" />

        <span class="min-w-0 truncate">{{ $label }}</span>

        @if ($badge !== null)
            <span class="ml-auto flex h-5 min-w-5 items-center justify-center rounded-full bg-logisys-primary px-1.5 text-[11px] font-semibold leading-none text-white">
                {{ $badge }}
            </span>
        @endif
    </span>
@elseif ($method === 'post')
    <form method="POST" action="{{ route($route) }}">
        @csrf

        <button type="submit" class="{{ $baseClasses }} {{ $stateClasses }}">
            <x-dashboard.icon :name="$icon" class="{{ $iconClasses }}" />

            <span class="min-w-0 truncate">{{ $label }}</span>
        </button>
    </form>
@else
    <a
        href="{{ route($route) }}"
        @click="sidebarOpen = false"
        @if ($isActive) aria-current="page" @endif
        class="{{ $baseClasses }} {{ $stateClasses }}"
    >
        <x-dashboard.icon :name="$icon" class="{{ $iconClasses }}" />

        <span class="min-w-0 truncate">{{ $label }}</span>

        @if ($badge !== null)
            <span class="ml-auto flex h-5 min-w-5 items-center justify-center rounded-full bg-logisys-primary px-1.5 text-[11px] font-semibold leading-none text-white">
                {{ $badge }}
            </span>
        @endif
    </a>
@endif
