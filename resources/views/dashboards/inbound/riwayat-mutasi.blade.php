@php
    $badge = [
        'IN' => 'bg-[#00BF20]',
        'OUT' => 'bg-[#0030BF]',
        'ADJUST' => 'bg-[#E69D3A]',
    ];

    $rows = [
        ['lot' => 'L-0987', 'rack' => 'A-04', 'type' => 'IN', 'qty' => '+85 Pcs', 'staff' => 'Budi ( Inbound )'],
        ['lot' => 'L-1687', 'rack' => 'B-12', 'type' => 'OUT', 'qty' => '-20 Pcs', 'staff' => 'Samsul ( Outbound )'],
        ['lot' => 'L-1687', 'rack' => 'B-12', 'type' => 'IN', 'qty' => '+85 Pcs', 'staff' => 'Budi ( Inbound )'],
        ['lot' => 'L-1687', 'rack' => 'B-12', 'type' => 'ADJUST', 'qty' => '-20 Pcs', 'staff' => 'Rasya ( Manager )'],
        ['lot' => 'L-1687', 'rack' => 'B-12', 'type' => 'ADJUST', 'qty' => '-20 Pcs', 'staff' => 'Rasya ( Manager )'],
        ['lot' => 'L-1687', 'rack' => 'B-12', 'type' => 'IN', 'qty' => '+85 Pcs', 'staff' => 'Budi ( Inbound )'],
        ['lot' => 'L-1687', 'rack' => 'B-12', 'type' => 'IN', 'qty' => '+85 Pcs', 'staff' => 'Budi ( Inbound )'],
        ['lot' => 'L-1687', 'rack' => 'B-12', 'type' => 'OUT', 'qty' => '-20 Pcs', 'staff' => 'Samsul ( Outbound )'],
        ['lot' => 'L-1009', 'rack' => 'A-02', 'type' => 'IN', 'qty' => '+85 Pcs', 'staff' => 'Budi ( Inbound )'],
    ];
@endphp

<x-dashboard-layout :navigation="$navigation">
    <div class="mx-auto w-full max-w-[1440px]">
        <x-dashboard.hero title="Riwayat Mutasi Masuk">
            Rekaman Otomatis Mutasi Barang Masuk ( STOCK_MOVEMENTS )<br>
            Setelah Transaksi PO Berstatus Received
        </x-dashboard.hero>

        <section class="mt-4 rounded-xl bg-white p-4 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
            <form class="flex flex-col gap-3 lg:flex-row lg:items-center" onsubmit="return false">
                <div class="relative flex-1">
                    <x-dashboard.icon name="search" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#0030BF]" />
                    <input
                        type="text"
                        placeholder="Cari No. PO atau Nama Supplier..."
                        class="h-[52px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] pl-12 pr-4 text-[14px] text-[#374151] placeholder:text-[#9AA3AE] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]"
                    >
                </div>

                <div class="relative lg:w-[320px]">
                    <x-dashboard.icon name="calendar" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#374151]" />
                    <input
                        type="text"
                        value="01 Sep 2026 – 15 sep 2026"
                        class="h-[52px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] pl-12 pr-4 text-[14px] font-medium text-[#374151] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]"
                    >
                </div>

                <button
                    type="submit"
                    class="h-[52px] rounded-xl bg-[#0030BF] px-8 text-[15px] font-semibold text-white transition hover:bg-[#00289E] focus:outline-none focus:ring-2 focus:ring-[#0030BF] focus:ring-offset-2"
                >
                    Filter
                </button>
            </form>
        </section>

        <section class="mt-4 rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
            <h2 class="text-[20px] font-bold tracking-tight text-[#202224]">Daftar Seluruh Purchase Order</h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[1040px] border-separate border-spacing-0 text-left text-[13px]">
                    <thead>
                        <tr class="bg-[#BF501E] text-white">
                            <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">Waktu</th>
                            <th scope="col" class="px-4 py-3 font-semibold">No Referensi</th>
                            <th scope="col" class="px-4 py-3 font-semibold">SKU &amp; Nama Barang</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Nomor Lot</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Lokasi Rak</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Jenis Mutasi</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Perubahan Qty</th>
                            <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                            @php($positive = str_starts_with($row['qty'], '+'))
                            <tr class="text-[#374151]">
                                <td class="whitespace-nowrap px-4 py-[13px] leading-tight {{ $cellBorder }}">
                                    <span class="block">15 Sep 2026</span>
                                    <span class="block">14:20</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">PO-0291</td>
                                <td class="px-4 py-[13px] leading-tight {{ $cellBorder }}">
                                    <span class="block">SKU-045 - Minyak</span>
                                    <span class="block">Goreng 2L</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $row['lot'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $row['rack'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">
                                    <span class="inline-flex rounded-[4px] px-2.5 py-1 text-[10px] font-semibold leading-none text-white shadow-sm {{ $badge[$row['type']] }}">{{ $row['type'] }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-[13px] font-medium {{ $positive ? 'text-[#00BF20]' : 'text-[#C12B2A]' }} {{ $cellBorder }}">{{ $row['qty'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $row['staff'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-5 flex flex-col items-center justify-between gap-4 sm:flex-row">
                <p class="text-[13px] text-[#5B6472]">Menampilkan <span class="font-semibold text-[#202224]">10</span> dari 100 data</p>

                <nav class="flex items-center gap-2" aria-label="Navigasi halaman">
                    <span class="px-2 text-[13px] font-medium text-[#9AA3AE]">Prev</span>
                    <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#BF501E] text-[13px] font-semibold text-white" aria-current="page">1</button>
                    <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#E7E9EB] text-[13px] font-medium text-[#374151] transition hover:bg-[#F5F5F5]">2</button>
                    <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#E7E9EB] text-[13px] font-medium text-[#374151] transition hover:bg-[#F5F5F5]">3</button>
                    <span class="px-1 text-[13px] text-[#9AA3AE]">...</span>
                    <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#E7E9EB] text-[13px] font-medium text-[#374151] transition hover:bg-[#F5F5F5]">10</button>
                    <button type="button" class="px-2 text-[13px] font-semibold text-[#202224]">Next</button>
                </nav>
            </div>
        </section>
    </div>
</x-dashboard-layout>
