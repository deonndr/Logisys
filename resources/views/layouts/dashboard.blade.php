<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Logisys') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-logisys-canvas font-dashboard text-logisys-ink antialiased">
        @php
            $currentUser = auth()->user();
            $userName = $currentUser?->name ?? 'Pengguna';
            $roleName = $currentUser?->role?->role_name ?? '';
            $initials = collect(explode(' ', trim($userName)))
                ->filter()
                ->take(2)
                ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
                ->implode('');
        @endphp

        <div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen">
            <div
                x-cloak
                x-show="sidebarOpen"
                x-transition.opacity
                class="fixed inset-0 z-40 bg-logisys-ink/35 lg:hidden"
                @click="sidebarOpen = false"
                aria-hidden="true"
            ></div>

            <x-dashboard.sidebar :navigation="$navigation" />

            <div class="lg:pl-80">
                <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-logisys-border bg-white px-4 lg:hidden">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-logisys-ink transition hover:bg-logisys-primary-soft focus:outline-none focus:ring-2 focus:ring-logisys-primary"
                        aria-label="Buka menu"
                        aria-controls="dashboard-sidebar"
                    >
                        <x-dashboard.icon name="bars-3" class="h-6 w-6" />
                    </button>

                    <a href="{{ route('dashboard') }}" class="inline-flex items-center">
                        <img
                            src="{{ asset('images/brand/logisys-logo.svg') }}"
                            alt="Logisys"
                            width="143"
                            height="40"
                            draggable="false"
                            class="h-8 w-auto select-none object-contain"
                        >
                    </a>
                </header>

                <header class="sticky top-0 z-30 hidden h-20 items-center justify-between gap-6 border-b border-logisys-border bg-white px-6 lg:flex lg:px-10">
                    <div class="relative w-full max-w-[600px]">
                        <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-logisys-muted">
                            <x-dashboard.icon name="search" class="h-5 w-5" />
                        </span>
                        <input
                            type="search"
                            placeholder="Cari Produk / Jasa Siswa..."
                            class="h-12 w-full rounded-full bg-logisys-canvas pl-12 pr-4 text-sm text-logisys-ink outline-none placeholder:text-logisys-muted"
                        >
                    </div>

                    <div class="flex items-center gap-5">
                        <button type="button" class="relative inline-flex h-11 w-11 items-center justify-center rounded-full bg-[#FFF5EC]" aria-label="Notifikasi">
                            <x-dashboard.icon name="bell-topbar" class="h-6 w-6" />
                            <span class="absolute right-2.5 top-2.5 h-2 w-2 rounded-full bg-[#E84E4E]"></span>
                        </button>

                        <button type="button" class="flex items-center gap-3 rounded-full py-1 pl-1 pr-2 text-left">
                            <span class="flex h-11 w-11 items-center justify-center overflow-hidden rounded-full bg-logisys-primary-soft text-sm font-semibold text-logisys-primary">
                                {{ $initials }}
                            </span>
                            <span class="hidden xl:block">
                                <span class="block text-[15px] font-semibold leading-tight text-logisys-ink">{{ $userName }}</span>
                                <span class="block text-[12px] leading-none text-logisys-muted">{{ $roleName }}</span>
                            </span>
                            <x-dashboard.icon name="chevron-down" class="h-4 w-4 text-logisys-ink" />
                        </button>
                    </div>
                </header>

                <main class="min-h-[calc(100vh-4rem)] p-4 sm:p-6 lg:min-h-screen lg:p-10">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
