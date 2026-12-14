<x-auth-login-layout>
    <main id="login-artboard" class="relative my-auto w-full min-w-0 overflow-hidden bg-white xl:h-[816px] xl:w-[1451px]">
        @if (config('logisys.show_credentials') && filled(config('logisys.admin.password')))
            <div id="demo-credentials" class="hidden" data-username="{{ config('logisys.admin.username') }}" data-password="{{ config('logisys.admin.password') }}"></div>
        @endif

        <img src="{{ asset('images/auth/login-hero.png') }}" alt="" width="1328" height="1470" draggable="false" class="pointer-events-none absolute bottom-0 right-0 hidden h-[735px] w-auto select-none object-contain xl:block">

        <div class="relative z-10 mx-auto w-full max-w-[512px] px-6 pb-16 pt-16 xl:absolute xl:left-[100px] xl:top-[143.5px] xl:w-[512px] xl:p-0">
            <img src="{{ asset('images/auth/logisys-logo.png') }}" alt="Logisys" width="394" height="104" draggable="false" class="block h-[52px] w-[197px] select-none object-contain xl:ml-[5.5px]">

            <h1 class="mt-[54px] text-[40px] font-semibold leading-none tracking-[-0.01em] text-[#313131] xl:mt-[59.5px] xl:ml-[1px]">Login</h1>
            <p class="mt-[22px] text-[18px] leading-[1.2] tracking-[-0.004em] text-[#656565]">Log in Ke Akun Anda</p>

            @if (session('status'))
                <p class="mt-4 text-[14px] font-medium text-[#C22C29]">{{ session('status') }}</p>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-[49.5px]">
                @csrf

                <div>
                    <div class="relative">
                        <input id="login" name="login" type="text" value="{{ old('login') }}" placeholder="Email" required autocomplete="username" class="peer block h-[56px] w-full rounded-lg border bg-white px-4 text-[18px] leading-[54px] text-[#1C1B1F] outline-none placeholder:text-transparent focus:placeholder:text-[#1C1B1F] focus:border-[#C22C29] focus:ring-0 @error('login') border-[#C22C29] @else border-[#79747E] @enderror">
                        <label for="login" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 scale-100 bg-white px-1 text-[15px] leading-none text-[#656565] transition-[top,transform,color] duration-200 ease-[cubic-bezier(0.04,0,0,1)] peer-focus:top-0 peer-focus:scale-[0.8667] peer-[:not(:placeholder-shown)]:top-0 peer-[:not(:placeholder-shown)]:scale-[0.8667]">Email</label>
                    </div>

                    @error('login')
                        <p class="mt-1 text-[13px] text-[#C22C29]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-[24px]">
                    <div class="relative" x-data="{ showPassword: false }">
                        <input id="password" name="password" type="password" placeholder="Kata Sandi" required autocomplete="current-password" x-bind:type="showPassword ? 'text' : 'password'" class="peer block h-[56px] w-full rounded-lg border bg-white px-4 pr-12 text-[18px] leading-[54px] text-[#1C1B1F] outline-none placeholder:text-transparent focus:placeholder:text-[#1C1B1F] focus:border-[#C22C29] focus:ring-0 @error('password') border-[#C22C29] @else border-[#79747E] @enderror">
                        <label for="password" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 scale-100 bg-white px-1 text-[15px] leading-none text-[#656565] transition-[top,transform,color] duration-200 ease-[cubic-bezier(0.04,0,0,1)] peer-focus:top-0 peer-focus:scale-[0.8667] peer-[:not(:placeholder-shown)]:top-0 peer-[:not(:placeholder-shown)]:scale-[0.8667]">Kata Sandi</label>
                        <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" aria-controls="password" class="absolute right-4 top-1/2 -translate-y-1/2 text-[#313131] focus:outline-none">
                            <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m3 3 18 18"></path>
                                <path d="M10.584 10.587a2 2 0 0 0 2.828 2.83"></path>
                                <path d="M9.363 5.365A9.466 9.466 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-2.08 3.222"></path>
                                <path d="M6.61 6.61C3.35 8.54 2 12 2 12c2.5 5 6 7 10 7a9.59 9.59 0 0 0 4.11-.904"></path>
                            </svg>
                            <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="display: none;">
                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>

                    @error('password')
                        <p class="mt-1 text-[13px] text-[#C22C29]">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-[26.5px] flex items-center pl-[2px]">
                    <input id="remember_me" name="remember" type="checkbox" value="1" {{ old('remember') ? 'checked' : '' }} class="h-5 w-5 rounded-[3px] border-2 border-[#313131] text-[#C22C29] focus:ring-[#C22C29] focus:ring-offset-0">
                    <label for="remember_me" class="ml-[11px] text-[16px] leading-none text-[#313131]">Ingat saya</label>
                </div>

                <button type="submit" class="mt-[41px] flex h-12 w-full items-center justify-center rounded-lg bg-[#C22C29] text-[20px] font-medium leading-none text-white transition hover:bg-[#A92522] focus:outline-none focus:ring-2 focus:ring-[#C22C29] focus:ring-offset-2">
                    Masuk
                </button>
            </form>
        </div>
    </main>
</x-auth-login-layout>
