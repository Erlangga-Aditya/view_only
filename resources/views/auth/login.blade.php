@extends('layouts.app')

@section('content')
<div class="relative min-h-[calc(100vh-72px)] flex items-center justify-center px-4 py-12 md:py-20 overflow-hidden">
    <!-- Background Image Layer -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/log/regis/backround log_regis.png') }}" class="w-full h-full object-cover" alt="Background">
        <!-- Overlay sangat tipis agar pola batik terlihat jelas -->
        <div class="absolute inset-0 bg-white/5"></div>
    </div>

    <!-- Main Card -->
    <div class="relative z-10 flex flex-col md:flex-row w-full max-w-[820px] bg-white rounded-[40px] shadow-[0_20px_50px_rgba(0,0,0,0.1)] overflow-hidden animate-fade-in border border-gray-100/50">
        
        <!-- LEFT: Login Form -->
        <div class="w-full md:w-[55%] p-8 md:p-12 lg:p-14 flex flex-col justify-center items-center">
            <div class="mb-10 text-center">
                <h1 class="text-[32px] md:text-[36px] font-extrabold text-[#F58F00] leading-tight mb-2">Masuk ke Akun</h1>
                <div class="w-16 h-1 bg-[#F58F00] mx-auto rounded-full"></div>
            </div>

            <form action="#" method="POST" class="w-full max-w-[300px] space-y-5">
                @csrf
                <!-- NIK / Username -->
                <div class="space-y-2">
                    <label class="block text-[11px] font-bold text-gray-700 ml-1">NIK / Username</label>
                    <input type="text" name="login" required
                        class="w-full px-5 py-3 rounded-xl border border-gray-200 focus:border-[#F58F00] focus:ring-4 focus:ring-[#F58F00]/10 bg-white transition-all outline-none text-sm placeholder-gray-300 shadow-sm"
                        placeholder="Username">
                </div>

                <!-- Password -->
                <div class="space-y-2">
                    <label class="block text-[11px] font-bold text-gray-700 ml-1">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required
                            class="w-full px-5 py-3 rounded-xl border border-gray-200 focus:border-[#F58F00] focus:ring-4 focus:ring-[#F58F00]/10 bg-white transition-all outline-none text-sm placeholder-gray-300 shadow-sm pr-12"
                            placeholder="Password">
                        <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-8 flex justify-center">
                    <button type="submit" class="w-44 bg-[#F58F00] hover:bg-[#e68600] text-white font-extrabold py-3.5 rounded-full shadow-[0_10px_20px_rgba(245,143,0,0.3)] transition-all transform hover:-translate-y-1 active:scale-[0.98] text-base tracking-wide">
                        Masuk
                    </button>
                </div>
            </form>
        </div>

        <!-- RIGHT: Info Panel -->
        <div class="w-full md:w-[45%] bg-[#A4161A] p-10 md:p-12 lg:p-14 flex flex-col justify-center items-center text-center relative overflow-hidden text-white">
            <div class="relative z-10 space-y-8">
                <div class="space-y-4">
                    <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight">Halo, Sobat!</h2>
                    <div class="w-16 h-1.5 bg-white mx-auto rounded-full"></div>
                    <p class="text-white/90 text-[13px] leading-relaxed font-medium max-w-[240px] mx-auto">
                        Belum punya Akun? Yuk gabung dan kembangkan usahamu.
                    </p>
                </div>

                <div class="pt-4">
                    <a href="{{ route('register') }}" class="inline-block w-44 bg-[#F58F00] hover:bg-[#e68600] text-white py-3.5 rounded-full font-extrabold text-base shadow-[0_10px_20px_rgba(0,0,0,0.2)] transition-all transform hover:-translate-y-1 tracking-wide">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        if (input.type === 'password') {
            input.type = 'text';
        } else {
            input.type = 'password';
        }
    }
</script>
@endpush
