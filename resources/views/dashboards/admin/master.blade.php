<x-dashboard-layout :navigation="$navigation">
    <div class="mx-auto w-full max-w-[1440px]">
        <x-dashboard.flash />

        <x-dashboard.hero flare="admin" title="Master Barang & Rak">
            Pengelolaan Katalog Produk ( PRODUCT ), Batas Stok Aman<br>
            Dan Lokasi Rak Gudang ( LOCATIONS )
        </x-dashboard.hero>

        <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-[minmax(0,1fr)_360px]">
            <section class="rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
                <h2 class="text-[20px] font-bold tracking-tight text-[#202224]">Master Data Barang ( PRODUCTS )</h2>

                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <form method="GET" action="{{ route('admin.master.index') }}" class="relative flex-1">
                        <x-dashboard.icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#0030BF]" />
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari SKU Atau Nama Barang..."
                            class="h-[52px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] pl-12 pr-4 text-[14px] text-[#374151] placeholder:text-[#9AA3AE] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]"
                        >
                    </form>

                    <div x-data="{ open: {{ $errors->createProduct->any() ? 'true' : 'false' }} }">
                        <button
                            type="button"
                            @click="open = true"
                            class="inline-flex h-[52px] w-full items-center justify-center gap-2 rounded-xl bg-[#0030BF] px-6 text-[15px] font-semibold text-white transition hover:bg-[#00289E] focus:outline-none focus:ring-2 focus:ring-[#0030BF] focus:ring-offset-2 sm:w-auto"
                        >
                            <span class="text-[20px] leading-none">+</span> Tambah SKU
                        </button>

                        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                            <div class="absolute inset-0 bg-[#2C3A4F]/45" @click="open = false"></div>
                            <div class="relative w-full max-w-lg rounded-xl bg-white p-6 shadow-xl">
                                <h3 class="text-[20px] font-bold tracking-tight text-[#202224]">Tambah SKU</h3>

                                <form method="POST" action="{{ route('admin.products.store') }}" class="mt-4 space-y-3">
                                    @csrf

                                    @if ($errors->createProduct->any())
                                        <div class="rounded-lg border border-[#C12B2A]/30 bg-[#FBECEC] px-3 py-2 text-[12px] text-[#C12B2A]">{{ $errors->createProduct->first() }}</div>
                                    @endif

                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <div>
                                            <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">SKU</label>
                                            <input type="text" name="sku" value="{{ old('sku') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                        </div>
                                        <div>
                                            <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Kategori</label>
                                            <select name="category_id" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->category_id }}" @selected((string) old('category_id') === (string) $category->category_id)>{{ $category->category_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Nama Barang</label>
                                        <input type="text" name="product_name" value="{{ old('product_name') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                    </div>

                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                        <div>
                                            <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">UOM</label>
                                            <input type="text" name="uom" value="{{ old('uom') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                        </div>
                                        <div>
                                            <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Safety Stok</label>
                                            <input type="number" name="safety_stock" value="{{ old('safety_stock', 0) }}" min="0" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                        </div>
                                    </div>

                                    <div class="flex justify-end gap-3 pt-2">
                                        <button type="button" @click="open = false" class="rounded-xl border border-[#E7E9EB] px-5 py-2.5 text-[13px] font-semibold text-[#374151] transition hover:bg-[#F5F5F5]">Batal</button>
                                        <button type="submit" class="rounded-xl bg-[#0030BF] px-5 py-2.5 text-[13px] font-semibold text-white transition hover:bg-[#00289E]">Simpan SKU</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[540px] border-separate border-spacing-0 text-left text-[13px]">
                        <thead>
                            <tr class="bg-[#B8801F] text-white">
                                <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">SKU</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Nama Barang</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Kategori</th>
                                <th scope="col" class="px-4 py-3 font-semibold">UOM</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Safety Stok</th>
                                <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                                <tr class="text-[#374151]">
                                    <td class="whitespace-nowrap px-4 py-[15px] font-medium {{ $cellBorder }}">{{ $product->sku }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $product->product_name }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $product->category?->category_name }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $product->uom }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $product->safety_stock }} {{ $product->uom }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">
                                        <button type="button" title="Segera hadir" class="inline-flex rounded-lg bg-[#DCE8FA] px-4 py-1.5 text-[11px] font-semibold text-[#3F5F8F] shadow-sm transition hover:bg-[#C9DCF7]">Edit</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-[13px] text-[#5B6472]">Belum ada data produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">{{ $products->links() }}</div>
            </section>

            <section class="rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
                <h2 class="text-[20px] font-bold tracking-tight text-[#202224]">Lokasi Rak</h2>

                <div x-data="{ open: {{ $errors->createLocation->any() ? 'true' : 'false' }} }" class="mt-4">
                    <button
                        type="button"
                        @click="open = true"
                        class="inline-flex h-[52px] w-full items-center justify-center gap-2 rounded-xl bg-[#0030BF] px-6 text-[15px] font-semibold text-white transition hover:bg-[#00289E] focus:outline-none focus:ring-2 focus:ring-[#0030BF] focus:ring-offset-2"
                    >
                        <span class="text-[20px] leading-none">+</span> Tambah Rak
                    </button>

                    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                        <div class="absolute inset-0 bg-[#2C3A4F]/45" @click="open = false"></div>
                        <div class="relative w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                            <h3 class="text-[20px] font-bold tracking-tight text-[#202224]">Tambah Rak</h3>

                            <form method="POST" action="{{ route('admin.locations.store') }}" class="mt-4 space-y-3">
                                @csrf

                                @if ($errors->createLocation->any())
                                    <div class="rounded-lg border border-[#C12B2A]/30 bg-[#FBECEC] px-3 py-2 text-[12px] text-[#C12B2A]">{{ $errors->createLocation->first() }}</div>
                                @endif

                                <div>
                                    <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Bin Code</label>
                                    <input type="text" name="bin_code" value="{{ old('bin_code') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                </div>

                                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Zona</label>
                                        <input type="text" name="zone" value="{{ old('zone') }}" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                    </div>
                                    <div>
                                        <label class="mb-1 block text-[12px] font-semibold text-[#5B6472]">Maks. Kapasitas</label>
                                        <input type="number" name="max_capacity" value="{{ old('max_capacity', 0) }}" min="0" required class="h-[46px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                    </div>
                                </div>

                                <div class="flex justify-end gap-3 pt-2">
                                    <button type="button" @click="open = false" class="rounded-xl border border-[#E7E9EB] px-5 py-2.5 text-[13px] font-semibold text-[#374151] transition hover:bg-[#F5F5F5]">Batal</button>
                                    <button type="submit" class="rounded-xl bg-[#0030BF] px-5 py-2.5 text-[13px] font-semibold text-white transition hover:bg-[#00289E]">Simpan Rak</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[320px] border-separate border-spacing-0 text-left text-[13px]">
                        <thead>
                            <tr class="bg-[#B8801F] text-white">
                                <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">Bin Code</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Zona</th>
                                <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Maksimal Kapasitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($locations as $location)
                                @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                                <tr class="text-[#374151]">
                                    <td class="whitespace-nowrap px-4 py-[15px] font-medium {{ $cellBorder }}">{{ $location->bin_code }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">Zona {{ $location->zone }}</td>
                                    <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $location->max_capacity }} Pcs</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-center text-[13px] text-[#5B6472]">Belum ada data rak.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">{{ $locations->links() }}</div>
            </section>
        </div>
    </div>
</x-dashboard-layout>