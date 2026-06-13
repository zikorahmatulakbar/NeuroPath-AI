<x-layouts.admin :title="$page">

<div class="flex flex-col items-center justify-center min-h-[60vh] text-center">
    <div class="w-16 h-16 rounded-2xl bg-[#1a2235] border border-[#1e3a5f30] flex items-center justify-center mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-blue-500/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
        </svg>
    </div>

    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 mb-4">
        <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>
        <span class="text-xs text-blue-400 font-medium">In Development</span>
    </div>

    <h1 class="text-2xl font-bold text-white mb-2">{{ $page }}</h1>
    <p class="text-sm text-slate-500 max-w-sm mb-8">
        Fitur ini sedang dalam pengembangan dan akan segera tersedia di ekosistem NeuroPath AI.
    </p>

    <a href="{{ route('admin.dashboard') }}" class="np-btn-ghost px-5 py-2.5 text-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali ke Dashboard
    </a>
</div>

</x-layouts.admin>
