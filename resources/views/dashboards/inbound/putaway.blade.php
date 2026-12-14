@php
    $rows = [
        ['name' => 'SKU-045 - Minyak Goreng 2L', 'lot' => 'L-0987', 'expiry' => '15 Mei 2027', 'qty' => '60 Pcs'],
        ['name' => 'SKU-045 - Minyak Goreng 2L', 'lot' => 'L-1687', 'expiry' => '15 Mei 2027', 'qty' => '179 Pcs'],
        ['name' => 'SKU-045 - Minyak Goreng 2L', 'lot' => 'L-1687', 'expiry' => '15 Mei 2027', 'qty' => '179 Pcs'],
        ['name' => 'SKU-045 - Minyak Goreng 2L', 'lot' => 'L-1687', 'expiry' => '15 Mei 2027', 'qty' => '179 Pcs'],
        ['name' => 'SKU-045 - Minyak Goreng 2L', 'lot' => 'L-1687', 'expiry' => '15 Mei 2027', 'qty' => '179 Pcs'],
        ['name' => 'SKU-045 - Minyak Goreng 2L', 'lot' => 'L-1687', 'expiry' => '15 Mei 2027', 'qty' => '179 Pcs'],
        ['name' => 'SKU-045 - Minyak Goreng 2L', 'lot' => 'L-1687', 'expiry' => '15 Mei 2027', 'qty' => '179 Pcs'],
        ['name' => 'SKU-045 - Minyak Goreng 2L', 'lot' => 'L-1687', 'expiry' => '15 Mei 2027', 'qty' => '179 Pcs'],
        ['name' => 'SKU-045 - Minyak Goreng 2L', 'lot' => 'L-1009', 'expiry' => '15 Mei 2027', 'qty' => '60 Pcs'],
    ];
@endphp

<x-dashboard-layout :navigation="$navigation">
    <div class="mx-auto w-full max-w-[1440px]">
        <x-dashboard.hero title="Putaway & Simpan Rak">
            Penempatan Barang Lolos QC Ke Lokasi Rak Penyimpanan, Update<br>
            Stok, Dan Pencatatan Log Mutasi Masuk
        </x-dashboard.hero>

        <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-[minmax(0,1fr)_380px]">
            <section class="rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
                <h2 class="text-[20px] font-bold tracking-tight text-[#202224]">Penempatan Rak ( Putaway ) - PO-0296 ( PT Sumber Pangan )</h2>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[720px] border-separate border-spacing-0 text-left text-[13px]">
                        <thead>
                            <tr class="bg-[#BF501E] text-white">
                                <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">SKU &amp; Nama Barang</th>
                                <th scope="col" class="px-4 py-3 font-semibold">No. Lot</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Tgl Kaladuawarsa</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Qty Lolos QC</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Lokasi Rak ( BIN )</th>
                                <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                                <tr class="text-[#374151]">
                                    <td class="px-4 py-[13px] font-medium {{ $cellBorder }}">{{ $row['name'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $row['lot'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $row['expiry'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $row['qty'] }}</td>
                                    <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">
                                        <div class="relative">
                                            <select class="h-10 w-[130px] appearance-none rounded-lg border border-[#E7E9EB] bg-white px-3 pr-9 text-[13px] text-[#374151] focus:border-[#0030BF] focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                                                <option>Rak A-04</option>
                                                <option>Rak B-12</option>
                                                <option>A-02</option>
                                            </select>
                                            <x-dashboard.icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#374151]" />
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">
                                        <span class="inline-flex rounded-[4px] bg-[#00BF20] px-2.5 py-1 text-[10px] font-semibold leading-none text-white shadow-sm">Good</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="h-fit rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
                <h2 class="text-[20px] font-bold tracking-tight text-[#202224]">Ringkasan &amp; Konfirmasi Transaksi</h2>

                <div class="mt-5 space-y-4">
                    <div>
                        <p class="text-[13px] font-medium text-[#374151]">No. PO</p>
                        <div class="mt-2 rounded-lg bg-[#F5F5F5] px-4 py-3 text-[14px] font-semibold text-[#202224]">PO-0296</div>
                    </div>

                    <div>
                        <p class="text-[13px] font-medium text-[#374151]">Total Lolos Putaway</p>
                        <div class="mt-2 rounded-lg bg-[#F5F5F5] px-4 py-3 text-[14px] font-semibold text-[#202224]">2 SKU ( 320 Pcs )</div>
                    </div>

                    <div>
                        <p class="text-[13px] font-medium text-[#374151]">Item Karantina ( RMA )</p>
                        <div class="mt-2 rounded-lg bg-[#F5F5F5] px-4 py-3 text-[14px] font-semibold text-[#202224]">1 SKU ( 50 Pcs - Quarantine )</div>
                    </div>
                </div>

                <button
                    type="button"
                    class="mt-5 w-full rounded-xl bg-[#009919] px-5 py-4 text-[15px] font-semibold text-white shadow-sm transition hover:bg-[#008016] focus:outline-none focus:ring-2 focus:ring-[#009919] focus:ring-offset-2"
                >
                    Konfirmasi Putaway &amp; Selesai<br>( Status: Received )
                </button>

                <p class="mt-4 text-center text-[12px] italic leading-relaxed text-[#9AA3AE]">Otomatis memotong stok &amp; mencatat log mutasi masuk IN</p>
            </section>
        </div>
    </div>
</x-dashboard-layout>
