<x-dashboard-layout :navigation="$navigation">
    <div class="mx-auto w-full max-w-[1440px]">
        <x-dashboard.flash />

        <x-dashboard.hero flare="admin" title="Master Supplier & Customer">
            Kelola Data Pemasok Barang Masuk ( SUPPLIERS ) Dan Pelanggan<br>
            Tujuan Pengiriman ( CUSTOMERS )
        </x-dashboard.hero>

        <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <section class="rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
                <h2 class="text-[20px] font-bold tracking-tight text-[#202224]">Master Supplier ( SUPPLIERS )</h2>

                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <form method="GET" action="{{ route('admin.partners.index') }}" class="relative flex-1">
                        <input type="hidden" name="customer_q" value="{{ $customerSearch }}">
                        <x-dashboard.icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#0030BF]" />
                        <input
                            type="text"
                            name="supplier_q"
                            value="{{ $supplierSearch }}"
                            placeholder="Cari Supplier..."
                            class="h-[52px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] pl-12 pr-4 text-[14px] text-[#374151] placeholder:text-[#9AA3AE] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]"
                        >
                    </form>

                    <div x-data="{ open: {{ $errors->createSupplier->any() ? 'true' : 'false' }} }">
                        <button
                            type="button"
                            @click="open = true"
                            class="inline-flex h-[52px] w-full items-center justify-center gap-2 rounded-xl bg-[#0030BF] px-6 text-[15px] font-semibold text-white transition hover:bg-[#00289E] focus:outline-none focus:ring-2 focus:ring-[#0030BF] focus:ring-offset-2 sm:w-auto"
                        >
                            <span class="text-[20px] leading-none">+</span> Tambah Supplier
                        </button>

                        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                            <div class="absolute inset-0 bg-[#2C3A4F]/45" @click="open = false"></div>
                            <div class="relative w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                                <h3 class="text-[20px] font-bold tracking-tight text-[#202224]">Tambah Supplier</h3>

                                <form method="POST" action="{{ route('admin.suppliers.store') }}" class="mt-4 space-y-3">
                                    @csrf

                                    @if ($errors->createSupplier->any())
                                        <div class="rounded-lg border border-[#C12B2A]/30 bg-[#FBECEC] px-3 py-2 text-[12px] text-[#C12B2A]">{{ $errors->createSupplier->first() }}</div>
                                    @endif

                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Nama Supplier</label>
                                        <input type="text" name="supplier_name" value="{{ old('supplier_name') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Kontak</label>
                                        <input type="text" name="contact" value="{{ old('contact') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Alamat</label>
                                        <input type="text" name="address" value="{{ old('address') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                    </div>

                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="open = false" class="rounded-xl border border-[#E7E9EB] px-5 py-2.5 text-[13px] font-semibold text-[#374151] transition hover:bg-[#F5F5F5]">Batal</button>
                                        <button type="submit" class="rounded-xl bg-[#0030BF] px-5 py-2.5 text-[13px] font-semibold text-white transition hover:bg-[#00289E]">Simpan Supplier</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[420px] border-separate border-spacing-0 text-left text-[13px]">
                        <thead>
                            <tr class="bg-[#B8801F] text-white">
                                <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">ID</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Supplier</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Kontak</th>
                                <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($suppliers as $supplier)
                                @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                                <tr class="text-[#374151]">
                                    <td class="whitespace-nowrap px-4 py-[15px] font-medium {{ $cellBorder }}">SUP-{{ str_pad((string) $supplier->supplier_id, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $supplier->supplier_name }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $supplier->contact }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">
                                        <button type="button" title="Segera hadir" class="inline-flex rounded-lg bg-[#DCE8FA] px-4 py-1.5 text-[11px] font-semibold text-[#3F5F8F] shadow-sm transition hover:bg-[#C9DCF7]">Edit</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-[13px] text-[#5B6472]">Belum ada data supplier.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">{{ $suppliers->links() }}</div>
            </section>

            <section class="rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
                <h2 class="text-[20px] font-bold tracking-tight text-[#202224]">Master Customer ( CUSTOMERS )</h2>

                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <form method="GET" action="{{ route('admin.partners.index') }}" class="relative flex-1">
                        <input type="hidden" name="supplier_q" value="{{ $supplierSearch }}">
                        <x-dashboard.icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#0030BF]" />
                        <input
                            type="text"
                            name="customer_q"
                            value="{{ $customerSearch }}"
                            placeholder="Cari Customer..."
                            class="h-[52px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] pl-12 pr-4 text-[14px] text-[#374151] placeholder:text-[#9AA3AE] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]"
                        >
                    </form>

                    <div x-data="{ open: {{ $errors->createCustomer->any() ? 'true' : 'false' }} }">
                        <button
                            type="button"
                            @click="open = true"
                            class="inline-flex h-[52px] w-full items-center justify-center gap-2 rounded-xl bg-[#0030BF] px-6 text-[15px] font-semibold text-white transition hover:bg-[#00289E] focus:outline-none focus:ring-2 focus:ring-[#0030BF] focus:ring-offset-2 sm:w-auto"
                        >
                            <span class="text-[20px] leading-none">+</span> Tambah Customer
                        </button>

                        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                            <div class="absolute inset-0 bg-[#2C3A4F]/45" @click="open = false"></div>
                            <div class="relative w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                                <h3 class="text-[20px] font-bold tracking-tight text-[#202224]">Tambah Customer</h3>

                                <form method="POST" action="{{ route('admin.customers.store') }}" class="mt-4 space-y-3">
                                    @csrf

                                    @if ($errors->createCustomer->any())
                                        <div class="rounded-lg border border-[#C12B2A]/30 bg-[#FBECEC] px-3 py-2 text-[12px] text-[#C12B2A]">{{ $errors->createCustomer->first() }}</div>
                                    @endif

                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Nama Customer</label>
                                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Kontak</label>
                                        <input type="text" name="contact" value="{{ old('contact') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Alamat</label>
                                        <input type="text" name="address" value="{{ old('address') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                    </div>

                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="open = false" class="rounded-xl border border-[#E7E9EB] px-5 py-2.5 text-[13px] font-semibold text-[#374151] transition hover:bg-[#F5F5F5]">Batal</button>
                                        <button type="submit" class="rounded-xl bg-[#0030BF] px-5 py-2.5 text-[13px] font-semibold text-white transition hover:bg-[#00289E]">Simpan Customer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[420px] border-separate border-spacing-0 text-left text-[13px]">
                        <thead>
                            <tr class="bg-[#B8801F] text-white">
                                <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">ID</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Customer</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Kontak</th>
                                <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($customers as $customer)
                                @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                                <tr class="text-[#374151]">
                                    <td class="whitespace-nowrap px-4 py-[15px] font-medium {{ $cellBorder }}">CUST-{{ str_pad((string) $customer->customer_id, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $customer->customer_name }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $customer->contact }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">
                                        <button type="button" title="Segera hadir" class="inline-flex rounded-lg bg-[#DCE8FA] px-4 py-1.5 text-[11px] font-semibold text-[#3F5F8F] shadow-sm transition hover:bg-[#C9DCF7]">Edit</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-[13px] text-[#5B6472]">Belum ada data customer.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">{{ $customers->links() }}</div>
            </section>
        </div>
    </div>
</x-dashboard-layout>