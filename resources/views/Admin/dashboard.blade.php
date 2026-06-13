<x-layouts.admin title="Dashboard">

{{-- Welcome Banner --}}
<div class="relative overflow-hidden rounded-2xl mb-6 bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-700 p-7">
    <div class="absolute inset-0 opacity-10"
         style="background-image:linear-gradient(rgba(255,255,255,0.08) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.08) 1px,transparent 1px);background-size:30px 30px;"></div>
    <div class="absolute -right-16 -top-16 w-56 h-56 rounded-full bg-white/5 blur-3xl"></div>
    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-white">Selamat Datang, {{ auth()->user()->name }} 👋</h2>
            <p class="text-blue-200 text-sm mt-1">Ekosistem sekolah berjalan lancar. Model AI NeuroPath aktif memproses data pembelajaran.</p>
        </div>
        <button class="flex-shrink-0 flex items-center gap-2 bg-white/15 hover:bg-white/25 text-white text-sm font-semibold px-4 py-2.5 rounded-xl border border-white/20 transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Generate Daily Report
        </button>
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

    <div class="np-card stat-card p-5">
        <div class="flex items-start justify-between mb-4">
            <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest">Total Users</p>
            <div class="w-8 h-8 rounded-lg bg-blue-500/15 border border-blue-500/20 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-white tabular-nums">{{ $totalUsers > 0 ? number_format($totalUsers) : '--' }}</p>
        <p class="text-xs text-slate-500 mt-1.5"><span class="text-blue-400">Siswa + Guru</span> terdaftar</p>
    </div>

    <div class="np-card stat-card p-5">
        <div class="flex items-start justify-between mb-4">
            <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest">Total Siswa</p>
            <div class="w-8 h-8 rounded-lg bg-indigo-500/15 border border-indigo-500/20 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-white tabular-nums">{{ $totalStudents > 0 ? number_format($totalStudents) : '--' }}</p>
        <p class="text-xs text-slate-500 mt-1.5"><span class="text-indigo-400">Siswa aktif</span> di ekosistem</p>
    </div>

    <div class="np-card stat-card p-5">
        <div class="flex items-start justify-between mb-4">
            <p class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest">Total Guru</p>
            <div class="w-8 h-8 rounded-lg bg-emerald-500/15 border border-emerald-500/20 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-white tabular-nums">{{ $totalTeachers > 0 ? number_format($totalTeachers) : '--' }}</p>
        <p class="text-xs text-slate-500 mt-1.5"><span class="text-emerald-400">Tenaga pengajar</span> aktif</p>
    </div>
</div>

{{-- Bottom Row --}}
<div class="grid grid-cols-1 lg:grid-cols-5 gap-4">

    {{-- Chart --}}
    <div class="lg:col-span-3 np-card p-5">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-sm font-semibold text-white">Registrasi Pengguna</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pendaftaran per bulan (tahun ini)</p>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-blue-500/20 text-blue-400 text-xs font-medium border border-blue-500/20">Tahunan</span>
        </div>
        <div class="relative h-48">
            <canvas id="engagementChart"></canvas>
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="lg:col-span-2 np-card p-5">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-sm font-semibold text-white">Registrasi Terbaru</h3>
            <a href="{{ route('admin.users.index') }}" class="text-xs text-blue-400 hover:text-blue-300 font-medium transition-colors">Lihat Semua →</a>
        </div>
        <div class="space-y-3">
            @forelse($recentUsers as $user)
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center text-xs font-bold
                    {{ $user->role === 'guru' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-blue-500/20 text-blue-400 border border-blue-500/30' }}">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-slate-200 truncate">{{ $user->name }}</p>
                    <p class="text-[10px] text-slate-500 truncate">{{ $user->school }}</p>
                </div>
                @if($user->role === 'guru')
                    <span class="badge-guru text-[10px] px-2 py-0.5">Guru</span>
                @else
                    <span class="badge-siswa text-[10px] px-2 py-0.5">Siswa</span>
                @endif
            </div>
            @empty
            <p class="text-xs text-slate-600 text-center py-6">Belum ada pengguna terdaftar</p>
            @endforelse
        </div>
        <div class="mt-5 pt-4 border-t border-[#1e3a5f25] flex items-center justify-between">
            <span class="text-xs text-slate-500">Status Sistem</span>
            <div class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="text-xs text-emerald-400 font-medium">Operational</span>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('engagementChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            datasets: [{
                label: 'Pengguna Baru',
                data: [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0],
                backgroundColor: 'rgba(59,130,246,0.15)',
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111827', borderColor: 'rgba(59,130,246,0.3)',
                    borderWidth: 1, titleColor: '#94a3b8', bodyColor: '#f1f5f9',
                    padding: 10, cornerRadius: 8,
                }
            },
            scales: {
                x: { grid: { display: false }, border: { display: false }, ticks: { color: '#475569', font: { size: 11 } } },
                y: { grid: { color: 'rgba(30,58,95,0.2)' }, border: { display: false }, ticks: { color: '#475569', font: { size: 11 } } }
            }
        }
    });
});
</script>

</x-layouts.admin>
