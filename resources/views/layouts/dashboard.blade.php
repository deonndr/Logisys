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

            <div class="lg:pl-72">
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

                @php
                    $topbarUser = auth()->user();
                    $topbarName = $topbarUser?->name ?? 'Pengguna';
                    $topbarRole = $topbarUser?->role?->role_name ?? '';
                    $topbarAvatar = $topbarUser?->profile_photo_path
                        ? \Illuminate\Support\Facades\Storage::url($topbarUser->profile_photo_path)
                        : null;
                    $topbarInitials = collect(explode(' ', trim($topbarName)))
                        ->filter()
                        ->take(2)
                        ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
                        ->implode('');
                @endphp

                <div class="flex items-center justify-end gap-5 px-10 pt-8 lg:hidden">
                    <button
                        type="button"
                        class="relative inline-flex h-12 w-12 items-center justify-center rounded-xl bg-[#FFF6EC] transition hover:bg-[#FDECD9] focus:outline-none focus:ring-2 focus:ring-[#FFA412]"
                        aria-label="Notifikasi"
                    >
                        <x-dashboard.icon name="bell-topbar" class="h-6 w-6" />
                        <span class="absolute right-3 top-3 h-2 w-2 rounded-full bg-logisys-primary ring-2 ring-[#FFF6EC]"></span>
                    </button>

                    <a
                        href="{{ route('profile.edit') }}"
                        class="flex items-center gap-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-logisys-primary"
                    >
                        @if ($topbarAvatar)
                            <img
                                src="{{ $topbarAvatar }}"
                                alt="{{ $topbarName }}"
                                draggable="false"
                                class="h-11 w-11 shrink-0 rounded-xl object-cover"
                            >
                        @else
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-logisys-primary-soft text-sm font-semibold text-logisys-primary">
                                {{ $topbarInitials }}
                            </span>
                        @endif

                        <span class="leading-tight">
                            <span class="block text-[15px] font-semibold text-logisys-ink">{{ $topbarName }}</span>
                            <span class="mt-1 block text-[12px] text-logisys-muted">{{ $topbarRole }}</span>
                        </span>
                    </a>
                </div>

                <main class="min-h-[calc(100vh-4rem)] p-4 sm:p-6 lg:min-h-screen lg:px-10 lg:pb-10 lg:pt-6">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
