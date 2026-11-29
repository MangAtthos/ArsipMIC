<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Repositori Akreditasi MIC Samarinda</title>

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

            @if(session('status_email_sent'))
                <!-- TAMPILAN JIKA EMAIL SUDAH BERHASIL DIKIRIM -->
                <div class="text-center space-y-6">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-50 border-4 border-white shadow-md mx-auto">
                        <svg class="w-10 h-10 text-emerald-600 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>

                    <div>
                        <span class="inline-block px-3 py-1 bg-emerald-100 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider rounded-full mb-2">
                            Email Terkirim!
                        </span>
                        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">
                            Silakan Buka Email Anda
                        </h1>
                        <p class="text-xs text-slate-500 mt-1">
                            Instruksi atur ulang kata sandi telah dikirim ke:
                        </p>
                        <div class="mt-2 inline-block px-3 py-1.5 bg-slate-100 rounded-xl font-mono text-xs font-bold text-slate-800 border border-slate-200 break-all">
                            {{ session('status_email_sent')['email'] }}
                        </div>
                    </div>

                    <div class="p-4 bg-emerald-50/80 rounded-2xl border border-emerald-200 text-left text-xs space-y-2 text-emerald-950">
                        <div class="font-bold flex items-center gap-1.5 text-emerald-900">
                            <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Langkah Selanjutnya:
                        </div>
                        <ol class="list-decimal list-inside space-y-1 text-emerald-900 leading-relaxed font-medium">
                            <li>Buka kotak masuk (inbox) atau folder spam pada Gmail Anda.</li>
                            <li>Buka email dari <strong>SIARSIP MIC Samarinda</strong>.</li>
                            <li>Klik tombol <strong>"Atur Ulang Kata Sandi Saya"</strong> di dalam email tersebut untuk membuat kata sandi baru.</li>
                        </ol>
                    </div>

                    <div class="space-y-3 pt-2">
                        <a href="https://mail.google.com" target="_blank" class="w-full py-3 px-4 text-sm font-bold rounded-xl text-white bg-gradient-to-r from-teal-700 to-emerald-700 hover:from-teal-800 hover:to-emerald-800 shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            <span>Buka Gmail Sekarang &rarr;</span>
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex w-full py-2.5 px-4 text-xs font-bold rounded-xl text-slate-700 bg-slate-100 hover:bg-slate-200 transition-all items-center justify-center">
                            Kembali ke Halaman Login
                        </a>
                    </div>
                </div>

            @else

                <!-- FORM INPUT EMAIL -->
                <!-- Logo & Brand Header -->
                <div class="text-center mb-6">
                    <div class="inline-block relative mb-3.5 p-2.5 bg-white rounded-2xl shadow-sm border border-brand-200">
                        <img src="{{ asset('images/logo-mic.png') }}" 
                             onerror="this.onerror=null; this.src='{{ asset('images/logo-placeholder.svg') }}';" 
                             alt="Logo MIC" 
                             class="h-16 w-16 object-contain mx-auto"
                             style="width: 64px; height: 64px; max-width: 64px; max-height: 64px; object-fit: contain;">
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Lupa Kata Sandi?
                    </h1>
                    <p class="text-xs text-slate-500 font-medium mt-1">
                        Masukkan email Anda untuk menerima tautan atur ulang kata sandi
                    </p>
                </div>

                <!-- Error Alerts -->
                @if($errors->any())
                    <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                        <div class="font-bold mb-1 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-rose-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            Permintaan Tidak Dapat Diproses
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alamat Email Terdaftar
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autocomplete="email"
                                   autofocus
                                   placeholder="nama@email.com" 
                                   class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition-all text-slate-900">
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1.5 leading-relaxed">
                            Pastikan alamat email sesuai dengan email akun guru yang Anda daftarkan di madrasah.
                        </p>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3 px-4 text-sm font-bold rounded-xl text-white bg-gradient-to-r from-brand-700 via-teal-600 to-cyan-600 hover:from-brand-800 hover:to-teal-700 shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2">
                            <span>Kirim Tautan Atur Ulang Sandi</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center pt-4 border-t border-slate-100">
                    <p class="text-xs text-slate-500">
                        Sudah ingat kata sandi Anda? 
                        <a href="{{ route('login') }}" class="font-bold text-brand-600 hover:text-brand-700 transition-colors">
                            Masuk Sekarang
                        </a>
                    </p>
                </div>

            @endif
        </div>
    </div>

</body>
</html>
