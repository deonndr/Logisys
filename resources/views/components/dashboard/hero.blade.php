@props(['title', 'flare' => 'inbound'])

<section
    class="relative flex min-h-[176px] flex-col justify-center overflow-hidden rounded-xl px-8 py-8 text-white shadow-[0_10px_30px_rgba(44,58,79,0.08)] {{ $flare === 'admin' ? 'bg-[#B8801F]' : 'bg-[#994018]' }}"
>
    <div class="pointer-events-none absolute right-0 top-0 h-full aspect-[1144/149] select-none">
        @if ($flare === 'admin')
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
        @else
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
        @endif
    </div>

    <div class="relative z-10">
        <h1 class="text-[30px] font-semibold leading-tight tracking-tight">{{ $title }}</h1>

        @if (trim((string) $slot) !== '')
            <p class="mt-3 text-[15px] font-medium leading-[26px] text-white/90">{{ $slot }}</p>
        @endif
    </div>
</section>