<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | {{ config('app.name', 'Yoga Aris Purwanto') }}</title>

    @if(!empty($settings['favicon_path']))
        <link rel="icon" type="image/png" href="{{ Storage::url($settings['favicon_path']) }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        body {
            background-color: #f0f7f5;
            background-image:
                radial-gradient(ellipse 40% 30% at 15% 10%, rgba(13, 148, 136, 0.12), transparent),
                radial-gradient(ellipse 35% 30% at 90% 90%, rgba(14, 165, 233, 0.10), transparent);
        }
        .login-input::placeholder { color: #94a3b8; opacity: 1; font-weight: 600; }
        .login-input:-webkit-autofill,
        .login-input:-webkit-autofill:hover,
        .login-input:-webkit-autofill:focus {
            -webkit-text-fill-color: #334155;
            box-shadow: 0 0 0 1000px #f8fafc inset;
            transition: background-color 9999s ease-in-out 0s;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col font-sans antialiased text-slate-800">
    <main class="flex-grow flex items-center justify-center px-4 sm:px-6 py-12">
        <div class="w-full max-w-[440px]">
            {{-- Branding --}}
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-primary-600 text-white shadow-xl shadow-primary-600/25 mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 7.5l3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0021 18V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v12a2.25 2.25 0 002.25 2.25z"/></svg>
                </div>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ $settings['site_name'] ?? 'Yoga Aris Purwanto' }}</h1>
                <p class="text-[0.65rem] font-black text-primary-600 uppercase tracking-[0.22em] mt-1">Admin Portal</p>
            </div>

            {{-- Login Card --}}
            <div class="bg-white rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 p-6 sm:p-9">
                <div class="mb-7">
                    <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ __('Selamat Datang Kembali') }}</h2>
                    <p class="text-slate-400 text-sm font-bold mt-2">{{ __('Masuk untuk mengelola portofolio Anda.') }}</p>
                </div>

                @if (session('error'))
                <div class="mb-6 flex items-start gap-3 bg-rose-50 border border-rose-100 text-rose-600 px-5 py-4 rounded-2xl text-sm font-bold">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                    {{ session('error') }}
                </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="space-y-5" novalidate>
                    @csrf

                    {{-- Email --}}
                    <div class="space-y-2">
                        <label for="email" class="text-[0.65rem] font-black text-slate-400 uppercase tracking-widest px-1 block">{{ __('Alamat Email') }}</label>
                        <div class="relative">
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 pointer-events-none">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                   class="login-input w-full bg-slate-50 border border-slate-100 rounded-2xl pl-12 pr-4 py-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 focus:bg-white transition-all outline-none {{ $errors->has('email') ? 'border-rose-300' : '' }}"
                                   placeholder="nama@email.com" autocomplete="username"/>
                        </div>
                        @error('email')
                        <p class="text-rose-500 text-[0.68rem] font-bold px-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="space-y-2">
                        <label for="password" class="text-[0.65rem] font-black text-slate-400 uppercase tracking-widest px-1 block">{{ __('Kata Sandi') }}</label>
                        <div class="relative">
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 pointer-events-none">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                            </span>
                            <input id="password" type="password" name="password" required
                                   class="login-input w-full bg-slate-50 border border-slate-100 rounded-2xl pl-12 pr-12 py-4 text-sm font-bold text-slate-700 focus:ring-4 focus:ring-primary-500/10 focus:border-primary-500 focus:bg-white transition-all outline-none {{ $errors->has('password') ? 'border-rose-300' : '' }}"
                                   placeholder="••••••••" autocomplete="current-password"/>
                            <button type="button" onclick="togglePassword()" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-300 hover:text-primary-600 transition-colors" title="Tampilkan kata sandi">
                                <svg id="eye-open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <svg id="eye-closed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                            </button>
                        </div>
                        @error('password')
                        <p class="text-rose-500 text-[0.68rem] font-bold px-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember --}}
                    <div class="flex items-center justify-between px-1">
                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <input id="remember" type="checkbox" name="remember" class="w-4.5 h-4.5 rounded-md border-slate-200 text-primary-600 focus:ring-primary-500/30 focus:ring-offset-0 cursor-pointer"/>
                            <span class="text-[0.8rem] font-bold text-slate-400">{{ __('Ingat saya') }}</span>
                        </label>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" class="w-full bg-primary-600 text-white py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-primary-700 transition-all shadow-xl shadow-primary-600/25 flex items-center justify-center gap-3">
                        {{ __('Masuk') }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </button>
                </form>

                {{-- Divider --}}
                <div class="my-7 flex items-center gap-4">
                    <div class="h-px bg-slate-100 flex-grow"></div>
                    <span class="text-[0.6rem] text-slate-300 font-black uppercase tracking-[0.2em]">Secure Area</span>
                    <div class="h-px bg-slate-100 flex-grow"></div>
                </div>

                {{-- Return --}}
                <div class="text-center">
                    <a href="/" class="inline-flex items-center gap-2 text-primary-600 text-xs font-black uppercase tracking-widest hover:gap-3 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
                        {{ __('Kembali ke Portofolio') }}
                    </a>
                </div>
            </div>

            {{-- Footer note --}}
            <p class="text-center text-slate-400 text-[0.7rem] font-bold mt-6">
                &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Yoga Aris Purwanto' }}
            </p>
        </div>
    </main>

    @livewireScripts
    <script>
        function togglePassword() {
            var input = document.getElementById('password');
            var open = document.getElementById('eye-open');
            var closed = document.getElementById('eye-closed');
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            open.classList.toggle('hidden', show);
            closed.classList.toggle('hidden', !show);
        }
    </script>
</body>
</html>
