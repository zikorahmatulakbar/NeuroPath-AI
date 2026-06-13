<!DOCTYPE html>
<html lang="en">

<head lang="id" data-theme="dark">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description"
        content="TalentaMap — Platform pemetaan potensi dan pengembangan diri siswa SMA berbasis AI. Kenali kecerdasan, temukan passion, raih karir impianmu.">
    <title>NeuroPath-AI</title>

    <script>
        if (localStorage.getItem('theme')) {
            document.documentElement.setAttribute('data-theme', localStorage.getItem('theme'));
        } else {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-900 dark:bg-zinc-950 dark:text-zinc-50 transition-colors duration-200">

    <nav class="navbar fixed top-0 left-0 right-0 z-[500] px-5 py-[18px] md:px-10 xl:px-[72px] flex justify-between items-center transition-all duration-350 ease-in-out" id="navbar">
        <div class="font-heading text-2xl font-extrabold bg-linear-to-br from-violet-400 to-teal-400 bg-clip-text text-transparent tracking-[-0.03em]">
            TalentaMap
        </div>
        <div class="hidden md:flex items-center gap-2">
            <a href="#fitur" class="text-slate-400 text-sm font-medium px-4 py-2 rounded-8px transition-colors duration-150 hover:text-white hover:bg-white/5">Fitur</a>
            <a href="#cara-kerja" class="text-slate-400 text-sm font-medium px-4 py-2 rounded-8px transition-colors duration-150 hover:text-white hover:bg-white/5">Cara Kerja</a>
            <a href="#testimoni" class="text-slate-400 text-sm font-medium px-4 py-2 rounded-8px transition-colors duration-150 hover:text-white hover:bg-white/5">Testimoni</a>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-[22px] py-2.5 rounded-md font-body text-sm font-semibold cursor-pointer transition-all duration-180 ease-in-out whitespace-nowrap leading-none bg-transparent text-slate-400 border border-transparent hover:text-white hover:bg-white/5">Masuk</a>
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-[22px] py-2.5 rounded-md font-body text-sm font-semibold cursor-pointer transition-all duration-180 ease-in-out whitespace-nowrap leading-none bg-gradient-to-br from-violet-600 to-violet-800 text-white shadow-[0_4px_20px_rgba(124,58,237,0.35)] hover:-translate-y-0.5 hover:shadow-[0_8px_30px_rgba(124,58,237,0.5)] hover:from-violet-400 hover:to-violet-600">Daftar Gratis</a>
        </div>
    </nav>

    <main class="overflow-x-hidden">

        <section class="hero relative min-height-[100vh] pt-[90px] pb-12 px-5 md:pt-[100px] md:pb-16 md:px-8 lg:pt-[120px] lg:pb-20 lg:px-[72px] flex flex-col lg:flex-row items-center gap-16 lg:gap-[72px] max-w-[1280px] mx-auto overflow-hidden" id="hero">
            <div class="hero-bg-glow absolute w-[800px] h-[800px] bg-[radial-gradient(circle,rgba(124,58,237,0.12)_0%,transparent_65%)] -top-[200px] -left-[200px] pointer-events-none z-0"></div>
            <div class="hero-content flex-1 max-w-full lg:max-w-[580px] relative z-[1] reveal">
                <div class="hero-badge inline-flex items-center px-4 py-1.5 rounded-[20px] bg-violet-600/12 text-violet-400 text-xs font-medium border border-violet-600/30 mb-7 tracking-wide">
                    Untuk Siswa SMA Indonesia
                </div>
            
                <h1 class="hero-title text-[36px] sm:text-[40px] md:text-[5vw] xl:text-[68px] font-heading font-bold leading-[1.04] mb-6 tracking-[-0.03em] text-white">
                    Temukan <span class="bg-gradient-to-r from-violet-400 to-teal-400 bg-clip-text text-transparent">Potensi Terbaikmu</span> Sebelum Terlambat
                </h1>
                <p class="hero-subtitle text-lg text-slate-400 leading-[1.75] mb-10 max-w-[480px]">
                    Platform pemetaan potensi berbasis ilmu pengetahuan untuk siswa SMA. Kenali kecerdasan majemuk, gaya belajar, dan jalur karir terbaikmu dengan teknologi AI.
                </p>
                <div class="hero-cta flex flex-col sm:flex-row gap-4 flex-wrap mb-8">
                    <a href="#" class="ripple inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-[10px] font-body text-base font-semibold cursor-pointer transition-all duration-180 ease-in-out whitespace-nowrap leading-none bg-gradient-to-br from-violet-600 to-violet-800 text-white shadow-[0_4px_20px_rgba(124,58,237,0.35)] hover:-translate-y-0.5 hover:shadow-[0_8px_30px_rgba(124,58,237,0.5)] hover:from-violet-400 hover:to-violet-600">Mulai Gratis Sekarang</a>
                    <a href="#cara-kerja" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-[10px] font-body text-base font-semibold cursor-pointer transition-all duration-180 ease-in-out whitespace-nowrap leading-none bg-white/[0.06] text-white border border-slate-800 hover:bg-white/10 hover:border-slate-500">Lihat Cara Kerja</a>
                </div>
                <div class="hero-trust flex items-center gap-3 flex-wrap text-xs text-slate-500">
                    <span class="trust-item">Gratis untuk semua siswa</span>
                    <span class="trust-sep opacity-40">&#183;</span>
                    <span class="trust-item">Berbasis riset ilmiah</span>
                    <span class="trust-sep opacity-40">&#183;</span>
                    <span class="trust-item">AI Konselor Karir</span>
                </div>
            </div>

            {{--  --}}
            <div class="hero-visual flex-1 relative z-[1] flex items-center justify-center min-h-[460px] w-full reveal reveal-right">
            
            <div class="hero-card-float hidden md:block absolute bg-slate-900/92 backdrop-blur-[16px] border border-white/5 rounded-14px p-[14px_18px] shadow-[0_8px_32px_rgba(0,0,0,0.4)] animate-[float_6s_ease-in-out_infinite] top-5 -left-[60px] min-w-[200px]">
                <div class="float-label text-[11px] text-slate-500 mb-1.5 tracking-wider">Kecerdasan Linguistik</div>
                <div class="float-bar h-1.5 bg-slate-800 rounded-[3px] overflow-hidden mb-1.5">
                <div class="float-bar-fill h-100% bg-gradient-to-r from-violet-600 to-teal-600 rounded-[3px]" style="width:82%"></div>
                </div>
                <div class="float-score font-heading text-base text-white">82 / 100</div>
            </div>

            <div class="hero-img-wrapper w-full max-w-[520px] rounded-24px overflow-hidden border border-slate-800 shadow-[0_24px_64px_rgba(0,0,0,0.5),0_0_80px_rgba(124,58,237,0.08)] relative">
                <div class="hero-img-placeholder w-full h-[380px] bg-gradient-to-br from-violet-600/10 to-teal-600/10 flex items-center justify-center overflow-hidden">
                <div class="hero-img-inner w-full h-full">
                    <img src="{{ asset('images/hero_dashboard.png') }}" alt="TalentaMap dashboard ilustrasi" loading="lazy" class="w-full h-full object-cover">
                </div>
                </div>
            </div>

            <div class="hero-card-float hidden md:block absolute bg-slate-900/92 backdrop-blur-[16px] border border-white/5 rounded-14px p-[14px_18px] shadow-[0_8px_32px_rgba(0,0,0,0.4)] animate-[float_6s_ease-in-out_infinite] bottom-[60px] -left-[80px] min-w-[180px] [animation-delay:2s]">
                <div class="float-label text-[11px] text-slate-500 mb-1.5 tracking-wider">Rekomendasi Karir</div>
                <div class="float-career-list flex gap-1.5 flex-wrap">
                <span class="career-tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-slate-900 border border-slate-800 text-slate-400">Jurnalis</span>
                <span class="career-tag active text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/20 border-violet-600 text-violet-400">Pengacara</span>
                <span class="career-tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-slate-900 border border-slate-800 text-slate-400">Penulis</span>
                </div>
            </div>

            <div class="hero-card-float hidden md:block absolute bg-slate-900/92 backdrop-blur-[16px] border border-white/5 rounded-14px p-[14px_18px] shadow-[0_8px_32px_rgba(0,0,0,0.4)] animate-[float3_6s_ease-in-out_infinite] top-1/2 -right-[30px] -translate-y-1/2 [animation-delay:4s]">
                <div class="float-streak font-heading text-sm font-bold bg-gradient-to-br from-amber-500 to-amber-300 bg-clip-text text-transparent whitespace-nowrap">
                &#9733; 15 Hari Streak
                </div>
            </div>

            </div>
        </section>

        <section class="stats-section bg-slate-950 py-[70px] px-5 md:px-10 lg:py-20 lg:px-[72px] border-t border-b border-slate-800" id="stats">
            <div class="stats-grid flex flex-col md:flex-row justify-center gap-8 md:gap-20 max-w-[960px] mx-auto flex-wrap">
            
            <div class="stat-big text-center flex-1 reveal">
                <div class="stat-big-top flex items-baseline justify-center gap-0.5">
                <span class="stat-big-number font-heading text-[44px] md:text-[5vw] lg:text-[60px] font-bold bg-gradient-to-br from-violet-400 to-teal-400 bg-clip-text text-transparent leading-none counter" data-target="2000">0</span>
                <span class="stat-big-suffix font-heading text-[24px] md:text-[3vw] lg:text-[36px] bg-gradient-to-br from-violet-400 to-teal-400 bg-clip-text text-transparent">+</span>
                </div>
                <div class="stat-big-label text-slate-400 text-[15px] mt-2.5">Siswa Aktif</div>
            </div>
            
            <div class="stat-big text-center flex-1 reveal" style="animation-delay:.1s">
                <div class="stat-big-top flex items-baseline justify-center gap-0.5">
                <span class="stat-big-number font-heading text-[44px] md:text-[5vw] lg:text-[60px] font-bold bg-gradient-to-br from-violet-400 to-teal-400 bg-clip-text text-transparent leading-none counter" data-target="48">0</span>
                </div>
                <div class="stat-big-label text-slate-400 text-[15px] mt-2.5">Sekolah Bergabung</div>
            </div>

            <div class="stat-big text-center flex-1 reveal" style="animation-delay:.2s">
                <div class="stat-big-top flex items-baseline justify-center gap-0.5">
                <span class="stat-big-number font-heading text-[44px] md:text-[5vw] lg:text-[60px] font-bold bg-gradient-to-br from-violet-400 to-teal-400 bg-clip-text text-transparent leading-none counter" data-target="12">0</span>
                <span class="stat-big-suffix font-heading text-[24px] md:text-[3vw] lg:text-[36px] bg-gradient-to-br from-violet-400 to-teal-400 bg-clip-text text-transparent">K+</span>
                </div>
                <div class="stat-big-label text-slate-400 text-[15px] mt-2.5">Tes Diselesaikan</div>
            </div>

            <div class="stat-big text-center flex-1 reveal" style="animation-delay:.3s">
                <div class="stat-big-top flex items-baseline justify-center gap-0.5">
                <span class="stat-big-number font-heading text-[44px] md:text-[5vw] lg:text-[60px] font-bold bg-gradient-to-br from-violet-400 to-teal-400 bg-clip-text text-transparent leading-none counter" data-target="94">0</span>
                <span class="stat-big-suffix font-heading text-[24px] md:text-[3vw] lg:text-[36px] bg-gradient-to-br from-violet-400 to-teal-400 bg-clip-text text-transparent">%</span>
                </div>
                <div class="stat-big-label text-slate-400 text-[15px] mt-2.5">Kepuasan Pengguna</div>
            </div>

            </div>
        </section>

        <section class="features-section py-[60px] px-5 md:py-20 md:px-10 lg:py-[100px] lg:px-[72px] max-w-[1280px] mx-auto" id="fitur">
            <div class="section-header text-center mb-14 reveal">
            <div class="section-label inline-block text-[12px] font-semibold tracking-[0.12em] uppercase text-violet-400 mb-4 px-[14px] py-[5px] bg-violet-600/10 rounded-[20px] border border-violet-600/25">Fitur Utama</div>
            <h2 class="section-title text-3xl font-bold text-white">Semua yang Kamu Butuhkan untuk <span class="bg-gradient-to-r from-violet-400 to-teal-400 bg-clip-text text-transparent">Berkembang Maksimal</span></h2>
            <p class="section-subtitle text-slate-400 text-lg leading-[1.7] max-w-[560px] mx-auto mt-4">Dari pemetaan potensi hingga rekomendasi karir yang dipersonalisasi — TalentaMap hadir sebagai teman belajar terbaikmu.</p>
            </div>

            <div class="features-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <div class="feature-card bg-slate-900 border border-slate-800 rounded-xl p-8 relative overflow-hidden transition-all duration-200 ease-[ease] hover:border-violet-600/50 hover:bg-slate-900/80 hover:-translate-y-1 hover:shadow-xl reveal" style="animation-delay:.05s">
                <div class="feature-card-accent absolute top-0 left-0 w-1 h-full rounded-[4px_0_0_4px] bg-gradient-to-b from-violet-400 to-transparent"></div>
                <div class="feature-number font-heading text-xs tracking-wider text-violet-400 mb-4 opacity-70">01</div>
                <h3 class="feature-title font-heading text-xl text-white mb-3 leading-1.3">Tes Kecerdasan Majemuk</h3>
                <p class="feature-desc text-sm text-slate-400 leading-[1.7] mb-5">Ukur delapan dimensi kecerdasan berdasarkan teori Howard Gardner — linguistik, logika-matematika, spasial, musikal, kinestetik, interpersonal, intrapersonal, dan naturalis.</p>
                <div class="feature-tags flex gap-2 flex-wrap">
                <span class="tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/8 border border-violet-600/20 text-violet-400">8 Dimensi</span>
                <span class="tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/8 border border-violet-600/20 text-violet-400">Berbasis Riset</span>
                </div>
            </div>

            <div class="feature-card bg-slate-900 border border-slate-800 rounded-xl p-8 relative overflow-hidden transition-all duration-200 ease-[ease] hover:border-violet-600/50 hover:bg-slate-900/80 hover:-translate-y-1 hover:shadow-xl reveal" style="animation-delay:.1s">
                <div class="feature-card-accent absolute top-0 left-0 w-1 h-full rounded-[4px_0_0_4px] bg-gradient-to-b from-teal-400 to-transparent"></div>
                <div class="feature-number font-heading text-xs tracking-wider text-violet-400 mb-4 opacity-70">02</div>
                <h3 class="feature-title font-heading text-xl text-white mb-3 leading-1.3">Misi dan Tantangan Harian</h3>
                <p class="feature-desc text-sm text-slate-400 leading-[1.7] mb-5">Kerjakan misi mingguan yang dirancang sesuai profilmu. Kumpulkan poin, pertahankan streak, dan bersaing di leaderboard bersama teman sekelas.</p>
                <div class="feature-tags flex gap-2 flex-wrap">
                <span class="tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/8 border border-violet-600/20 text-violet-400">Gamifikasi</span>
                <span class="tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/8 border border-violet-600/20 text-violet-400">Streak Harian</span>
                </div>
            </div>

            <div class="feature-card bg-slate-900 border border-slate-800 rounded-xl p-8 relative overflow-hidden transition-all duration-200 ease-[ease] hover:border-violet-600/50 hover:bg-slate-900/80 hover:-translate-y-1 hover:shadow-xl reveal" style="animation-delay:.15s">
                <div class="feature-card-accent absolute top-0 left-0 w-1 h-full rounded-[4px_0_0_4px] bg-gradient-to-b from-violet-400 to-transparent"></div>
                <div class="feature-number font-heading text-xs tracking-wider text-violet-400 mb-4 opacity-70">03</div>
                <h3 class="feature-title font-heading text-xl text-white mb-3 leading-1.3">Rekomendasi Karir Berbasis AI</h3>
                <p class="feature-desc text-sm text-slate-400 leading-[1.7] mb-5">AI kami menganalisis profilmu secara mendalam dan merekomendasikan jalur karir yang cocok. Chat interaktif 24/7 tentang masa depanmu.</p>
                <div class="feature-tags flex gap-2 flex-wrap">
                <span class="tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/8 border border-violet-600/20 text-violet-400">AI Powered</span>
                <span class="tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/8 border border-violet-600/20 text-violet-400">Chat Interaktif</span>
                </div>
            </div>

            <div class="feature-card bg-slate-900 border border-slate-800 rounded-xl p-8 relative overflow-hidden transition-all duration-200 ease-[ease] hover:border-violet-600/50 hover:bg-slate-900/80 hover:-translate-y-1 hover:shadow-xl reveal" style="animation-delay:.2s">
                <div class="feature-card-accent absolute top-0 left-0 w-1 h-full rounded-[4px_0_0_4px] bg-gradient-to-b from-teal-400 to-transparent"></div>
                <div class="feature-number font-heading text-xs tracking-wider text-violet-400 mb-4 opacity-70">04</div>
                <h3 class="feature-title font-heading text-xl text-white mb-3 leading-1.3">Portofolio Digital</h3>
                <p class="feature-desc text-sm text-slate-400 leading-[1.7] mb-5">Dokumentasikan pencapaian, karya, dan pengalamanmu dalam portofolio digital yang rapi. Siap ditunjukkan saat mendaftar ke universitas atau beasiswa.</p>
                <div class="feature-tags flex gap-2 flex-wrap">
                <span class="tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/8 border border-violet-600/20 text-violet-400">Digital</span>
                <span class="tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/8 border border-violet-600/20 text-violet-400">Siap Universitas</span>
                </div>
            </div>

            <div class="feature-card bg-slate-900 border border-slate-800 rounded-xl p-8 relative overflow-hidden transition-all duration-200 ease-[ease] hover:border-violet-600/50 hover:bg-slate-900/80 hover:-translate-y-1 hover:shadow-xl reveal" style="animation-delay:.25s">
                <div class="feature-card-accent absolute top-0 left-0 w-1 h-full rounded-[4px_0_0_4px] bg-gradient-to-b from-violet-400 to-transparent"></div>
                <div class="feature-number font-heading text-xs tracking-wider text-violet-400 mb-4 opacity-70">05</div>
                <h3 class="feature-title font-heading text-xl text-white mb-3 leading-1.3">Dashboard Guru BK</h3>
                <p class="feature-desc text-sm text-slate-400 leading-[1.7] mb-5">Guru dapat memantau perkembangan seluruh kelas, menemukan siswa berbakat, dan mendapat alert otomatis saat ada siswa yang butuh bimbingan.</p>
                <div class="feature-tags flex gap-2 flex-wrap">
                <span class="tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/8 border border-violet-600/20 text-violet-400">Analitik Kelas</span>
                <span class="tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/8 border border-violet-600/20 text-violet-400">Alert Otomatis</span>
                </div>
            </div>

            <div class="feature-card bg-slate-900 border border-slate-800 rounded-xl p-8 relative overflow-hidden transition-all duration-200 ease-[ease] hover:border-violet-600/50 hover:bg-slate-900/80 hover:-translate-y-1 hover:shadow-xl reveal" style="animation-delay:.3s">
                <div class="feature-card-accent absolute top-0 left-0 w-1 h-full rounded-[4px_0_0_4px] bg-gradient-to-b from-teal-400 to-transparent"></div>
                <div class="feature-number font-heading text-xs tracking-wider text-violet-400 mb-4 opacity-70">06</div>
                <h3 class="feature-title font-heading text-xl text-white mb-3 leading-1.3">Laporan Perkembangan Berkala</h3>
                <p class="feature-desc text-sm text-slate-400 leading-[1.7] mb-5">Pantau pertumbuhanmu dari waktu ke waktu melalui laporan visual yang mudah dipahami. Bagikan ke orang tua atau guru hanya dengan satu klik.</p>
                <div class="feature-tags flex gap-2 flex-wrap">
                <span class="tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/8 border border-violet-600/20 text-violet-400">Visual Report</span>
                <span class="tag text-[11px] px-2.5 py-0.5 rounded-[20px] bg-violet-600/8 border border-violet-600/20 text-violet-400">Bisa Dibagikan</span>
                </div>
            </div>

            </div>
        </section>

        <section class="how-section py-[60px] px-5 md:py-20 md:px-10 lg:py-[100px] lg:px-[72px] max-w-[1100px] mx-auto" id="cara-kerja">
            <div class="section-header text-center mb-14 reveal">
            <div class="section-label inline-block text-[12px] font-semibold tracking-[0.12em] uppercase text-violet-400 mb-4 px-[14px] py-[5px] bg-violet-600/10 rounded-[20px] border border-violet-600/25">Cara Kerja</div>
            <h2 class="section-title text-3xl font-bold text-white">Mulai dalam <span class="bg-gradient-to-r from-violet-400 to-teal-400 bg-clip-text text-transparent">4 Langkah Mudah</span></h2>
            </div>

            <div class="steps-wrapper grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 relative mt-14">
            <div class="steps-line hidden lg:block absolute top-9 left-[10%] right-[10%] h-[2px] bg-gradient-to-r from-violet-600 to-teal-600 opacity-30 rounded-[1px] z-0"></div>
            
            <div class="step-item text-center p-6 relative z-[1] reveal" style="animation-delay:.05s">
                <div class="step-number w-[60px] h-[60px] mx-auto mb-5 bg-gradient-to-br from-violet-600 to-teal-600 rounded-full flex items-center justify-center font-heading text-2xl text-white font-extrabold shadow-[0_8px_24px_rgba(124,58,237,0.4)]">1</div>
                <div class="step-content">
                <h3 class="step-title font-heading text-[17px] text-white mb-2.5">Daftar Akun</h3>
                <p class="step-desc text-sm text-slate-400 leading-[1.65]">Buat akun gratis. Proses registrasi kurang dari 2 menit — tidak perlu kartu kredit.</p>
                </div>
            </div>

            <div class="step-item text-center p-6 relative z-[1] reveal" style="animation-delay:.1s">
                <div class="step-number w-[60px] h-[60px] mx-auto mb-5 bg-gradient-to-br from-violet-600 to-teal-600 rounded-full flex items-center justify-center font-heading text-2xl text-white font-extrabold shadow-[0_8px_24px_rgba(124,58,237,0.4)]">2</div>
                <div class="step-content">
                <h3 class="step-title font-heading text-[17px] text-white mb-2.5">Lengkapi Profil</h3>
                <p class="step-desc text-sm text-slate-400 leading-[1.65]">Isi data diri, minat, dan target masa depanmu melalui wizard onboarding yang menyenangkan.</p>
                </div>
            </div>

            <div class="step-item text-center p-6 relative z-[1] reveal" style="animation-delay:.15s">
                <div class="step-number w-[60px] h-[60px] mx-auto mb-5 bg-gradient-to-br from-violet-600 to-teal-600 rounded-full flex items-center justify-center font-heading text-2xl text-white font-extrabold shadow-[0_8px_24px_rgba(124,58,237,0.4)]">3</div>
                <div class="step-content">
                <h3 class="step-title font-heading text-[17px] text-white mb-2.5">Ikuti Tes Potensi</h3>
                <p class="step-desc text-sm text-slate-400 leading-[1.65]">Kerjakan seri tes kecerdasan, gaya belajar, dan kepribadian yang telah tervalidasi secara ilmiah.</p>
                </div>
            </div>

            <div class="step-item text-center p-6 relative z-[1] reveal" style="animation-delay:.2s">
                <div class="step-number w-[60px] h-[60px] mx-auto mb-5 bg-gradient-to-br from-violet-600 to-teal-600 rounded-full flex items-center justify-center font-heading text-2xl text-white font-extrabold shadow-[0_8px_24px_rgba(124,58,237,0.4)]">4</div>
                <div class="step-content">
                <h3 class="step-title font-heading text-[17px] text-white mb-2.5">Dapatkan Rekomendasi</h3>
                <p class="step-desc text-sm text-slate-400 leading-[1.65]">AI menganalisis hasilmu dan memberikan rekomendasi karir, jurusan kuliah, dan misi personal.</p>
                </div>
            </div>

            </div>
        </section>

        <section class="testimonials-section py-[60px] px-5 md:py-20 md:px-10 bg-slate-950" id="testimoni">
            <div class="section-header text-center mb-14 reveal">
            <div class="section-label inline-block text-[12px] font-semibold tracking-[0.12em] uppercase text-violet-400 mb-4 px-[14px] py-[5px] bg-violet-600/10 rounded-[20px] border border-violet-600/25">Testimoni</div>
            <h2 class="section-title text-3xl font-bold text-white">Kata Mereka yang Sudah <span class="bg-gradient-to-r from-violet-400 to-teal-400 bg-clip-text text-transparent">Menemukan Arah</span></h2>
            </div>
        
            <div class="testimonials-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-[1100px] mx-auto">
            
            <div class="testi-card bg-slate-900 border border-slate-800 rounded-xl p-8 transition-all duration-200 ease-in-out hover:-translate-y-1 hover:border-violet-600/40 hover:shadow-xl relative flex flex-col reveal" style="animation-delay:.05s">
                <span class="testi-quote font-serif text-[48px] leading-none bg-gradient-to-br from-violet-400 to-teal-400 bg-clip-text text-transparent mb-4 block">"</span>
                <p class="testi-text text-[15px] text-slate-400 leading-[1.75] mb-6 flex-grow italic">"Sebelum pakai TalentaMap, aku bingung mau masuk jurusan apa. Setelah ikut tes, ternyata kecerdasan interpersonalku sangat tinggi. Sekarang aku yakin mau masuk Hubungan Internasional!"</p>
                <div class="testi-author flex items-center gap-3.5">
                <div class="testi-avatar w-12 h-12 rounded-full overflow-hidden flex-shrink-0">
                    <img src="{{ asset('images/avatar_rania.png') }}" alt="Rania Putri" class="w-full h-full object-cover">
                </div>
                <div class="testi-info flex flex-col gap-0.5">
                    <span class="testi-name text-sm font-semibold text-white">Rania Putri</span>
                    <span class="testi-school text-xs text-slate-500">SMAN 3 Jakarta, Kelas XII</span>
                </div>
                </div>
            </div>

            <div class="testi-card bg-slate-900 border border-slate-800 rounded-xl p-8 transition-all duration-200 ease-in-out hover:-translate-y-1 hover:border-violet-600/40 hover:shadow-xl relative flex flex-col reveal" style="animation-delay:.1s">
                <span class="testi-quote font-serif text-[48px] leading-none bg-gradient-to-br from-violet-400 to-teal-400 bg-clip-text text-transparent mb-4 block">"</span>
                <p class="testi-text text-[15px] text-slate-400 leading-[1.75] mb-6 flex-grow italic">"Fitur misi hariannya seru banget! Aku jadi rutin belajar karena ada tantangan setiap hari. Streak 30 harinya bikin aku bangga dan nilai-nilaiku naik drastis semester ini."</p>
                <div class="testi-author flex items-center gap-3.5">
                <div class="testi-avatar w-12 h-12 rounded-full overflow-hidden flex-shrink-0">
                    <img src="{{ asset('images/avatar_bima.png') }}" alt="Bima Ardiansyah" class="w-full h-full object-cover">
                </div>
                <div class="testi-info flex flex-col gap-0.5">
                    <span class="testi-name text-sm font-semibold text-white">Bima Ardiansyah</span>
                    <span class="testi-school text-xs text-slate-500">SMAN 1 Bandung, Kelas XI</span>
                </div>
                </div>
            </div>

            <div class="testi-card bg-slate-900 border border-slate-800 rounded-xl p-8 transition-all duration-200 ease-in-out hover:-translate-y-1 hover:border-violet-600/40 hover:shadow-xl relative flex flex-col reveal" style="animation-delay:.15s">
                <span class="testi-quote font-serif text-[48px] leading-none bg-gradient-to-br from-violet-400 to-teal-400 bg-clip-text text-transparent mb-4 block">"</span>
                <p class="testi-text text-[15px] text-slate-400 leading-[1.75] mb-6 flex-grow italic">"Sebagai guru BK, dashboard membantu saya memantau seluruh siswa secara efisien. Alert otomatis membuat saya bisa langsung mendampingi siswa yang membutuhkan perhatian lebih."</p>
                <div class="testi-author flex items-center gap-3.5">
                <div class="testi-avatar w-12 h-12 rounded-full overflow-hidden flex-shrink-0">
                    <img src="{{ asset('images/avatar_sri.png') }}" alt="Ibu Sri Handayani" class="w-full h-full object-cover">
                </div>
                <div class="testi-info flex flex-col gap-0.5">
                    <span class="testi-name text-sm font-semibold text-white">Ibu Sri Handayani, S.Pd.</span>
                    <span class="testi-school text-xs text-slate-500">Guru BK SMAN 7 Surabaya</span>
                </div>
                </div>
            </div>

            </div>
        </section>

        <section class="cta-section py-[70px] px-5 md:py-[100px] md:px-10 lg:py-[120px] lg:px-[72px] text-center relative overflow-hidden" id="cta">
            <div class="cta-glow absolute inset-0 pointer-events-none bg-[radial-gradient(ellipse_80%_60%_at_50%_50%,rgba(124,58,237,0.08)_0%,transparent_70%)]"></div>
            <div class="cta-content relative z-[1] max-w-[720px] mx-auto reveal">
            <div class="section-label inline-block text-[12px] font-semibold tracking-[0.12em] uppercase text-violet-400 mb-4 px-[14px] py-[5px] bg-violet-600/10 rounded-[20px] border border-violet-600/25">Mulai Sekarang</div>
            <h2 class="cta-title text-[32px] md:text-[4.5vw] lg:text-[52px] font-heading font-bold text-white mb-5 leading-1.1">Jangan Biarkan Potensimu <span class="bg-gradient-to-r from-violet-400 to-teal-400 bg-clip-text text-transparent">Tetap Tersembunyi</span></h2>
            <p class="cta-subtitle text-lg text-slate-400 leading-[1.7] mb-11">Bergabunglah bersama lebih dari 2.000 siswa yang sudah menemukan arah dan tujuan hidupnya melalui TalentaMap. Gratis selamanya untuk siswa.</p>
            
            <div class="cta-buttons flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#" class="ripple inline-flex items-center justify-center gap-2 px-9 py-4 rounded-xl font-body text-base font-semibold cursor-pointer transition-all duration-180 ease-in-out whitespace-nowrap leading-none bg-gradient-to-br from-violet-600 to-violet-800 text-white shadow-[0_4px_20px_rgba(124,58,237,0.35)] hover:-translate-y-0.5 hover:shadow-[0_8px_30px_rgba(124,58,237,0.5)] hover:from-violet-400 hover:to-violet-600">Daftar Sekarang — Gratis</a>
                <a href="#" class="inline-flex items-center justify-center gap-2 px-9 py-4 rounded-xl font-body text-base font-semibold cursor-pointer transition-all duration-180 ease-in-out whitespace-nowrap leading-none bg-transparent text-white border border-slate-800 hover:border-violet-600 hover:text-violet-400">Sudah Punya Akun? Masuk</a>
            </div>
            </div>
        </section>

    </main>

<footer class="footer bg-slate-950 border-t border-slate-800 pt-12 px-5 md:pt-14 md:px-10 lg:pt-16 lg:px-[72px]">
  <div class="footer-inner grid grid-cols-1 md:grid-cols-2 xl:grid-cols-[1.6fr_1fr_1fr_1fr] gap-12 max-w-[1200px] mx-auto">
    
    <div class="footer-brand">
      <div class="footer-logo font-heading text-[22px] font-extrabold bg-gradient-to-br from-violet-400 to-teal-400 bg-clip-text text-transparent tracking-[-0.02em] mb-3.5">TalentaMap</div>
      <p class="footer-tagline text-sm text-slate-500 leading-[1.7] max-w-[260px]">Platform pemetaan potensi siswa SMA Indonesia. Temukan siapa dirimu dan ke mana kamu akan pergi.</p>
    </div>
    
    <div class="footer-col">
      <h4 class="footer-col-title text-[12px] font-600 text-slate-400 tracking-wider uppercase mb-4">Platform</h4>
      <a href="#" class="block text-sm text-slate-500 transition-colors duration-150 mb-2.5 hover:text-slate-300">Daftar Siswa</a>
      <a href="#" class="block text-sm text-slate-500 transition-colors duration-150 mb-2.5 hover:text-slate-300">Daftar Guru</a>
      <a href="#"    class="block text-sm text-slate-500 transition-colors duration-150 mb-2.5 hover:text-slate-300">Masuk</a>
    </div>
    
    <div class="footer-col">
      <h4 class="footer-col-title text-[12px] font-600 text-slate-400 tracking-wider uppercase mb-4">Fitur</h4>
      <a href="#fitur" class="block text-sm text-slate-500 transition-colors duration-150 mb-2.5 hover:text-slate-300">Tes Potensi</a>
      <a href="#fitur" class="block text-sm text-slate-500 transition-colors duration-150 mb-2.5 hover:text-slate-300">Rekomendasi AI</a>
      <a href="#fitur" class="block text-sm text-slate-500 transition-colors duration-150 mb-2.5 hover:text-slate-300">Misi Harian</a>
      <a href="#fitur" class="block text-sm text-slate-500 transition-colors duration-150 mb-2.5 hover:text-slate-300">Portofolio</a>
    </div>
    
    <div class="footer-col">
      <h4 class="footer-col-title text-[12px] font-600 text-slate-400 tracking-wider uppercase mb-4">Tentang</h4>
      <a href="#" class="block text-sm text-slate-500 transition-colors duration-150 mb-2.5 hover:text-slate-300">Tentang Kami</a>
      <a href="#" class="block text-sm text-slate-500 transition-colors duration-150 mb-2.5 hover:text-slate-300">Kebijakan Privasi</a>
      <a href="#" class="block text-sm text-slate-500 transition-colors duration-150 mb-2.5 hover:text-slate-300">Syarat Layanan</a>
      <a href="#" class="block text-sm text-slate-500 transition-colors duration-150 mb-2.5 hover:text-slate-300">Hubungi Kami</a>
    </div>

  </div>
  
  <div class="footer-bottom text-center py-6 mt-12 border-t border-slate-800 text-xs text-slate-500">
    <span>&copy; <?= date('Y') ?> TalentaMap. Dibuat dengan semangat untuk pendidikan Indonesia.</span>
  </div>
</footer>

<script>
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
    // Ditambahkan utility tailwind secara dinamis via JS class lama
    if(window.scrollY > 40) {
        navbar.classList.add('bg-slate-950/85', 'backdrop-blur-[20px]', 'shadow-[0_1px_0_rgba(255,255,255,0.1)]');
    } else {
        navbar.classList.remove('bg-slate-950/85', 'backdrop-blur-[20px]', 'shadow-[0_1px_0_rgba(255,255,255,0.1)]');
    }
    });

    // Counter animation
    const counters = document.querySelectorAll('.counter');
    const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) {
        const el = e.target;
        const target = parseInt(el.dataset.target);
        let current = 0;
        const step = Math.ceil(target / 60);
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current.toLocaleString('id-ID');
            if (current >= target) clearInterval(timer);
        }, 25);
        observer.unobserve(el);
        }
    });
    }, { threshold: 0.5 });
    counters.forEach(c => observer.observe(c));

    // Scroll reveal
    const reveals = document.querySelectorAll('.reveal');
    const revealObs = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('revealed'); revealObs.unobserve(e.target); }
    });
    }, { threshold: 0.08 });
    reveals.forEach(r => revealObs.observe(r));
</script>

</body>

</html>
