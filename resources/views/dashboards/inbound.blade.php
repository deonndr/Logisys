@php
    $stats = [
        [
            'label' => 'PO MENUNGGU DITERIMA',
            'value' => '10 Order',
            'accent' => 'bg-[#E69D3A]',
            'status' => 'Pending',
            'status_class' => 'text-[#E69D3A]',
            'status_icon' => 'pending',
        ],
        [
            'label' => 'PROSES QC & PUTAWAY',
            'value' => '3 Order',
            'accent' => 'bg-[#0C8CE9]',
            'status' => 'Sedang Diperiksa',
            'status_class' => 'text-[#0C8CE9]',
            'status_icon' => null,
        ],
        [
            'label' => 'PO DITERIMA HARI INI',
            'value' => '12 Order',
            'accent' => 'bg-[#00BF20]',
            'status' => 'Received',
            'status_class' => 'text-[#00BF20]',
            'status_icon' => 'trend-up',
        ],
        [
            'label' => 'BARANG KARANTIN ( QC )',
            'value' => '2 Lot',
            'accent' => 'bg-[#C12B2A]',
            'status' => 'Karantin',
            'status_class' => 'text-[#C12B2A]',
            'status_icon' => 'trend-down',
        ],
    ];

    $auditRows = [
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Received', 'status_class' => 'bg-[#00BF20]'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Pending', 'status_class' => 'bg-[#E69D3A]'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Received', 'status_class' => 'bg-[#00BF20]'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Pending', 'status_class' => 'bg-[#E69D3A]'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Pending', 'status_class' => 'bg-[#E69D3A]'],
        ['po' => 'PO-0937', 'supplier' => 'PT Sumber Pangan', 'date' => '22 Nov 2026', 'items' => '60 Pcs', 'status' => 'Received', 'status_class' => 'bg-[#00BF20]'],
    ];

    $putawayRows = [
        ['po' => 'PO-0298', 'supplier' => 'PT Boga Nusantara', 'items' => '120 Pcs'],
        ['po' => 'PO-0298', 'supplier' => 'PT Boga Nusantara', 'items' => '120 Pcs'],
        ['po' => 'PO-0298', 'supplier' => 'PT Boga Nusantara', 'items' => '120 Pcs'],
    ];

    $mutationRows = [
        ['sku' => 'L-1009', 'product' => 'Biskuit Coklat', 'quantity' => '+85 Pcs ( IN )', 'quantity_class' => 'text-[#00BF20]', 'po' => 'PO-0291', 'date' => '22 Nov 2026'],
        ['sku' => 'L-0987', 'product' => 'Biskuit Coklat', 'quantity' => '-1 Pcs ( OUT )', 'quantity_class' => 'text-[#C12B2A]', 'po' => 'PO-0291', 'date' => '22 Nov 2026'],
        ['sku' => 'L-0809', 'product' => 'Biskuit Coklat', 'quantity' => '+150 Pcs ( IN )', 'quantity_class' => 'text-[#00BF20]', 'po' => 'PO-0291', 'date' => '22 Nov 2026'],
    ];
@endphp

<x-dashboard-layout :navigation="$navigation">
    <div class="mx-auto w-full max-w-[1440px]">
        <section
            class="relative flex min-h-[149px] flex-col justify-center overflow-hidden rounded-xl bg-[#994018] px-8 py-8 text-white shadow-[0_10px_30px_rgba(44,58,79,0.08)]"
        >
            <div class="pointer-events-none absolute right-0 top-0 h-full aspect-[1144/149] select-none">
                <img
                    src="{{ asset('images/icons/page/inbound/flare-up.svg') }}"
                    alt=""
                    class="absolute left-[32.3427%] top-[-4.0268%] w-[48.8636%] max-w-none select-none"
                    draggable="false"
                    aria-hidden="true"
                >
                <img
                    src="{{ asset('images/icons/page/inbound/flare.svg') }}"
                    alt=""
                    class="absolute left-[54.8951%] top-0 w-[45.1049%] max-w-none select-none"
                    draggable="false"
                    aria-hidden="true"
                >
            </div>

            <div class="relative z-10">
                <h1 class="text-[24px] font-semibold tracking-tight">Ringkasan Inbound</h1>
                <p class="mt-2 text-[12px] font-medium text-white/85">Tanggal Saat Ini : 22 November 2026</p>
            </div>
        </section>

        <div class="mt-4 grid grid-cols-1 gap-[15px] sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($stats as $stat)
                <article class="relative flex min-h-[177px] flex-col justify-center overflow-hidden rounded-xl border border-[#EEF0F2] bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
                    <span class="absolute inset-x-0 top-0 h-[2px] {{ $stat['accent'] }}" aria-hidden="true"></span>

                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#5B6472]">{{ $stat['label'] }}</p>
                    <p class="mt-2 text-[24px] font-bold tracking-tight text-[#202224]">{{ $stat['value'] }}</p>

                    <div class="mt-5 flex items-center gap-1.5 text-[12px] font-medium {{ $stat['status_class'] }}">
                        @if ($stat['status_icon'] === 'pending')
                            <x-dashboard.icon name="pending" class="h-[11px] w-[22px] shrink-0" />
                        @elseif ($stat['status_icon'] === 'trend-up')
                            <svg class="h-3 w-4 shrink-0" viewBox="0 0 20 12" fill="none" aria-hidden="true">
                                <path d="M14 0L16.29 2.29L11.41 7.17L7.41 3.17L0 10.59L1.41 12L7.41 6L11.41 10L17.71 3.71L20 6V0L14 0Z" fill="currentColor" />
                            </svg>
                        @elseif ($stat['status_icon'] === 'trend-down')
                            <svg class="h-3 w-4 shrink-0" viewBox="0 0 20 12" fill="none" aria-hidden="true">
                                <path d="M6 12L3.71 9.71L8.59 4.83L12.59 8.83L20 1.41L18.59 0L12.59 6L8.59 2L2.29 8.29L0 6V12H6Z" fill="currentColor" />
                            </svg>
                        @endif

                        <span>{{ $stat['status'] }}</span>
                    </div>
                </article>
            @endforeach
        </div>

        <section class="mt-4 rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
            <h2 class="text-[18px] font-semibold tracking-tight text-[#202224]">Lembar audit fisik - Rak B-02</h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[860px] border-separate border-spacing-0 text-left text-[13px]">
                    <thead>
                        <tr class="bg-[#BF501E] text-white">
                            <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">No. PO</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Supplier</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Tanggal Order</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Total Item</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                            <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($auditRows as $row)
                            @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                            <tr class="text-[#374151]">
                                <td class="whitespace-nowrap px-4 py-[13px] font-medium {{ $cellBorder }}">{{ $row['po'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $row['supplier'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $row['date'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $row['items'] }}</td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">
                                    <span class="inline-flex rounded-[4px] px-2.5 py-1 text-[10px] font-semibold leading-none text-white shadow-sm {{ $row['status_class'] }}">
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">
                                    <button
                                        type="button"
                                        class="inline-flex rounded-full bg-[#DCE8FA] px-3.5 py-1.5 text-[10px] font-semibold text-[#3F5F8F] shadow-sm transition hover:bg-[#C9DCF7] focus:outline-none focus:ring-2 focus:ring-[#0C8CE9]"
                                        aria-label="Verifikasi PO {{ $row['po'] }}"
                                    >
                                        Verifikasi PO
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <div class="mt-5 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <section class="rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
                <h2 class="border-b border-[#E7E9EB] pb-4 text-[16px] font-semibold tracking-tight text-[#202224]">Menunggu Putaway Ke Rak</h2>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[520px] border-collapse text-left text-[12px]">
                        <tbody>
                            @foreach ($putawayRows as $row)
                                <tr class="{{ $loop->last ? '' : 'border-b border-[#E7E9EB]' }} text-[#374151]">
                                    <td class="whitespace-nowrap py-[22px] pr-3 font-medium">{{ $row['po'] }}</td>
                                    <td class="whitespace-nowrap py-[22px] pr-3">{{ $row['supplier'] }}</td>
                                    <td class="whitespace-nowrap py-[22px] pr-3">{{ $row['items'] }}</td>
                                    <td class="whitespace-nowrap py-[22px] text-right">
                                        <span class="inline-flex rounded-[4px] bg-[#00BF20] px-2.5 py-1 text-[10px] font-semibold leading-none text-white shadow-sm">Lolos QC</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
                <h2 class="border-b border-[#E7E9EB] pb-4 text-[16px] font-semibold tracking-tight text-[#202224]">Log Mutasi Masuk Terakhir ( IN )</h2>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px] border-collapse text-left text-[12px]">
                        <tbody>
                            @foreach ($mutationRows as $row)
                                <tr class="{{ $loop->last ? '' : 'border-b border-[#E7E9EB]' }} text-[#374151]">
                                    <td class="whitespace-nowrap py-[22px] pr-2 font-medium">{{ $row['sku'] }}</td>
                                    <td class="whitespace-nowrap py-[22px] pr-2">{{ $row['product'] }}</td>
                                    <td class="whitespace-nowrap py-[22px] pr-2 font-medium {{ $row['quantity_class'] }}">{{ $row['quantity'] }}</td>
                                    <td class="whitespace-nowrap py-[22px] pr-2">{{ $row['po'] }}</td>
                                    <td class="whitespace-nowrap py-[22px]">{{ $row['date'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-dashboard-layout>
