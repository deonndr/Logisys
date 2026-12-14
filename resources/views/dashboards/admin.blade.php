<x-dashboard-layout :navigation="$navigation">
    <div class="mx-auto w-full max-w-[1440px]">
        <x-dashboard.flash />

        <section
            class="relative flex min-h-[196px] flex-col justify-center overflow-hidden rounded-xl bg-[#B8801F] px-8 py-8 text-white shadow-[0_10px_30px_rgba(44,58,79,0.08)]"
        >
            <div class="pointer-events-none absolute right-0 top-0 h-full aspect-[1144/149] select-none">
                <img
                    src="{{ asset('images/icons/page/admin/flare-admin-grey.png') }}"
                    alt=""
                    class="absolute left-[30%] top-[8%] w-[30%] max-w-none select-none"
                    draggable="false"
                    aria-hidden="true"
                >
                <img
                    src="{{ asset('images/icons/page/admin/flare-admin-orange.png') }}"
                    alt=""
                    class="absolute left-[70%] top-[-6%] w-[30%] max-w-none select-none"
                    draggable="false"
                    aria-hidden="true"
                >
            </div>

            <div class="relative z-10">
                <h1 class="text-[30px] font-semibold leading-tight tracking-tight">Ringkasan Admin</h1>
                <span class="mt-4 inline-flex items-center rounded-lg bg-[#E7D3B4] px-4 py-2 shadow-sm">
                    <img src="{{ asset('images/brand/logisys-logo.svg') }}" alt="Logisys" class="h-5 w-auto" draggable="false">
                </span>
            </div>

            <div class="absolute right-6 top-1/2 z-10 w-[168px] -translate-y-1/2 overflow-hidden rounded-xl border border-white/25 bg-white/15 text-center shadow-sm backdrop-blur">
                <div class="flex items-center justify-between border-b border-white/25 px-4 py-2 text-[13px] font-medium text-white/90">
                    <span>{{ now()->locale('id')->translatedFormat('F') }}</span>
                    <span>{{ now()->format('Y') }}</span>
                </div>
                <p class="px-4 pt-2 text-[44px] font-bold leading-none">{{ now()->format('d') }}</p>
                <p class="pb-3 text-[14px] font-medium text-white/90">{{ now()->locale('id')->translatedFormat('l') }}</p>
            </div>
        </section>

        <div class="mt-4 grid grid-cols-1 gap-[15px] sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($summary as $stat)
                <article class="relative flex min-h-[130px] flex-col justify-center overflow-hidden rounded-xl border border-[#EEF0F2] bg-white p-5 pr-7 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
                    <span class="absolute right-0 inset-y-4 w-[3px] rounded-l-full {{ $stat['accent'] }}" aria-hidden="true"></span>

                    <p class="text-[12px] font-semibold uppercase tracking-[0.06em] text-[#5B6472]">{{ $stat['label'] }}</p>
                    <p class="mt-2 text-[26px] font-bold tracking-tight text-[#202224]">{{ $stat['value'] }}</p>
                    <p class="mt-4 text-[13px] font-semibold {{ $stat['caption_class'] }}">{{ $stat['caption'] }}</p>
                </article>
            @endforeach
        </div>

        <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
            <section class="rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
                <h2 class="text-[18px] font-semibold tracking-tight text-[#202224]">Purchase Order ( PO ) Terbaru</h2>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[440px] border-separate border-spacing-0 text-left text-[13px]">
                        <thead>
                            <tr class="bg-[#B8801F] text-white">
                                <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">No. PO</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Supplier</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Tgl Order</th>
                                <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestPurchaseOrders as $order)
                                @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                                <tr class="text-[#374151]">
                                    <td class="whitespace-nowrap px-4 py-[13px] font-medium {{ $cellBorder }}">{{ $order->po_number }}</td>
                                    <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $order->supplier?->supplier_name }}</td>
                                    <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $order->order_date->format('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">
                                        <span class="inline-flex rounded-[4px] px-2.5 py-1 text-[10px] font-semibold leading-none text-white shadow-sm {{ $order->status === 'Received' ? 'bg-[#00BF20]' : 'bg-[#E69D3A]' }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-[13px] text-[#5B6472]">Belum ada data purchase order.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
                <h2 class="text-[18px] font-semibold tracking-tight text-[#202224]">Sales Order ( SO ) Terbaru</h2>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[440px] border-separate border-spacing-0 text-left text-[13px]">
                        <thead>
                            <tr class="bg-[#B8801F] text-white">
                                <th scope="col" class="rounded-l-lg px-4 py-3 font-semibold">No. SO</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Customer</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Tgl Order</th>
                                <th scope="col" class="rounded-r-lg px-4 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestSalesOrders as $order)
                                @php($cellBorder = $loop->last ? '' : 'border-b border-[#E7E9EB]')
                                <tr class="text-[#374151]">
                                    <td class="whitespace-nowrap px-4 py-[13px] font-medium {{ $cellBorder }}">{{ $order->so_number }}</td>
                                    <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $order->customer?->customer_name }}</td>
                                    <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">{{ $order->order_date->format('d M Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-[13px] {{ $cellBorder }}">
                                        <span class="inline-flex rounded-[4px] px-2.5 py-1 text-[10px] font-semibold leading-none text-white shadow-sm {{ $order->status === 'Pending' ? 'bg-[#E69D3A]' : ($order->status === 'Picked' ? 'bg-[#0030BF]' : 'bg-[#00BF20]') }}">
                                            {{ $order->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-[13px] text-[#5B6472]">Belum ada data sales order.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <section class="mt-4 rounded-xl bg-white p-5 shadow-[0_8px_24px_rgba(44,58,79,0.05)]">
            <h2 class="border-b border-[#E7E9EB] pb-4 text-[18px] font-semibold tracking-tight text-[#202224]">Aktivitas Master &amp; Transaksi Terakhir</h2>

            <ul class="mt-2 divide-y divide-[#EEF0F2]">
                @forelse ($activities as $activity)
                    <li class="flex items-start gap-3 py-3 text-[13px] text-[#374151]">
                        <span class="mt-[7px] h-2 w-2 shrink-0 rounded-full bg-[#00BF20]"></span>
                        <span>
                            {{ $activity->timestamp->format('d M Y H:i') }} - {{ $activity->action }}
                            @if ($activity->user)
                                ( {{ $activity->user->name }} )
                            @endif
                        </span>
                    </li>
                @empty
                    <li class="py-6 text-center text-[13px] text-[#5B6472]">Belum ada aktivitas.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-dashboard-layout>