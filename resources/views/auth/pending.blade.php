<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Berhasil - Repositori Akreditasi MIC Suryanata</title>
    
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
        .islamic-pattern {
            background-color: #0f172a;
            background-image: radial-gradient(rgba(20, 184, 166, 0.18) 1px, transparent 0);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="h-full flex items-center justify-center p-4 islamic-pattern text-slate-800">

    <div class="max-w-md w-full relative z-10">
        <!-- Card Container -->
        <div class="bg-white/95 backdrop-blur-md rounded-3xl border border-white/20 p-8 sm:p-10 shadow-2xl relative overflow-hidden text-center">
            <!-- Top Gradient Accent -->
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-brand-600 via-teal-500 to-cyan-400"></div>

            <!-- Icon -->
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-brand-50 mb-6 border-4 border-white shadow-sm">
                <svg class="w-10 h-10 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <!-- Content -->
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight mb-2">
                Registrasi Berhasil Diajukan!
            </h1>
            
            <div class="space-y-4 text-sm text-slate-600 leading-relaxed mb-8">
                <p>
                    Terima kasih telah mendaftar. Akun Anda saat ini berstatus <span class="font-bold text-amber-600">Menunggu Persetujuan (Pending)</span>.
                </p>
                <div class="p-4 bg-brand-50 rounded-xl border border-brand-100">
                    <p class="text-brand-800 font-medium text-xs">
                        Admin kami akan memverifikasi data dan foto KTP yang Anda unggah. 
                        <strong>Jika akun Anda sudah dikonfirmasi dan disetujui, kami akan memberitahukan Anda melalui Email.</strong>
                    </p>
                </div>
                <p>
                    Harap cek kotak masuk email Anda secara berkala.
                </p>
            </div>

            <!-- Back to Login Button -->
            <a href="{{ route('login') }}" class="inline-flex w-full py-3 px-4 text-sm font-bold rounded-xl text-white bg-slate-900 hover:bg-slate-800 shadow-md hover:shadow-lg transition-all items-center justify-center gap-2">
                Kembali ke Halaman Login
            </a>
        </div>
    </div>

</body>
</html>
