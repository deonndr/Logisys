@if (session('status'))
    <div class="mb-4 rounded-xl border border-[#00BF20]/30 bg-[#E9FBEC] px-4 py-3 text-[13px] font-medium text-[#0A7A1E]">
        {{ session('status') }}
    </div>
@endif