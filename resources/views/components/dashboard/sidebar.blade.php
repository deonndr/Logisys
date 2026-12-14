@php
    $user = auth()->user();
    $items = $navigation['items'] ?? [];
    $footerItems = $navigation['footer'] ?? [];
    $name = $user?->name ?? 'Pengguna';
    $email = $user?->email ?? '';
    $avatarUrl = $user?->profile_photo_path
        ? \Illuminate\Support\Facades\Storage::url($user->profile_photo_path)
        : null;
    $initials = collect(explode(' ', trim($name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
        ->implode('');
@endphp

<aside
    id="dashboard-sidebar"
    x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 flex w-72 max-w-[85vw] -translate-x-full flex-col border-r border-logisys-border bg-white transition-transform duration-300 ease-out lg:translate-x-0"
    aria-label="Navigasi utama"
>
    <div class="flex items-center justify-between px-5 pt-10 [@media(max-height:820px)]:pt-5">
        <a href="{{ route('dashboard') }}" @click="sidebarOpen = false" class="inline-flex items-center">
            <img
                src="{{ asset('images/brand/logisys-logo.svg') }}"
                alt="Logisys"
                width="143"
                height="40"
                draggable="false"
                class="h-10 w-auto select-none object-contain"
            >
        </a>

        <button
            type="button"
            @click="sidebarOpen = false"
            class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-logisys-muted transition hover:bg-logisys-primary-soft hover:text-logisys-ink focus:outline-none focus:ring-2 focus:ring-logisys-primary lg:hidden"
            aria-label="Tutup menu"
        >
            <x-dashboard.icon name="x-mark" class="h-5 w-5" />
        </button>
    </div>

    <nav class="mt-5 flex-1 overflow-y-auto px-5 pb-6 [@media(max-height:820px)]:mt-3 [@media(max-height:820px)]:pb-2">
        <ul class="space-y-3.5 [@media(max-height:820px)]:space-y-2">
            @foreach ($items as $item)
                <li>
                    <x-dashboard.nav-item
                        :label="$item['label']"
                        :icon="$item['icon']"
                        :route="$item['route'] ?? null"
                        :active-pattern="$item['active'] ?? null"
                        :badge="$item['badge'] ?? null"
                    />
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="shrink-0 px-5 pb-7 [@media(max-height:820px)]:pb-4">
        <ul class="space-y-3.5 [@media(max-height:820px)]:space-y-2">
            @foreach ($footerItems as $item)
                <li>
                    <x-dashboard.nav-item
                        :label="$item['label']"
                        :icon="$item['icon']"
                        :route="$item['route'] ?? null"
                        :active-pattern="$item['active'] ?? null"
                        :badge="$item['badge'] ?? null"
                        :method="$item['method'] ?? 'get'"
                    />
                </li>
            @endforeach
        </ul>

        <a
            href="{{ route('profile.edit') }}"
            @click="sidebarOpen = false"
            class="mt-8 flex items-center gap-3 rounded-xl p-2 transition hover:bg-logisys-primary-soft/50 focus:outline-none focus:ring-2 focus:ring-logisys-primary [@media(max-height:820px)]:mt-3"
        >
            @if ($avatarUrl)
                <img
                    src="{{ $avatarUrl }}"
                    alt="{{ $name }}"
                    draggable="false"
                    class="h-11 w-11 shrink-0 rounded-xl object-cover"
                >
            @else
                <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-logisys-primary-soft text-sm font-semibold text-logisys-primary">
                    {{ $initials }}
                </span>
            @endif

            <span class="min-w-0">
                <span class="block truncate text-[15px] font-semibold leading-tight text-logisys-ink">{{ $name }}</span>
                <span class="mt-1 block truncate text-[12px] leading-none text-logisys-muted">{{ $email }}</span>
            </span>
        </a>
    </div>
</aside>
