<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login — NeuroPath AI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }

        /* Animated grid background */
        .grid-bg {
            background-color: #0a0f1e;
            background-image:
                linear-gradient(rgba(59,130,246,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59,130,246,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Glow orbs */
        .orb {
            position: absolute;
            border-radius: 9999px;
            filter: blur(80px);
            pointer-events: none;
            animation: orb-pulse 8s ease-in-out infinite;
        }
        .orb-1 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, #3b82f618 0%, transparent 70%);
            top: -100px; left: -100px;
            animation-delay: 0s;
        }
        .orb-2 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, #6366f115 0%, transparent 70%);
            bottom: -80px; right: -80px;
            animation-delay: 3s;
        }
        @keyframes orb-pulse {
            0%, 100% { opacity: 0.5; transform: scale(1); }
            50%       { opacity: 1;   transform: scale(1.1); }
        }

        /* Login card shimmer border */
        .login-card {
            background: linear-gradient(145deg, #111827, #0d1424);
            border: 1px solid #1e3a5f40;
            position: relative;
            overflow: hidden;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #3b82f650, transparent);
        }

        .input-icon-wrap { position: relative; }
        .input-icon-wrap .icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #475569;
            width: 16px; height: 16px;
            pointer-events: none;
        }
        .input-with-icon {
            padding-left: 42px !important;
        }
        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #475569;
            cursor: pointer;
            transition: color 0.15s;
        }
        .toggle-pw:hover { color: #94a3b8; }
    </style>
</head>
<body class="admin-body grid-bg min-h-screen flex items-center justify-center relative overflow-hidden">

    {{-- Background orbs --}}
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>

    <div class="relative z-10 w-full max-w-md px-4">

        {{-- Logo + brand --}}
        <div class="flex flex-col items-center mb-8">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center mb-4 glow-accent">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
            </div>
            <h1 class="text-xl font-bold text-white tracking-tight">NeuroPath AI</h1>
            <p class="text-sm text-slate-500 mt-0.5">Admin Portal — School Ecosystem</p>
        </div>

        {{-- Login card --}}
        <div class="login-card rounded-2xl p-8 shadow-2xl">

            <div class="mb-6">
                <h2 class="text-base font-semibold text-white">Selamat Datang Kembali</h2>
                <p class="text-sm text-slate-500 mt-0.5">Masuk ke panel administrasi NeuroPath AI</p>
            </div>

            {{-- Error messages --}}
            @if ($errors->any())
            <div class="mb-5 flex items-start gap-3 px-4 py-3 rounded-xl bg-red-900/25 border border-red-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    @foreach ($errors->all() as $error)
                        <p class="text-sm text-red-400">{{ $error }}</p>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Session status --}}
            @if (session('status'))
            <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-900/25 border border-emerald-500/30 text-emerald-400 text-sm">
                {{ session('status') }}
            </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" x-data="{ showPass: false }">
                @csrf

                {{-- Nomor Induk --}}
                <div class="mb-4">
                    <label for="nomor_induk" class="block text-sm font-medium text-slate-300 mb-2">
                        Nomor Induk
                    </label>
                    <div class="input-icon-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                        <input
                            id="nomor_induk"
                            name="nomor_induk"
                            type="text"
                            value="{{ old('nomor_induk') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Masukkan Nomor Induk Anda"
                            class="np-input input-with-icon {{ $errors->has('nomor_induk') ? 'border-red-500/50 focus:border-red-500' : '' }}"
                        >
                    </div>
                </div>

                {{-- Password --}}
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-2">
                        Password
                    </label>
                    <div class="input-icon-wrap">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <input
                            id="password"
                            name="password"
                            :type="showPass ? 'text' : 'password'"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="np-input input-with-icon pr-12 {{ $errors->has('password') ? 'border-red-500/50' : '' }}"
                        >
                        <button type="button" @click="showPass = !showPass" class="toggle-pw">
                            {{-- Eye open --}}
                            <svg x-show="!showPass" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            {{-- Eye closed --}}
                            <svg x-show="showPass" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" style="display:none">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Remember + Submit --}}
                <div class="flex items-center justify-between mb-5">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" id="remember"
                               class="w-3.5 h-3.5 rounded border-slate-600 bg-[#1a2235] text-blue-500 focus:ring-blue-500/30 focus:ring-1">
                        <span class="text-xs text-slate-400">Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="np-btn-primary w-full py-3 text-sm font-semibold rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Masuk sebagai Admin
                </button>
            </form>
        </div>

        {{-- Footer --}}
        <p class="text-center text-xs text-slate-700 mt-6">
            © {{ date('Y') }} NeuroPath AI · Secure Admin Portal
        </p>
    </div>
</body>
</html>
