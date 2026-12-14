@php
    $orders = [
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'contact' => '0895-3356-02434', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Received'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Panganan', 'contact' => '0895-3356-02434', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Pending'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'contact' => '0895-3356-02434', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Received'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'contact' => '0895-3356-02434', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Pending'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'contact' => '0895-3356-02434', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Pending'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'contact' => '0895-3356-02434', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Received'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'contact' => '0895-3356-02434', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Received'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'contact' => '0895-3356-02434', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Received'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'contact' => '0895-3356-02434', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Received'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'contact' => '0895-3356-02434', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Pending'],
    ];
@endphp

<x-dashboard-layout :navigation="$navigation">
    <div class="mx-auto w-full max-w-[1440px]">
        <x-dashboard.hero title="Daftar Purchase Order ( PO )">
            Pencarian Dan Verifikasi Kedatangan Barang Dari Supplier<br>
            ( Status: Pending / Received )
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
                    <select class="h-[52px] w-full appearance-none rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 pr-11 text-[14px] font-medium text-[#374151] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                        <option>Status PO ( Semua Status )</option>
                        <option>Pending</option>
                        <option>Received</option>
                    </select>
                    <x-dashboard.icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#374151]" />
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
                <table class="w-full min-w-[900px] border-separate border-spacing-0 text-left text-[13px]">
                    <thead>
                        <tr class="bg-[#BF501E] text-white">
                            <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">No. PO</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Supplier</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Kontak</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Tanggal Order</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Total Item</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                            <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $row)
                            @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                            @php($isReceived = $row['status'] === 'Received')
                            <tr class="text-[#374151]">
                                <td class="whitespace-nowrap px-4 py-[15px] font-medium {{ $cellBorder }}">{{ $row['po'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $row['supplier'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $row['contact'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $row['date'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $row['items'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">
                                    <span class="inline-flex rounded-[4px] px-2.5 py-1 text-[10px] font-semibold leading-none text-white shadow-sm {{ $isReceived ? 'bg-[#00BF20]' : 'bg-[#E69D3A]' }}">
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">
                                    @if ($isReceived)
                                        <button
                                            type="button"
                                            class="inline-flex rounded-lg border border-[#E7E9EB] bg-[#F5F5F5] px-5 py-2 text-[11px] font-semibold text-[#374151] shadow-sm transition hover:bg-[#ECECEC] focus:outline-none focus:ring-2 focus:ring-[#0030BF]"
                                        >
                                            Detail
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            class="inline-flex rounded-lg bg-[#DBE7F9] px-4 py-2 text-[11px] font-semibold text-[#1D3A8A] shadow-sm transition hover:bg-[#C9DCF7] focus:outline-none focus:ring-2 focus:ring-[#0030BF]"
                                        >
                                            Mulai Inspeksi QC
                                        </button>
                                    @endif
                                </td>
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
