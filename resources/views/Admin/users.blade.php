<x-layouts.admin title="User Management">

{{-- Page Header --}}
<div class="flex items-start justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-white">User Management</h1>
        <p class="text-sm text-slate-500 mt-0.5">Kelola akun siswa dan guru di seluruh ekosistem sekolah.</p>
    </div>
    <a href="{{ route('admin.users.index') }}"
       class="np-btn-primary text-sm px-4 py-2.5">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Refresh
    </a>
</div>

{{-- Filters & Search --}}
<div class="np-card p-4 mb-4">
    <form method="GET" action="{{ route('admin.users.index') }}" id="filterForm">
        <div class="flex flex-col sm:flex-row gap-3">

            {{-- Search --}}
            <div class="relative flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari nama, nomor induk, atau email..."
                       class="np-input pl-9 text-sm">
            </div>

            {{-- Filter by school --}}
            <select name="school"
                    onchange="document.getElementById('filterForm').submit()"
                    class="np-input text-sm w-full sm:w-48 cursor-pointer">
                <option value="">Semua Sekolah</option>
                @foreach($schools as $s)
                    <option value="{{ $s }}" {{ $school === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>

            <button type="submit" class="np-btn-primary px-5 py-2.5 text-sm whitespace-nowrap">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                Cari
            </button>

            @if($search || $school || $role)
            <a href="{{ route('admin.users.index') }}" class="np-btn-ghost px-4 py-2.5 text-sm whitespace-nowrap">
                Reset
            </a>
            @endif
        </div>
    </form>
</div>

{{-- Role Tabs --}}
<div class="flex items-center gap-1 mb-4">
    @php
        $tabs = [
            ['label' => 'Semua', 'value' => '', 'count' => $users->total()],
            ['label' => 'Siswa', 'value' => 'siswa'],
            ['label' => 'Guru', 'value' => 'guru'],
        ];
    @endphp
    @foreach($tabs as $tab)
    <a href="{{ route('admin.users.index', array_merge(request()->except('role','page'), $tab['value'] ? ['role' => $tab['value']] : [])) }}"
       class="px-3.5 py-1.5 rounded-xl text-sm font-medium border transition-all
           {{ ($role ?? '') === $tab['value']
               ? 'bg-blue-500/20 text-blue-400 border-blue-500/30'
               : 'text-slate-500 border-[#1e3a5f30] hover:text-slate-300 hover:bg-[#1a2235]' }}">
        {{ $tab['label'] }}
    </a>
    @endforeach

    <span class="ml-auto text-xs text-slate-600">
        Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna
    </span>
</div>

{{-- Table --}}
<div class="np-card overflow-hidden" x-data="{ confirmId: null, confirmName: '' }">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-[#1e3a5f30]">
                    <th class="text-left text-[10px] font-semibold text-slate-500 uppercase tracking-widest px-5 py-3.5">Nama</th>
                    <th class="text-left text-[10px] font-semibold text-slate-500 uppercase tracking-widest px-5 py-3.5">Nomor Induk</th>
                    <th class="text-left text-[10px] font-semibold text-slate-500 uppercase tracking-widest px-5 py-3.5">Sekolah</th>
                    <th class="text-left text-[10px] font-semibold text-slate-500 uppercase tracking-widest px-5 py-3.5">Role</th>
                    <th class="text-right text-[10px] font-semibold text-slate-500 uppercase tracking-widest px-5 py-3.5">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr class="np-table-row">
                    {{-- Name --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center text-xs font-bold
                                {{ $user->role === 'guru'
                                    ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/25'
                                    : 'bg-blue-500/15 text-blue-400 border border-blue-500/25' }}">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-100 truncate">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500 truncate">{{ $user->email }}</p>
                            </div>
                        </div>
                    </td>

                    {{-- Nomor Induk --}}
                    <td class="px-5 py-4">
                        <span class="text-sm text-slate-300 font-mono">{{ $user->nomor_induk }}</span>
                    </td>

                    {{-- School --}}
                    <td class="px-5 py-4">
                        <span class="text-sm text-slate-400">{{ $user->school }}</span>
                    </td>

                    {{-- Role badge --}}
                    <td class="px-5 py-4">
                        @if($user->role === 'guru')
                            <span class="badge-guru">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Guru
                            </span>
                        @elseif($user->role === 'siswa')
                            <span class="badge-siswa">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                                </svg>
                                Siswa
                            </span>
                        @else
                            <span class="badge-admin">Admin</span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-2">
                            @if($user->role !== 'admin')
                            <button
                                type="button"
                                @click="confirmId = {{ $user->id }}; confirmName = '{{ addslashes($user->name) }}'"
                                class="flex items-center gap-1.5 text-xs font-medium px-3 py-1.5 rounded-lg border transition-all
                                    {{ $user->role === 'siswa'
                                        ? 'text-emerald-400 border-emerald-500/25 bg-emerald-500/10 hover:bg-emerald-500/20'
                                        : 'text-blue-400 border-blue-500/25 bg-blue-500/10 hover:bg-blue-500/20' }}">
                                @if($user->role === 'siswa')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                                    </svg>
                                    Jadikan Guru
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                                    </svg>
                                    Jadikan Siswa
                                @endif
                            </button>
                            @else
                            <span class="text-xs text-slate-600 px-3 py-1.5 rounded-lg border border-[#1e3a5f20] flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                Protected
                            </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-16 text-center">
                        <div class="flex flex-col items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <p class="text-sm text-slate-500 font-medium">No users available</p>
                            <p class="text-xs text-slate-600">Sistem database pengguna masih kosong.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
    <div class="px-5 py-3.5 border-t border-[#1e3a5f25] flex items-center justify-between">
        <p class="text-xs text-slate-500">
            Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} pengguna
        </p>
        <div class="flex items-center gap-1">
            {{-- Prev --}}
            @if($users->onFirstPage())
                <span class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-700 border border-[#1e3a5f20] cursor-not-allowed">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </span>
            @else
                <a href="{{ $users->previousPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 border border-[#1e3a5f30] hover:bg-[#1a2235] hover:text-white transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </a>
            @endif

            {{-- Page numbers --}}
            @foreach($users->getUrlRange(max(1, $users->currentPage()-2), min($users->lastPage(), $users->currentPage()+2)) as $page => $url)
                @if($page === $users->currentPage())
                    <span class="w-8 h-8 flex items-center justify-center rounded-lg text-sm font-semibold text-white bg-blue-600 border border-blue-500">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-sm text-slate-400 border border-[#1e3a5f30] hover:bg-[#1a2235] hover:text-white transition-all">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Next --}}
            @if($users->hasMorePages())
                <a href="{{ $users->nextPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 border border-[#1e3a5f30] hover:bg-[#1a2235] hover:text-white transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            @else
                <span class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-700 border border-[#1e3a5f20] cursor-not-allowed">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </span>
            @endif
        </div>
    </div>
    @endif

    {{-- Confirm Modal --}}
    <div x-show="confirmId !== null"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm"
         style="display:none;"
         @keydown.escape.window="confirmId = null">

        <div class="np-card w-full max-w-sm mx-4 p-6 shadow-2xl"
             @click.outside="confirmId = null">
            <div class="w-10 h-10 rounded-full bg-blue-500/20 border border-blue-500/30 flex items-center justify-center mx-auto mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h3 class="text-base font-bold text-white text-center mb-1">Konfirmasi Perubahan Role</h3>
            <p class="text-sm text-slate-400 text-center mb-6">
                Ubah role pengguna <span class="text-white font-semibold" x-text="confirmName"></span>?
                Tindakan ini tidak dapat dibatalkan secara otomatis.
            </p>
            <div class="flex gap-3">
                <button type="button"
                        @click="confirmId = null"
                        class="flex-1 np-btn-ghost py-2.5 text-sm justify-center">
                    Batal
                </button>
                <form :action="`/admin/users/${confirmId}/role`" method="POST" class="flex-1">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="np-btn-primary w-full py-2.5 text-sm justify-center">
                        Ya, Ubah Role
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

</x-layouts.admin>
