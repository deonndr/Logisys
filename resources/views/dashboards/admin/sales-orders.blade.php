@php
    $statusStyles = [
        'Pending' => 'bg-[#E69D3A]',
        'Picked' => 'bg-[#0030BF]',
        'Shipped' => 'bg-[#00BF20]',
    ];
@endphp

<x-dashboard-layout :navigation="$navigation">
    <div class="mx-auto w-full max-w-[1440px]">
        <x-dashboard.flash />

        <x-dashboard.hero flare="admin" title="Sales Order ( SO )">
            Input Pesanan Pelanggan Dengan Validasi Master Customer<br>
            Atau Import SO ( Status Awal : Pending )
        </x-dashboard.hero>

        <section class="mt-4 rounded-xl bg-white p-6 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
            <h2 class="text-[20px] font-bold tracking-tight text-[#202224]">Buat Sales Order Baru</h2>

            @if ($errors->createSalesOrder->any())
                <div class="mt-3 rounded-lg border border-[#C12B2A]/30 bg-[#FBECEC] px-3 py-2 text-[12px] text-[#C12B2A]">{{ $errors->createSalesOrder->first() }}</div>
            @endif

            <form id="salesOrderCreate" method="POST" action="{{ route('admin.sales-orders.store') }}">
                @csrf

                <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-4">
                    <div>
                        <label class="mb-1.5 block text-[12px] font-semibold text-[#5B6472]">Customer</label>
                        <select name="customer_id" required class="h-[54px] w-full rounded-xl border border-[#E7E9EB] bg-white px-4 text-[14px] text-[#374151] shadow-[0_2px_8px_rgba(44,58,79,0.06)] focus:border-[#0030BF] focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->customer_id }}" @selected((string) old('customer_id') === (string) $customer->customer_id)>{{ $customer->customer_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-[12px] font-semibold text-[#5B6472]">Tgl Order</label>
                        <input type="date" name="order_date" value="{{ old('order_date', now()->toDateString()) }}" required class="h-[54px] w-full rounded-xl border border-[#E7E9EB] bg-white px-4 text-[14px] text-[#374151] shadow-[0_2px_8px_rgba(44,58,79,0.06)] focus:border-[#0030BF] focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-[12px] font-semibold text-[#5B6472]">Barang</label>
                        <select name="product_id" required class="h-[54px] w-full rounded-xl border border-[#E7E9EB] bg-white px-4 text-[14px] text-[#374151] shadow-[0_2px_8px_rgba(44,58,79,0.06)] focus:border-[#0030BF] focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                            @foreach ($products as $product)
                                <option value="{{ $product->product_id }}" @selected((string) old('product_id') === (string) $product->product_id)>{{ $product->sku }} - {{ $product->product_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-[12px] font-semibold text-[#5B6472]">Qty</label>
                        <input type="number" name="qty" value="{{ old('qty', 1) }}" min="1" required class="h-[54px] w-full rounded-xl border border-[#E7E9EB] bg-[#F9FAFB] px-4 text-[14px] text-[#374151] shadow-[0_2px_8px_rgba(44,58,79,0.06)] focus:border-[#0030BF] focus:bg-white focus:outline-none focus:ring-1 focus:ring-[#0030BF]">
                    </div>
                </div>
            </form>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <form method="POST" action="{{ route('admin.sales-orders.import') }}" enctype="multipart/form-data">
                    @csrf
                    <label class="flex h-[54px] w-full cursor-pointer items-center justify-center rounded-xl bg-[radial-gradient(130%_140%_at_18%_0%,#CF4644_0%,#C12B2A_45%,#A62625_100%)] px-6 text-[15px] font-semibold text-white shadow-sm transition hover:brightness-95 focus-within:ring-2 focus-within:ring-[#C12B2A] focus-within:ring-offset-2">
                        <input type="file" name="file" accept=".csv,.txt" required class="sr-only" onchange="this.form.submit()">
                        Import PO (CSV/Excel)
                    </label>
                </form>

                <button
                    type="submit"
                    form="salesOrderCreate"
                    class="inline-flex h-[54px] w-full items-center justify-center rounded-xl bg-[#0030BF] px-6 text-[15px] font-semibold text-white shadow-sm transition hover:bg-[#00289E] focus:outline-none focus:ring-2 focus:ring-[#0030BF] focus:ring-offset-2"
                >
                    Simpan SO ( Pending )
                </button>
            </div>

            @if ($errors->importSalesOrders->any())
                <div class="mt-3 rounded-lg border border-[#C12B2A]/30 bg-[#FBECEC] px-3 py-2 text-[12px] text-[#C12B2A]">{{ $errors->importSalesOrders->first() }}</div>
            @endif

            <p class="mt-3 text-[12px] text-[#70829A]">Format CSV import: <code>customer, order_date, product_sku, qty, so_number</code> (kolom <code>so_number</code> opsional).</p>
        </section>

        <section class="mt-4 rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
            <h2 class="text-[20px] font-bold tracking-tight text-[#202224]">Daftar Sales Order</h2>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[900px] border-separate border-spacing-0 text-left text-[13px]">
                    <thead>
                        <tr class="bg-[#B8801F] text-white">
                            <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">No. SO</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Pelanggan ( Customer )</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Tanggal Order</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Total Item</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                            <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                            <tr class="text-[#374151]">
                                <td class="whitespace-nowrap px-4 py-[15px] font-medium {{ $cellBorder }}">{{ $order->so_number }}</td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $order->customer?->customer_name }}</td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ $order->order_date->format('d M Y') }}</td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">{{ (int) $order->total_items }} Pcs</td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">
                                    <span class="inline-flex rounded-[4px] px-2.5 py-1 text-[10px] font-semibold leading-none text-white shadow-sm {{ $statusStyles[$order->status] ?? 'bg-[#2C3A4F]' }}">{{ $order->status }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-[15px] {{ $cellBorder }}">
                                    <button type="button" title="Segera hadir" class="inline-flex rounded-lg border border-[#E7E9EB] bg-[#F5F5F5] px-5 py-2 text-[11px] font-semibold text-[#374151] shadow-sm transition hover:bg-[#ECECEC]">Detail</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-[13px] text-[#5B6472]">Belum ada data sales order.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-5 flex flex-col items-center justify-between gap-4 sm:flex-row">
                <p class="text-[13px] text-[#5B6472]">Menampilkan <span class="font-semibold text-[#202224]">{{ $orders->count() }}</span> dari {{ $orders->total() }} data</p>
                {{ $orders->links() }}
            </div>
        </section>
    </div>
</x-dashboard-layout>