@php
    $roleStyles = [
        'Admin' => 'bg-[#BF501E]',
        'Staff Inbound' => 'bg-[#0030BF]',
        'Staff Inventory Control' => 'bg-[#009919]',
        'Staff Outbound' => 'bg-[#E69D3A]',
        'Warehouse Manager' => 'bg-[#2C3A4F]',
    ];
@endphp

<x-dashboard-layout :navigation="$navigation">
    <div class="mx-auto w-full max-w-[1440px]">
        <x-dashboard.flash />

        <x-dashboard.hero flare="admin" title="Manajemen User">
            Kelola Akun Penggunaan Sistem Dan Pembagian<br>
            Hak Akses Berdasarkan Role
        </x-dashboard.hero>

        <section class="mt-4 rounded-xl bg-white p-4 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
            <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-1 flex-col gap-3 sm:flex-row">
                    <div class="relative flex-1">
                        <x-dashboard.icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#0030BF]" />
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari nama, username, atau email..."
                            class="h-[52px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] pl-12 pr-4 text-[14px] text-[#374151] placeholder:text-[#9AA3AE] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]"
                        >
                    </div>

                    <div class="relative sm:w-[260px]">
                        <select
                            name="role"
                            onchange="this.form.submit()"
                            class="h-[52px] w-full appearance-none rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 pr-11 text-[14px] font-medium text-[#374151] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]"
                        >
                            <option value="">Status Role</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->role_id }}" @selected((string) $roleId === (string) $role->role_id)>{{ $role->role_name }}</option>
                            @endforeach
                        </select>
                        <x-dashboard.icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#374151]" />
                    </div>
                </form>

                <div x-data="{ open: {{ $errors->createUser->any() ? 'true' : 'false' }} }">
                    <button
                        type="button"
                        @click="open = true"
                        class="inline-flex h-[52px] w-full items-center justify-center gap-2 rounded-xl bg-[#0030BF] px-8 text-[15px] font-semibold text-white transition hover:bg-[#00289E] focus:outline-none focus:ring-2 focus:ring-[#0030BF] focus:ring-offset-2 lg:w-auto"
                    >
                        <span class="text-[20px] leading-none">+</span> Tambah User Baru
                    </button>

                    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                        <div class="absolute inset-0 bg-[#2C3A4F]/45" @click="open = false"></div>
                        <div class="relative w-full max-w-lg rounded-xl bg-white p-6 shadow-xl">
                            <h3 class="text-[20px] font-bold tracking-tight text-[#202224]">Tambah User Baru</h3>

                            <form method="POST" action="{{ route('admin.users.store') }}" class="mt-4 space-y-3">
                                @csrf

                                @if ($errors->createUser->any())
                                    <div class="rounded-lg border border-[#C12B2A]/30 bg-[#FBECEC] px-3 py-2 text-[12px] text-[#C12B2A]">
                                        {{ $errors->createUser->first() }}
                                    </div>
                                @endif

                                <div>
                                    <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ old('name') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                </div>

                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Username</label>
                                        <input type="text" name="username" value="{{ old('username') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Email</label>
                                        <input type="email" name="email" value="{{ old('email') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Role</label>
                                        <select name="role_id" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->role_id }}" @selected((string) old('role_id') === (string) $role->role_id)>{{ $role->role_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Password</label>
                                        <input type="password" name="password" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                    </div>
                                </div>

                                <div class="flex justify-end gap-3 pt-2">
                                    <button type="button" @click="open = false" class="rounded-xl border border-[#E7E9EB] px-5 py-2.5 text-[13px] font-semibold text-[#374151] transition hover:bg-[#F5F5F5]">Batal</button>
                                    <button type="submit" class="rounded-xl bg-[#0030BF] px-5 py-2.5 text-[13px] font-semibold text-white transition hover:bg-[#00289E]">Simpan User</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mt-4 rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
            <h2 class="text-[20px] font-bold tracking-tight text-[#202224]">Daftar Pengguna Sistem ( USERS )</h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[900px] border-separate border-spacing-0 text-left text-[13px]">
                    <thead>
                        <tr class="bg-[#B8801F] text-white">
                            <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">ID User</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Nama Lengkap</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Username</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Role ( RBAC )</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                            <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                            @php($roleName = $user->role?->role_name)
                            <tr class="text-[#374151]">
                                <td class="whitespace-nowrap px-4 py-[15px] font-medium {{ $cellBorder }}">USR-{{ str_pad((string) $user->user_id, 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $user->name }}</td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $user->username }}</td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">
                                    <span class="inline-flex rounded-[4px] px-2.5 py-1 text-[10px] font-semibold leading-none text-white shadow-sm {{ $roleStyles[$roleName] ?? 'bg-[#2C3A4F]' }}">
                                        {{ $roleName }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">
                                    <span class="inline-flex rounded-[4px] bg-[#00BF20] px-2.5 py-1 text-[10px] font-semibold leading-none text-white shadow-sm">Aktif</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">
                                    <div class="flex items-center gap-2">
                                        <button type="button" title="Segera hadir" class="inline-flex rounded-lg bg-[#DCE8FA] px-4 py-1.5 text-[11px] font-semibold text-[#3F5F8F] shadow-sm transition hover:bg-[#C9DCF7]">Edit</button>
                                        <button type="button" title="Segera hadir" class="inline-flex rounded-lg border border-[#E7E9EB] bg-[#F5F5F5] px-4 py-1.5 text-[11px] font-semibold text-[#374151] shadow-sm transition hover:bg-[#ECECEC]">Hak Akses</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-[13px] text-[#5B6472]">Belum ada data user.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5">
                {{ $users->links() }}
            </div>
        </section>
    </div>
</x-dashboard-layout>