@extends('layouts.admin')

@section('title', 'Log Aktivitas Login & Logout')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Log Aktivitas Pengguna</h1>
            <p class="text-sm text-slate-500 mt-0.5">Pemantauan dan pelacakan riwayat waktu masuk (login) dan keluar (logout) sistem untuk Admin dan Guru.</p>
        </div>
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-teal-50 text-teal-800 border border-teal-200 text-xs font-bold">
            <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
            <span>Hanya Dapat Dilihat oleh Admin</span>
        </div>
    </div>

    <!-- Stats Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Login Hari Ini -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 border border-emerald-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Login Hari Ini</p>
                <h3 class="text-2xl font-black text-slate-900 mt-0.5">{{ number_format($stats['today_logins']) }}</h3>
            </div>
        </div>

        <!-- Logout Hari Ini -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0 border border-slate-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Logout Hari Ini</p>
                <h3 class="text-2xl font-black text-slate-900 mt-0.5">{{ number_format($stats['today_logouts']) }}</h3>
            </div>
        </div>

        <!-- Total Sesi Admin -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 border border-teal-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Aktivitas Admin</p>
                <h3 class="text-2xl font-black text-slate-900 mt-0.5">{{ number_format($stats['admin_activities']) }}</h3>
            </div>
        </div>

        <!-- Total Sesi Guru -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-2xs flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-cyan-50 text-cyan-700 flex items-center justify-center shrink-0 border border-cyan-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Aktivitas Guru</p>
                <h3 class="text-2xl font-black text-slate-900 mt-0.5">{{ number_format($stats['guru_activities']) }}</h3>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-2xs">
        <form action="{{ route('admin.activity-logs.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Pencarian</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" 
                           name="q" 
                           value="{{ request('q') }}" 
                           placeholder="Cari nama, username, atau alamat IP..." 
                           class="w-full pl-10 pr-4 py-2.5 text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                </div>
            </div>

            <!-- Role Filter -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Peran (Role)</label>
                <select name="role" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                    <option value="ALL">Semua Peran</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="guru" {{ request('role') === 'guru' ? 'selected' : '' }}>Guru / Tenaga Pendidik</option>
                </select>
            </div>

            <!-- Action Filter -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Jenis Aktivitas</label>
                <div class="flex items-center gap-2">
                    <select name="action" class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500">
                        <option value="ALL">Semua Aktivitas</option>
                        <option value="login" {{ request('action') === 'login' ? 'selected' : '' }}>Masuk (Login)</option>
                        <option value="logout" {{ request('action') === 'logout' ? 'selected' : '' }}>Keluar (Logout)</option>
                    </select>
                    <button type="submit" class="px-4 py-2.5 text-xs font-bold rounded-xl text-white bg-brand-700 hover:bg-brand-800 transition-colors shadow-2xs shrink-0">
                        Filter
                    </button>
                    @if(request()->hasAny(['q', 'role', 'action']))
                        <a href="{{ route('admin.activity-logs.index') }}" class="px-3 py-2.5 text-xs font-semibold rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors shrink-0" title="Reset Filter">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Table of Activity Logs -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 uppercase text-[11px] tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 w-12 text-center">No</th>
                        <th class="py-3.5 px-4 min-w-[170px]">Waktu Aktivitas</th>
                        <th class="py-3.5 px-4 min-w-[200px]">Nama Pengguna</th>
                        <th class="py-3.5 px-4 text-center">Peran</th>
                        <th class="py-3.5 px-4 text-center">Aktivitas</th>
                        <th class="py-3.5 px-4">Alamat IP</th>
                        <th class="py-3.5 px-4 min-w-[200px]">Perangkat / Browser</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($logs as $idx => $log)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- No -->
                            <td class="py-4 px-4 text-center font-mono text-xs text-slate-400">
                                {{ $logs->firstItem() + $idx }}
                            </td>

                            <!-- Waktu Aktivitas -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900 text-xs">
                                    {{ $log->created_at->translatedFormat('d M Y, H:i:s') }} WIB
                                </div>
                                <div class="text-[11px] text-slate-400">
                                    {{ $log->created_at->diffForHumans() }}
                                </div>
                            </td>

                            <!-- Nama & Username -->
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-900 text-sm">
                                    {{ $log->name ?? ($log->user?->name ?? 'Pengguna') }}
                                </div>
                                <div class="text-[11px] text-teal-800 font-mono font-semibold flex items-center gap-1">
                                    <span>@</span>{{ $log->username ?? ($log->user?->username ?? '-') }}
                                </div>
                            </td>

                            <!-- Peran (Role) -->
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                @if($log->role === 'admin')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-800 border border-teal-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-teal-600"></span>
                                        Administrator
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-cyan-50 text-cyan-800 border border-cyan-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-cyan-600"></span>
                                        Guru
                                    </span>
                                @endif
                            </td>

                            <!-- Aktivitas (Login / Logout) -->
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                @if($log->action === 'login')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-800 border border-emerald-300 shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                        </svg>
                                        LOGIN (Masuk)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-slate-100 text-slate-700 border border-slate-300 shadow-2xs">
                                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        LOGOUT (Keluar)
                                    </span>
                                @endif
                            </td>

                            <!-- Alamat IP -->
                            <td class="py-4 px-4 font-mono text-xs text-slate-700 whitespace-nowrap">
                                <span class="px-2 py-0.5 bg-slate-100 rounded-md border border-slate-200 font-semibold">
                                    {{ $log->ip_address ?? '127.0.0.1' }}
                                </span>
                            </td>

                            <!-- Perangkat / User Agent -->
                            <td class="py-4 px-4 text-xs text-slate-500 max-w-xs truncate" title="{{ $log->user_agent }}">
                                @php
                                    $ua = $log->user_agent ?? '';
                                    $browser = 'Browser';
                                    if (str_contains($ua, 'Edg')) $browser = 'Microsoft Edge';
                                    elseif (str_contains($ua, 'Chrome')) $browser = 'Google Chrome';
                                    elseif (str_contains($ua, 'Firefox')) $browser = 'Mozilla Firefox';
                                    elseif (str_contains($ua, 'Safari')) $browser = 'Apple Safari';
                                    elseif (str_contains($ua, 'Opera') || str_contains($ua, 'OPR')) $browser = 'Opera';

                                    $os = 'Unknown OS';
                                    if (str_contains($ua, 'Windows')) $os = 'Windows';
                                    elseif (str_contains($ua, 'Android')) $os = 'Android';
                                    elseif (str_contains($ua, 'iPhone') || str_contains($ua, 'iPad')) $os = 'iOS';
                                    elseif (str_contains($ua, 'Macintosh')) $os = 'macOS';
                                    elseif (str_contains($ua, 'Linux')) $os = 'Linux';
                                @endphp
                                <div class="font-semibold text-slate-800 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span>{{ $browser }} pada {{ $os }}</span>
                                </div>
                                <div class="text-[10px] text-slate-400 truncate mt-0.5">
                                    {{ $ua ?: '-' }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                <svg class="w-12 h-12 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="font-semibold text-sm text-slate-600">Belum ada catatan aktivitas login/logout.</p>
                                <p class="text-xs text-slate-400 mt-0.5">Aktivitas masuk dan keluar dari Admin serta Guru akan otomatis tercatat di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-slate-200 bg-slate-50">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

