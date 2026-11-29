<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Kode Pendaftaran - Repositori Akreditasi MIC Samarinda</title>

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
        <div class="bg-white/95 backdrop-blur-md rounded-3xl border border-white/20 p-8 sm:p-10 shadow-2xl relative overflow-hidden text-center">
            <!-- Top Gradient Accent -->
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-brand-600 via-teal-500 to-cyan-400"></div>

            <!-- Logo & Brand Header -->
            <div class="text-center mb-6">
                <div class="inline-block relative mb-3 p-2 bg-white rounded-2xl shadow-sm border border-brand-200">
                    <img src="{{ asset('images/logo-mic.png') }}" 
                         onerror="this.onerror=null; this.src='{{ asset('images/logo-placeholder.svg') }}';" 
                         alt="Logo MIC" 
                         class="h-14 w-14 object-contain mx-auto"
                         style="width: 56px; height: 56px; max-width: 56px; max-height: 56px; object-fit: contain;">
                </div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Verifikasi Kode Email
                </h1>
                <p class="text-xs text-slate-500 font-medium mt-1">
                    Masukkan 6-digit kode verifikasi untuk mengaktifkan akun guru Anda.
                </p>
            </div>

            <!-- Target Email Banner -->
            @php
                $targetEmail = session('verification_email') ?? request('email');
            @endphp
            @if($targetEmail)
                <div class="mb-5 p-3 rounded-xl bg-teal-50 border border-teal-200 text-teal-900 text-xs flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-teal-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span class="truncate">Kode dikirim ke: <strong class="font-mono text-teal-950">{{ $targetEmail }}</strong></span>
                </div>
            @endif

            <!-- Info / Success Alert -->
            @if(session('info'))
                <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs font-semibold text-left flex items-start gap-2 shadow-2xs">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            <!-- Error Alerts -->
            @if(session('error'))
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold text-left flex items-start gap-2 shadow-2xs">
                    <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs text-left shadow-2xs">
                    <div class="font-bold mb-1 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-rose-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        Verifikasi Gagal
                    </div>
                    <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form Submit Verification Code -->
            <form action="{{ route('register.verify.submit') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="email" value="{{ $targetEmail }}">

                @if(!$targetEmail)
                    <div class="text-left mb-2">
                        <label for="input_email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Alamat Email Terdaftar <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" 
                               id="input_email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
                               placeholder="nama@email.com" 
                               class="w-full px-4 py-2.5 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 text-slate-900">
                    </div>
                @endif

                <div>
                    <label for="code" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Masukkan 6-Digit Kode Verifikasi
                    </label>
                    <input type="text" 
                           id="code" 
                           name="code" 
                           maxlength="6" 
                           required 
                           autocomplete="one-time-code"
                           autofocus
                           placeholder="••••••" 
                           class="w-full text-center font-mono text-2xl tracking-[0.5em] font-extrabold py-3.5 px-4 bg-slate-50 border-2 border-brand-200 rounded-2xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand-500/20 focus:border-brand-600 text-brand-900 placeholder-slate-300 transition-all">
                    <p class="text-[11px] text-slate-400 mt-1.5">
                        Periksa folder Kotak Masuk (Inbox) atau Spam di email Anda.
                    </p>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 px-4 text-sm font-bold rounded-xl text-white bg-gradient-to-r from-brand-700 via-teal-600 to-cyan-600 hover:from-brand-800 hover:to-teal-700 shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                        <span>Verifikasi & Aktifkan Akun</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Resend Code Option -->
            <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col items-center justify-center gap-2">
                <form action="{{ route('register.verify.resend') }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="email" value="{{ $targetEmail }}">
                    <p class="text-xs text-slate-500">
                        Tidak menerima kode atau kode kadaluarsa? 
                        <button type="submit" class="font-bold text-brand-600 hover:text-brand-800 transition-colors underline cursor-pointer">
                            Kirim Ulang Kode
                        </button>
                    </p>
                </form>

                <div class="text-xs text-slate-400 mt-2">
                    Sudah memiliki akun aktif? 
                    <a href="{{ route('login') }}" class="font-semibold text-slate-600 hover:text-slate-900 transition-colors">
                        Kembali ke Login
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

