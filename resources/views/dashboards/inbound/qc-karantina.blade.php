@php
    $rows = [
        ['sku' => 'SKU-001', 'name' => 'Minyak Goreng 2L', 'qty' => '60 Pcs', 'lot' => 'L-1120', 'expiry' => '15 Mei 2027', 'pass' => true],
        ['sku' => 'SKU-002', 'name' => 'Biskuit Coklat', 'qty' => '60 Pcs', 'lot' => 'L-1120', 'expiry' => '15 Mei 2027', 'pass' => false],
        ['sku' => 'SKU-002', 'name' => 'Biskuit Coklat', 'qty' => '60 Pcs', 'lot' => 'L-1120', 'expiry' => '15 Mei 2027', 'pass' => true],
        ['sku' => 'SKU-002', 'name' => 'Biskuit Coklat', 'qty' => '60 Pcs', 'lot' => 'L-1120', 'expiry' => '15 Mei 2027', 'pass' => false],
        ['sku' => 'SKU-002', 'name' => 'Biskuit Coklat', 'qty' => '60 Pcs', 'lot' => 'L-1120', 'expiry' => '15 Mei 2027', 'pass' => false],
        ['sku' => 'SKU-002', 'name' => 'Biskuit Coklat', 'qty' => '60 Pcs', 'lot' => 'L-1120', 'expiry' => '15 Mei 2027', 'pass' => true],
        ['sku' => 'SKU-002', 'name' => 'Biskuit Coklat', 'qty' => '60 Pcs', 'lot' => 'L-1120', 'expiry' => '15 Mei 2027', 'pass' => true],
        ['sku' => 'SKU-002', 'name' => 'Biskuit Coklat', 'qty' => '60 Pcs', 'lot' => 'L-1120', 'expiry' => '15 Mei 2027', 'pass' => true],
        ['sku' => 'SKU-003', 'name' => 'Mie Instan 1 Kerdus', 'qty' => '60 Pcs', 'lot' => 'L-1120', 'expiry' => '15 Mei 2027', 'pass' => true],
    ];
@endphp

<x-dashboard-layout :navigation="$navigation">
    <div class="mx-auto w-full max-w-[1440px]">
        <x-dashboard.hero title="Inspeksi QC & Karantina">
            Pengecekan Fisik Kedatangan PO, Input Nomor Lot & Expiry Date<br>
            Serta Isolasi Barang Rusak ( RMA )
        </x-dashboard.hero>

        <section class="mt-4 grid grid-cols-1 divide-y divide-[#E7E9EB] rounded-xl bg-white px-2 py-3 shadow-[0_8px_24px_rgba(44,58,79,0.05)] sm:grid-cols-3 sm:divide-x sm:divide-y-0">
            <div class="px-6 py-3">
                <p class="text-[14px] text-[#5B6472]">No. PO:</p>
                <p class="mt-2 text-[26px] font-bold tracking-tight text-[#202224]">PO-0295</p>
            </div>

            <div class="px-6 py-3">
                <p class="text-[14px] text-[#5B6472]">Supplier:</p>
                <p class="mt-2 text-[26px] font-bold tracking-tight text-[#202224]">PT Sumber Pangan</p>
            </div>

            <div class="px-6 py-3">
                <p class="text-[14px] text-[#5B6472]">Status PO:</p>
                <span class="mt-2 inline-flex rounded-lg bg-[#E69D3A] px-5 py-2 text-[16px] font-semibold text-white shadow-sm">Pending</span>
            </div>
        </section>

        <section class="mt-4 rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
            <h2 class="text-[20px] font-bold tracking-tight text-[#202224]">Lembar pemeriksaan Kualitas ( QC ) - PO-0295</h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[980px] border-separate border-spacing-0 text-left text-[13px]">
                    <thead>
                        <tr class="bg-[#BF501E] text-white">
                            <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">SKU</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Nama Barang</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Qty PO</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Input No. Lot</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Input Tgl Kadaluwarsa</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                            <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                            <tr class="text-[#374151]">
                                <td class="whitespace-nowrap px-4 py-[13px] font-medium {{ $cellBorder }}">{{ $row['sku'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $row['name'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $row['qty'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">
                                    <input
                                        type="text"
                                        value="{{ $row['lot'] }}"
                                        class="h-10 w-[120px] rounded-lg border border-[#E7E9EB] bg-white px-3 text-[13px] text-[#374151] focus:border-[#0030BF] focus:outline-none focus:ring-1 focus:ring-[#0030BF]"
                                    >
                                </td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">
                                    <input
                                        type="text"
                                        value="{{ $row['expiry'] }}"
                                        class="h-10 w-[170px] rounded-lg border border-[#E7E9EB] bg-white px-3 text-[13px] text-[#374151] focus:border-[#0030BF] focus:outline-none focus:ring-1 focus:ring-[#0030BF]"
                                    >
                                </td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">
                                    @if ($row['pass'])
                                        <span class="inline-flex rounded-[4px] bg-[#00BF20] px-2.5 py-1 text-[10px] font-semibold leading-none text-white shadow-sm">Lolos QC / Lolos</span>
                                    @else
                                        <span class="inline-flex rounded-[4px] bg-[#C12B2A] px-2.5 py-1 text-[10px] font-semibold leading-none text-white shadow-sm">Kemasan Rusak</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">
                                    @if ($row['pass'])
                                        <button type="button" class="inline-flex rounded-lg border border-[#E7E9EB] bg-[#F5F5F5] px-4 py-2 text-[11px] font-semibold text-[#374151] shadow-sm transition hover:bg-[#ECECEC] focus:outline-none focus:ring-2 focus:ring-[#0030BF]">
                                            Siap Putaway
                                        </button>
                                    @else
                                        <button type="button" class="inline-flex rounded-lg border border-[#C12B2A] bg-white px-4 py-2 text-[11px] font-semibold text-[#C12B2A] shadow-sm transition hover:bg-[#FDECEC] focus:outline-none focus:ring-2 focus:ring-[#C12B2A]">
                                            Karantina / RMA
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-5 flex justify-end">
                <button
                    type="button"
                    class="rounded-lg bg-[#0030BF] px-8 py-3.5 text-[15px] font-semibold text-white shadow-sm transition hover:bg-[#00289E] focus:outline-none focus:ring-2 focus:ring-[#0030BF] focus:ring-offset-2"
                >
                    Simpan Hasil QC &amp; Lanjut Putaway
                </button>
            </div>
        </section>
    </div>
</x-dashboard-layout>
