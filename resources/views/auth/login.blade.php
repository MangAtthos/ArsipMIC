<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Repositori Akreditasi MIC Samarinda</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                            950: '#042f2e',
                        },
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-login {
            background-image: 
                linear-gradient(180deg, 
                    rgba(72, 209, 204, 0.95) 0%,      /* #48D1CC */
                    rgba(125, 226, 222, 0.9) 20%,     /* #7de2de */
                    rgba(184, 240, 237, 0.85) 45%,    /* #b8f0ed */
                    rgba(230, 250, 249, 0.8) 72%,     /* #e6faf9 */
                    rgba(255, 255, 255, 0.75) 100%    /* #ffffff */
                ), 
                url('{{ asset("images/4-1.jpg") }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="h-full flex items-center justify-center p-4 bg-login text-slate-800">

    <div class="max-w-md w-full relative z-10">
        <!-- Card Container -->
        <div class="bg-white/95 backdrop-blur-md rounded-3xl border border-white/20 p-8 sm:p-10 shadow-2xl relative overflow-hidden">
            <!-- Top Gradient Accent -->
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-brand-600 via-teal-500 to-cyan-400"></div>

            <!-- Logo & Brand Header -->
            <div class="text-center mb-8">
                <div class="inline-block relative mb-3.5 p-2.5 bg-white rounded-2xl shadow-sm border border-brand-200">
                    <img src="{{ asset('images/logo-mic.png') }}" 
                         onerror="this.onerror=null; this.src='{{ asset('images/logo-placeholder.svg') }}';" 
                         alt="Logo MIC" 
                         class="h-16 w-16 object-contain mx-auto"
                         style="width: 64px; height: 64px; max-width: 64px; max-height: 64px; object-fit: contain;"
                         id="login-mic-logo">
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Portal Login
                </h1>
                <p class="text-xs text-slate-500 font-medium mt-1">
                    Repositori Dokumen Ponpes MIC Samarinda
                </p>
            </div>

            <!-- Success Alerts / Password Reset Success Banner -->
            @if(session('password_reset_success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-xs shadow-xs">
                    <div class="font-extrabold mb-1 flex items-center gap-1.5 text-emerald-800">
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Kata Sandi Berhasil Diperbarui!
                    </div>
                    <p class="text-emerald-700 leading-relaxed font-medium">
                        Kata sandi akun Anda telah diperbarui. Silakan masuk menggunakan kata sandi baru Anda di bawah ini.
                    </p>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-6 p-4 rounded-xl bg-sky-50 border border-sky-200 text-sky-800 text-xs">
                    {{ session('info') }}
                </div>
            @endif

            <!-- Error Alerts -->
            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    <div class="font-bold mb-1 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-rose-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        Gagal Masuk
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Username -->
                <div>
                    <label for="username" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Username
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input type="text" 
                               id="username" 
                               name="username" 
                               value="{{ old('username', session('password_reset_success')['username'] ?? '') }}" 
                               required 
                               autocomplete="username"
                               autofocus
                               placeholder="Masukkan username Anda" 
                               class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all text-slate-900">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Kata Sandi
                        </label>
                        <a href="{{ route('password.request') }}" class="text-xs font-bold text-brand-600 hover:text-brand-800 transition-colors">
                            Lupa Kata Sandi?
                        </a>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required 
                               autocomplete="current-password"
                               placeholder="••••••••" 
                               class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all text-slate-900">
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 text-brand-600 rounded border-slate-300 focus:ring-brand-500">
                        <span class="text-xs text-slate-600 font-medium">Ingat Saya di Perangkat Ini</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="w-full py-3 px-4 text-sm font-bold rounded-xl text-white bg-gradient-to-r from-brand-700 via-teal-600 to-cyan-600 hover:from-brand-800 hover:to-teal-700 shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                        <span>Masuk ke Dashboard</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-xs text-slate-500">Belum memiliki akun guru? 
                    <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:text-brand-700 transition-colors">
                        Daftar disini
                    </a>
                </p>
            </div>
        </div>
    </div>

    <!-- POP UP NOTIFIKASI KATA SANDI BERHASIL DIPERBARUI -->
    @if(session('password_reset_success'))
        <div id="passwordSuccessPopup" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs transition-opacity">
            <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center shadow-2xl border border-emerald-100 transform transition-all animate-in fade-in zoom-in-95 duration-200">
                <!-- Icon -->
                <div class="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto mb-4 border-2 border-emerald-300 shadow-sm">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <span class="inline-block px-3 py-0.5 bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase tracking-wider rounded-full mb-2">
                    Berhasil Diperbarui
                </span>

                <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">
                    Kata Sandi Berhasil Diperbarui!
                </h3>
                
                <p class="text-xs text-slate-600 mt-2 mb-6 leading-relaxed">
                    Alhamdulillah, kata sandi untuk akun <span class="font-bold text-teal-900 font-mono">@<span>{{ session('password_reset_success')['username'] ?? '' }}</span></span> telah berhasil diubah. Silakan masuk menggunakan kata sandi baru Anda.
                </p>

                <button type="button" 
                        onclick="dismissPasswordSuccessPopup()" 
                        class="w-full py-3 px-4 rounded-xl text-xs font-extrabold text-white bg-gradient-to-r from-teal-700 to-emerald-700 hover:from-teal-800 hover:to-emerald-800 shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-1.5">
                    <span>Masuk Menggunakan Sandi Baru &rarr;</span>
                </button>
            </div>
        </div>

        <script>
            function dismissPasswordSuccessPopup() {
                const popup = document.getElementById('passwordSuccessPopup');
                if (popup) {
                    popup.classList.add('opacity-0', 'transition-opacity', 'duration-200');
                    setTimeout(() => popup.remove(), 200);
                }
                const pwd = document.getElementById('password');
                if (pwd) {
                    pwd.value = '';
                    pwd.focus();
                }
            }
        </script>
    @endif

</body>
</html>
