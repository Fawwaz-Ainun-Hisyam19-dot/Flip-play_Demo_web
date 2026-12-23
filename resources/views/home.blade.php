@extends('layouts.app')

@section('title', 'FlipPlay PRO | Platform Streaming & Reading Digital')

@section('content')
<!-- ========================================== -->
<!-- 1. SEKSI HERO (Streaming Platform Showcase) -->
<!-- ========================================== -->
<section id="beranda" class="relative overflow-hidden py-14 lg:py-20 scroll-mt-24">
    <figure class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
        <img src="/assets/Generated_Image_dy5pabdy5pabdy5p.jpeg" alt=""
            class="h-full w-full object-cover object-center scale-105 opacity-35 brightness-75 contrast-125 filter blur-[2px]" />
        <span class="absolute inset-0 bg-gradient-to-t from-[#07050e] via-[#07050e]/80 to-transparent"></span>
        <span class="absolute inset-0 bg-gradient-to-r from-[#07050e] via-[#07050e]/90 to-transparent"></span>
        <span class="absolute -top-32 left-1/3 h-96 w-96 rounded-full bg-purple-600/25 blur-[120px]"></span>
        <span class="absolute bottom-10 right-10 h-80 w-80 rounded-full bg-cyan-600/20 blur-[100px]"></span>
    </figure>

    <div class="relative z-10 mx-auto w-full max-w-7xl px-6 sm:px-10 lg:px-16">
        <div class="grid gap-10 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
            <div>
                <p class="mb-5 inline-flex items-center gap-2.5 rounded-full border border-purple-500/30 bg-purple-950/50 px-4 py-1.5 backdrop-blur-md">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-purple-500"></span>
                    </span>
                    <span class="text-xs font-bold uppercase tracking-wider text-purple-200">
                        🔥 TRENDING #1 ANIME & NOVEL
                    </span>
                </p>

                <h1 class="text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl leading-[1.08]">
                    Nikmati Cerita Tanpa Batas.<br />
                    <span class="gradient-text">Tonton & Baca.</span>
                </h1>

                <p class="mt-5 max-w-xl text-sm sm:text-base leading-relaxed text-slate-300">
                    Dari anime aksi kualitas 4K Ultra HD hingga manga & novel pilihan. FlipPlay menyatukan pengalaman streaming dan membaca dalam satu platform cepat & bebas iklan.
                </p>

                <!-- Tags Metadata Asli -->
                <p class="mt-5 flex flex-wrap items-center gap-2.5 text-xs font-semibold text-slate-300">
                    <span class="rounded-lg bg-purple-900/40 border border-purple-700/30 px-3 py-1 text-purple-300">4K Ultra HD</span>
                    <span class="rounded-lg bg-slate-800/60 border border-slate-700/40 px-3 py-1">Subtitel Indonesia</span>
                    <span class="rounded-lg bg-slate-800/60 border border-slate-700/40 px-3 py-1">Streaming Cepat</span>
                    <span class="rounded-lg bg-cyan-950/60 border border-cyan-800/40 px-3 py-1 text-cyan-300">⭐ 4.9 / 5.0</span>
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3.5">
                    <button type="button" onclick="openTrailerModal()"
                        class="inline-flex items-center justify-center gap-2.5 rounded-full gradient-brand px-7 py-3.5 text-sm font-extrabold text-white shadow-xl glow-purple transition hover:scale-105">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white/20">
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 fill-white"><path d="m8 5 11 7-11 7V5Z" /></svg>
                        </span>
                        <span>Tonton Trailer Utama</span>
                    </button>

                    <a href="#katalog" class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/5 px-6 py-3.5 text-sm font-bold text-white backdrop-blur-md transition hover:border-purple-400 hover:bg-white/10">
                        Jelajahi Katalog
                    </a>

                    <span id="heroSecondaryBtn"></span>
                </div>
            </div>

            <!-- Hero Spotlight Video Card -->
            <div class="relative">
                <div class="group relative overflow-hidden rounded-3xl border border-purple-500/30 glass-card p-3 shadow-2xl">
                    <div class="relative aspect-[16/9] w-full overflow-hidden rounded-2xl bg-black">
                        <video autoplay loop muted playsinline controls class="h-full w-full object-cover">
                            <source src="/assets/Demon Slayer_ Kimetsu no Yaiba Infinity Castle _ MAIN TRAILER.mp4" type="video/mp4" />
                        </video>
                        <span class="absolute top-3 left-3 rounded-lg bg-red-600 px-2.5 py-1 text-[11px] font-black tracking-wider text-white shadow">
                            🔥 MOVIE TRAILER
                        </span>
                    </div>
                    <div class="mt-3.5 flex items-center justify-between px-2 pb-1">
                        <div>
                            <h3 class="text-sm font-bold text-white">Demon Slayer: Infinity Castle</h3>
                            <p class="text-[11px] text-slate-400">Anime Feature &bull; 4K Ultra HD &bull; Sub Indo</p>
                        </div>
                        <button type="button" onclick="openTrailerModal()" title="Putar Layar Penuh" class="rounded-xl bg-purple-600/30 p-2.5 text-purple-300 border border-purple-500/30 hover:bg-purple-600 hover:text-white transition">
                            <svg viewBox="0 0 24 24" class="h-5 w-5 fill-current"><path d="m8 5 11 7-11 7V5Z" /></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================== -->
<!-- 2. SEKSI THE VIBE GRID (Multi-Source API)  -->
<!-- ========================================== -->
<section id="vibe-grid" class="scroll-mt-24 border-t border-purple-900/30 bg-[#090712] py-16 relative overflow-hidden">
    <span class="absolute -top-40 right-1/4 h-96 w-96 rounded-full bg-purple-600/15 blur-[120px] pointer-events-none"></span>

    <div class="relative z-10 mx-auto w-full max-w-7xl px-6 sm:px-10 lg:px-16">
        <header class="text-center mb-8">
            <p class="mb-2 text-xs font-extrabold tracking-[0.2em] text-purple-400 uppercase">
                ⚡ MULTI-SOURCE STREAMING & READING API
            </p>
            <h2 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                The <span class="gradient-text">Vibe Grid</span>
            </h2>
            <p class="mt-2 text-xs sm:text-sm text-slate-400 max-w-2xl mx-auto">
                Jelajahi koleksi Anime, Manga, Drama, dan Light Novel dari public API & filter sesuai mood auramu.
            </p>
        </header>

        <!-- Unified Search Bar Vibe Grid -->
        <div class="mb-5 flex justify-center">
            <div class="relative w-full max-w-xl">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-3.5 text-purple-400 text-xs"></i>
                <input id="vibe-search" type="search" placeholder="Cari anime, manga, drama, atau light novel... (contoh: Frieren, Solo Leveling)"
                    autocomplete="off"
                    class="w-full rounded-2xl border border-purple-900/40 bg-purple-950/30 pl-10 pr-4 py-3 text-xs sm:text-sm text-white placeholder-slate-500 focus:border-purple-500 focus:outline-none" />
            </div>
        </div>

        <!-- Filter Tipe Media Vibe Grid -->
        <div class="mb-4 flex flex-wrap justify-center gap-2">
            <button type="button" data-media="all" class="vibe-media-btn rounded-xl px-4 py-2 text-xs font-bold border border-purple-500/40 bg-purple-600 text-white transition">✨ Semua Media</button>
            <button type="button" data-media="anime" class="vibe-media-btn rounded-xl border border-purple-900/40 bg-purple-950/20 px-4 py-2 text-xs font-bold text-purple-300 hover:bg-purple-600 hover:text-white transition">🎬 Anime</button>
            <button type="button" data-media="manga" class="vibe-media-btn rounded-xl border border-emerald-900/40 bg-emerald-950/20 px-4 py-2 text-xs font-bold text-emerald-300 hover:bg-emerald-600 hover:text-white transition">📖 Manga</button>
            <button type="button" data-media="drama" class="vibe-media-btn rounded-xl border border-rose-900/40 bg-rose-950/20 px-4 py-2 text-xs font-bold text-rose-300 hover:bg-rose-600 hover:text-white transition">🎭 Drama</button>
            <button type="button" data-media="lightnovel" class="vibe-media-btn rounded-xl border border-amber-900/40 bg-amber-950/20 px-4 py-2 text-xs font-bold text-amber-300 hover:bg-amber-600 hover:text-white transition">📚 Light Novel</button>
        </div>

        <!-- Aura Discovery Filter -->
        <div class="mb-8 flex flex-wrap justify-center gap-2">
            <button type="button" data-aura="all" class="aura-btn rounded-full border border-purple-500/40 bg-purple-600 px-4 py-1.5 text-xs font-bold text-white transition">🌟 All Vibes</button>
            <button type="button" data-aura="high-energy" class="aura-btn rounded-full border border-red-500/30 bg-red-950/20 px-4 py-1.5 text-xs font-bold text-red-300 hover:bg-red-600 hover:text-white transition">🔥 High Energy</button>
            <button type="button" data-aura="melancholy" class="aura-btn rounded-full border border-blue-500/30 bg-blue-950/20 px-4 py-1.5 text-xs font-bold text-blue-300 hover:bg-blue-600 hover:text-white transition">🌧️ Melancholy</button>
            <button type="button" data-aura="binge-mode" class="aura-btn rounded-full border border-amber-500/30 bg-amber-950/20 px-4 py-1.5 text-xs font-bold text-amber-300 hover:bg-amber-600 hover:text-white transition">🍿 Binge Mode</button>
            <button type="button" data-aura="chill" class="aura-btn rounded-full border border-green-500/30 bg-green-950/20 px-4 py-1.5 text-xs font-bold text-green-300 hover:bg-green-600 hover:text-white transition">🍃 Chill</button>
            <button type="button" data-aura="romance" class="aura-btn rounded-full border border-pink-500/30 bg-pink-950/20 px-4 py-1.5 text-xs font-bold text-pink-300 hover:bg-pink-600 hover:text-white transition">💖 Romance</button>
        </div>

        <!-- Container Grid Vibe -->
        <div id="vibe-grid-container" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4"></div>
    </div>
</section>

<!-- ========================================== -->
<!-- 3. KATALOG FLIPPLAY (LIVE LARAVEL API)     -->
<!-- ========================================== -->
<section id="katalog" class="scroll-mt-24 border-t border-purple-900/30 bg-[#07050e] py-16">
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-16 space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold tracking-[0.2em] text-purple-400 uppercase">⚡ DATABASE RESMI FLIPPLAY</p>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">
                    Katalog <span class="gradient-text">FlipPlay</span>
                </h2>
                <p class="text-xs text-slate-400 mt-1">Data langsung dari Laravel REST API (<code class="text-purple-300">/api/media</code>) beserta cover hasil upload Creator Studio.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="relative min-w-[230px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-purple-400 text-xs"></i>
                    <input type="text" id="searchInput" oninput="debounceSearch()" placeholder="Cari judul di katalog..."
                        class="w-full rounded-full border border-purple-900/40 bg-purple-950/30 pl-9 pr-4 py-2 text-xs text-white placeholder-slate-400 focus:border-purple-500 focus:outline-none">
                </div>

                <div class="flex items-center rounded-full border border-purple-900/40 bg-purple-950/30 p-1 text-xs">
                    <button onclick="setFilterType('')" id="btnFilterAll" class="px-4 py-1.5 rounded-full font-bold transition gradient-brand text-white">Semua</button>
                    <button onclick="setFilterType('anime')" id="btnFilterAnime" class="px-4 py-1.5 rounded-full font-bold transition text-slate-300 hover:text-white">Anime</button>
                    <button onclick="setFilterType('manga')" id="btnFilterManga" class="px-4 py-1.5 rounded-full font-bold transition text-slate-300 hover:text-white">Manga</button>
                </div>
            </div>
        </div>

        <div id="mediaContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"></div>
        <div id="paginationContainer" class="flex items-center justify-center gap-2 pt-2"></div>
    </div>
</section>

<!-- ========================================== -->
<!-- 4. SEKSI TENTANG FLIPPLAY                  -->
<!-- ========================================== -->
<section id="tentang" class="scroll-mt-24 py-16 bg-[#090712] border-t border-purple-900/30">
    <div class="mx-auto w-full max-w-7xl px-6 sm:px-10 lg:px-16">
        <div class="relative overflow-hidden rounded-3xl border border-purple-500/30 glass-card p-8 sm:p-12 shadow-2xl">
            <div class="grid gap-10 lg:grid-cols-[1fr_1.4fr] lg:items-center">
                <div>
                    <p class="mb-2 text-xs font-extrabold tracking-[0.2em] text-purple-400 uppercase">TENTANG PLATFORM FLIPPLAY</p>
                    <h2 class="text-3xl font-black text-white leading-tight">
                        Satu Platform.<br /><span class="gradient-text">Tontonan & Bacaan Digital.</span>
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">
                        FlipPlay didesain khusus untuk pencinta hiburan digital yang menginginkan kebebasan beralih dari layar tontonan ke lembar bacaan tanpa batas.
                    </p>
                    <p class="mt-5 flex flex-wrap gap-2.5">
                        <span class="rounded-full bg-purple-500/20 border border-purple-500/30 px-4 py-1.5 text-xs font-semibold text-purple-200">✨ Multi-Device Access</span>
                        <span class="rounded-full bg-purple-500/20 border border-purple-500/30 px-4 py-1.5 text-xs font-semibold text-purple-200">⚡ Fast Cloud Stream</span>
                    </p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-purple-900/40 bg-purple-950/30 p-5">
                        <p class="text-3xl font-black gradient-text">10,000+</p>
                        <h3 class="mt-1.5 text-sm font-bold text-white">Jam Streaming HD</h3>
                        <p class="mt-1 text-xs text-slate-400">Koleksi anime & drama lengkap kualitas tinggi tanpa buffering.</p>
                    </div>
                    <div class="rounded-2xl border border-purple-900/40 bg-purple-950/30 p-5">
                        <p class="text-3xl font-black text-cyan-400">5,000+</p>
                        <h3 class="mt-1.5 text-sm font-bold text-white">Bab Manga & Novel</h3>
                        <p class="mt-1 text-xs text-slate-400">Pustaka komik dan novel digital yang diperbarui setiap minggu.</p>
                    </div>
                    <div class="rounded-2xl border border-purple-900/40 bg-purple-950/30 p-5">
                        <p class="text-3xl font-black text-purple-400">4K UHD</p>
                        <h3 class="mt-1.5 text-sm font-bold text-white">Bebas Iklan Pengganggu</h3>
                        <p class="mt-1 text-xs text-slate-400">Pengalaman menonton dan membaca yang jernih dan fokus.</p>
                    </div>
                    <div class="rounded-2xl border border-purple-900/40 bg-purple-950/30 p-5">
                        <p class="text-3xl font-black text-amber-400">1M+</p>
                        <h3 class="mt-1.5 text-sm font-bold text-white">Pengguna Aktif</h3>
                        <p class="mt-1 text-xs text-slate-400">Komunitas penggemar tontonan dan bacaan terbesar.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========================================== -->
<!-- 5. SEKSI KONTAK                            -->
<!-- ========================================== -->
<section id="kontak" class="scroll-mt-24 border-t border-purple-900/30 bg-[#07050e] py-16">
    <div class="mx-auto grid w-full max-w-7xl gap-10 px-6 sm:px-10 lg:grid-cols-[1fr_1.2fr] lg:px-16">
        <div>
            <p class="mb-2 text-xs font-extrabold tracking-[0.2em] text-purple-400 uppercase">HUBUNGI KAMI</p>
            <h2 class="text-3xl font-black text-white leading-tight">Punya Rekomendasi<br />atau Pertanyaan?</h2>
            <p class="mt-3 text-sm leading-relaxed text-slate-400">
                Sampaikan saran judul anime, kolaborasi konten, atau kendala akses. Tim support FlipPlay siap membantumu.
            </p>
            <div class="mt-6 rounded-2xl border border-purple-900/40 bg-purple-950/20 p-5">
                <p class="font-bold text-white text-sm">💬 Layanan Respon Cepat</p>
                <p class="mt-1 text-xs text-slate-400">Formulir di samping menyediakan pratinjau pesan otomatis secara langsung.</p>
            </div>
        </div>

        <form id="contact-form" onsubmit="previewContactMessage(event)" class="rounded-3xl border border-purple-900/40 glass-card p-6 sm:p-8 shadow-2xl space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="contact_nama" class="text-xs font-bold text-slate-200 uppercase">Nama lengkap *</label>
                    <input id="contact_nama" type="text" required placeholder="Nama kamu" class="mt-1.5 w-full rounded-xl border border-purple-900/50 bg-[#171228] px-4 py-2.5 text-xs text-white focus:border-purple-400 focus:outline-none" />
                </div>
                <div>
                    <label for="contact_email" class="text-xs font-bold text-slate-200 uppercase">Email *</label>
                    <input id="contact_email" type="email" required placeholder="nama@contoh.com" class="mt-1.5 w-full rounded-xl border border-purple-900/50 bg-[#171228] px-4 py-2.5 text-xs text-white focus:border-purple-400 focus:outline-none" />
                </div>
            </div>
            <div>
                <label for="contact_topik" class="text-xs font-bold text-slate-200 uppercase">Topik pesan *</label>
                <select id="contact_topik" required class="mt-1.5 w-full rounded-xl border border-purple-900/50 bg-[#171228] px-4 py-2.5 text-xs text-white focus:border-purple-400 focus:outline-none">
                    <option value="">Pilih topik pesan</option>
                    <option>Informasi FlipPlay</option>
                    <option>Saran konten anime/manga</option>
                    <option>Kerja sama & Lisensi</option>
                </select>
            </div>
            <div>
                <label for="contact_pesan" class="text-xs font-bold text-slate-200 uppercase">Pesan *</label>
                <textarea id="contact_pesan" required rows="3" placeholder="Tuliskan pesan kamu di sini..." class="mt-1.5 w-full rounded-xl border border-purple-900/50 bg-[#171228] px-4 py-2.5 text-xs text-white focus:border-purple-400 focus:outline-none"></textarea>
            </div>
            <button type="submit" class="rounded-full gradient-brand px-7 py-3 text-xs font-extrabold text-white shadow-lg glow-purple hover:brightness-110 transition">
                Pratinjau pesan
            </button>
            <div id="contact-preview" class="hidden rounded-2xl border border-purple-500/40 bg-purple-950/40 p-4 text-xs text-purple-200"></div>
        </form>
    </div>
</section>

<!-- ========================================== -->
<!-- MODAL VIDEO TRAILER                        -->
<!-- ========================================== -->
<div id="video-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/90 p-4 backdrop-blur-lg">
    <div class="relative w-full max-w-4xl overflow-hidden rounded-3xl border border-purple-500/40 glass-card shadow-2xl">
        <div class="flex items-center justify-between border-b border-purple-900/30 px-6 py-4">
            <h3 class="text-sm font-bold text-white">🎬 Pratinjau Trailer: Demon Slayer Infinity Castle</h3>
            <button type="button" onclick="closeTrailerModal()" class="rounded-xl bg-white/10 p-2 text-slate-300 hover:bg-white/20 hover:text-white transition">✕</button>
        </div>
        <div class="relative aspect-[16/9] w-full bg-black">
            <video id="modal-video" controls class="h-full w-full object-cover">
                <source src="/assets/Demon Slayer_ Kimetsu no Yaiba Infinity Castle _ MAIN TRAILER.mp4" type="video/mp4" />
            </video>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="/js/LayananAPIAnime.js"></script>
<script>
    // ==============================================
    // 1. LOGIKA KATALOG LARAVEL API (/api/media)
    // ==============================================
    let currentPage = 1;
    let currentType = '';
    let currentSearch = '';
    let searchTimer = null;

    // ==============================================
    // 2. LOGIKA THE VIBE GRID (Multi-Source + Aura)
    // ==============================================
    let vibeAllItems = [];
    let vibeSelectedMedia = 'all';
    let vibeSelectedAura = 'all';
    let vibeSearchText = '';

    document.addEventListener('DOMContentLoaded', () => {
        renderHeroSecondaryCta();
        loadCatalog(1);
        initVibeGrid();
    });

    function renderHeroSecondaryCta() {
        const container = document.getElementById('heroSecondaryBtn');
        if (!AuthStorage.isLoggedIn()) {
            container.innerHTML = `
                <a href="/login" class="inline-flex items-center justify-center gap-2 rounded-full border border-purple-500/40 bg-purple-950/40 px-6 py-3.5 text-sm font-bold text-purple-200 transition hover:bg-purple-600 hover:text-white">
                    <i class="fa-solid fa-right-to-bracket"></i> Login / Register
                </a>
            `;
        } else if (AuthStorage.hasRole('creator')) {
            container.innerHTML = `
                <a href="/creator-studio" class="inline-flex items-center justify-center gap-2 rounded-full border border-purple-400/50 bg-purple-600/20 px-6 py-3.5 text-sm font-bold text-purple-200 transition hover:bg-purple-600 hover:text-white">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Buka Creator Studio
                </a>
            `;
        } else {
            container.innerHTML = `
                <a href="/collections" class="inline-flex items-center justify-center gap-2 rounded-full border border-cyan-400/40 bg-cyan-500/15 px-6 py-3.5 text-sm font-bold text-cyan-200 transition hover:bg-cyan-500/25">
                    <i class="fa-solid fa-bookmark"></i> Koleksi Saya
                </a>
            `;
        }
    }

    async function initVibeGrid() {
        const gridEl = document.getElementById('vibe-grid-container');
        if (typeof LayananAPIAnime !== 'undefined') {
            const layanan = new LayananAPIAnime();
            vibeAllItems = layanan.DATA_CADANGAN_LOKAL || [];
        }
        renderVibeGrid();

        document.querySelectorAll('.vibe-media-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                vibeSelectedMedia = btn.dataset.media;
                document.querySelectorAll('.vibe-media-btn').forEach(b => {
                    b.classList.remove('bg-purple-600', 'text-white');
                });
                btn.classList.add('bg-purple-600', 'text-white');
                renderVibeGrid();
            });
        });

        document.querySelectorAll('.aura-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                vibeSelectedAura = btn.dataset.aura;
                document.querySelectorAll('.aura-btn').forEach(b => {
                    b.classList.remove('bg-purple-600', 'text-white');
                });
                btn.classList.add('bg-purple-600', 'text-white');
                renderVibeGrid();
            });
        });

        const vibeSearch = document.getElementById('vibe-search');
        if (vibeSearch) {
            vibeSearch.addEventListener('input', (e) => {
                vibeSearchText = e.target.value.trim().toLowerCase();
                renderVibeGrid();
            });
        }

        if (gridEl && vibeAllItems.length === 0) {
            gridEl.innerHTML = '<div class="col-span-full text-center text-xs text-slate-500">Dataset Vibe Grid tidak ditemukan.</div>';
        }
    }

    function renderVibeGrid() {
        const gridEl = document.getElementById('vibe-grid-container');
        if (!gridEl) return;

        const filtered = vibeAllItems.filter(item => {
            const matchMedia = vibeSelectedMedia === 'all' || item.mediaType === vibeSelectedMedia;
            const matchAura = vibeSelectedAura === 'all' || (Array.isArray(item.auras) && item.auras.includes(vibeSelectedAura));
            const matchSearch = !vibeSearchText || (item.title && item.title.toLowerCase().includes(vibeSearchText));
            return matchMedia && matchAura && matchSearch;
        }).slice(0, 8);

        if (filtered.length === 0) {
            gridEl.innerHTML = '<div class="col-span-full py-10 text-center text-xs text-slate-400 glass-card rounded-2xl border border-purple-900/30">Tidak ada media yang cocok dengan filter mood/pencarian.</div>';
            return;
        }

        gridEl.innerHTML = filtered.map(item => `
            <article class="glass-card border border-purple-900/30 rounded-2xl overflow-hidden flex flex-col hover:border-purple-500/50 transition">
                <div class="relative aspect-[3/4] w-full bg-slate-900 overflow-hidden">
                    <img src="${item.image}" alt="${escapeHtml(item.title)}" class="w-full h-full object-cover" loading="lazy" />
                    <span class="absolute top-2.5 left-2.5 rounded-lg bg-purple-600/90 px-2 py-0.5 text-[10px] font-black text-white">${item.mediaLabel || item.mediaType}</span>
                    <span class="absolute bottom-2.5 right-2.5 rounded-lg bg-black/75 px-2 py-0.5 text-[10px] font-bold text-amber-400">⭐ ${item.score}</span>
                </div>
                <div class="p-3.5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-white text-sm line-clamp-1">${escapeHtml(item.title)}</h3>
                        <p class="text-[11px] text-slate-400 mt-1 line-clamp-2">${escapeHtml(item.synopsis || '')}</p>
                    </div>
                    <p class="mt-2 pt-2 border-t border-purple-900/20 text-[10px] text-purple-300 font-semibold">${escapeHtml(item.episodes || '')}</p>
                </div>
            </article>
        `).join('');
    }

    async function loadCatalog(page = 1) {
        currentPage = page;
        const container = document.getElementById('mediaContainer');
        container.innerHTML = `
            <div class="col-span-full py-16 text-center text-slate-400 text-xs">
                <i class="fa-solid fa-spinner fa-spin text-2xl text-purple-400 mb-3"></i>
                <p>Memuat katalog media dari server...</p>
            </div>
        `;

        const params = new URLSearchParams({ page: String(page) });
        if (currentSearch) params.append('title', currentSearch);
        if (currentType) params.append('type', currentType);

        try {
            const res = await apiFetch(`/media?${params.toString()}`);
            const items = res.data || [];

            if (items.length === 0) {
                container.innerHTML = `<div class="col-span-full py-14 text-center text-slate-400 text-xs glass-card border border-purple-900/30 rounded-3xl">Belum ada konten media yang sesuai pencarian.</div>`;
                document.getElementById('paginationContainer').innerHTML = '';
                return;
            }

            container.innerHTML = items.map(item => renderMediaCard(item)).join('');
            renderPagination(res.meta);
        } catch (err) {
            container.innerHTML = `<div class="col-span-full py-12 text-center text-rose-300 text-xs bg-rose-950/30 border border-rose-500/30 rounded-3xl">Gagal memuat katalog: ${err.message || 'Server tidak merespons'}</div>`;
        }
    }

    function renderMediaCard(item) {
        const isAnime = item.type === 'anime';
        const badgeCls = isAnime ? 'bg-purple-500/20 text-purple-300 border-purple-500/30' : 'bg-cyan-500/20 text-cyan-300 border-cyan-500/30';
        const detailUrl = `/media/${item.id}`;

        const coverHtml = item.thumbnail_url
            ? `<div class="relative overflow-hidden rounded-2xl border border-purple-900/30">
                   <img src="${item.thumbnail_url}" alt="${escapeHtml(item.title)}" class="w-full h-48 object-cover transition duration-500 group-hover:scale-105">
                   <span class="absolute bottom-2.5 right-2.5 rounded-full bg-black/70 px-2.5 py-1 text-[10px] font-bold text-white backdrop-blur-sm opacity-0 group-hover:opacity-100 transition">
                       Lihat Detail <i class="fa-solid fa-arrow-right ml-1"></i>
                   </span>
               </div>`
            : `<div class="relative w-full h-48 rounded-2xl bg-gradient-to-br from-purple-950/60 to-slate-900 border border-purple-900/30 flex flex-col items-center justify-center text-slate-400 text-xs transition group-hover:border-purple-500/40">
                   <i class="fa-solid ${isAnime ? 'fa-film' : 'fa-book-open'} text-3xl mb-2 text-purple-400/70"></i>
                   <span>Cover belum diunggah</span>
                   <span class="absolute bottom-2.5 right-2.5 rounded-full bg-purple-600/80 px-2.5 py-1 text-[10px] font-bold text-white opacity-0 group-hover:opacity-100 transition">
                       Lihat Detail <i class="fa-solid fa-arrow-right ml-1"></i>
                   </span>
               </div>`;

        const collectBtn = AuthStorage.isLoggedIn()
            ? `<button onclick="simpanKeKoleksi(${item.id}, this)" class="flex-1 py-2.5 px-3 rounded-full bg-purple-600/20 hover:bg-purple-600 text-purple-200 hover:text-white border border-purple-500/30 text-xs font-bold transition flex items-center justify-center gap-1.5">
                   <i class="fa-solid fa-bookmark"></i> Koleksi
               </button>`
            : `<a href="/login" class="flex-1 text-center py-2.5 px-3 rounded-full bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 text-xs font-semibold transition">
                   Login
               </a>`;

        return `
            <article class="group glass-card border border-purple-900/30 hover:border-purple-500/60 hover:-translate-y-1 rounded-3xl p-4 flex flex-col justify-between gap-4 transition-all duration-300 shadow-lg hover:shadow-purple-950/50">
                <a href="${detailUrl}" class="block space-y-3 focus:outline-none">
                    ${coverHtml}
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] uppercase font-bold px-2.5 py-0.5 rounded-full border ${badgeCls}">${escapeHtml(item.type)}</span>
                        <span class="text-xs text-slate-400 font-mono">${item.release_year || '-'}</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-white group-hover:text-purple-300 text-base leading-snug transition">${escapeHtml(item.title)}</h3>
                        <p class="text-[11px] text-purple-300 mt-1"><i class="fa-solid fa-tag mr-1"></i> ${escapeHtml(item.genre)}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5"><i class="fa-solid fa-user-pen mr-1"></i> ${escapeHtml(item.creator || 'FlipPlay Studio')}</p>
                    </div>
                    <p class="text-xs text-slate-400 line-clamp-2">${escapeHtml(item.description || 'Belum ada sinopsis.')}</p>
                </a>
                <div class="pt-3 border-t border-purple-900/30 flex items-center gap-2">
                    <a href="${detailUrl}" class="flex-1 text-center py-2.5 px-3 rounded-full border border-purple-500/30 bg-purple-950/40 hover:bg-purple-600/30 text-purple-200 text-xs font-bold transition">
                        <i class="fa-regular fa-eye mr-1"></i> Detail
                    </a>
                    ${collectBtn}
                </div>
            </article>
        `;
    }

    async function simpanKeKoleksi(mediaId, btn) {
        const user = AuthStorage.getUser();
        if (!user) { window.location.href = '/login'; return; }
        setButtonLoading(btn, true, 'Menyimpan...');
        try {
            const res = await apiFetch(`/users/${user.id}/collections`, {
                method: 'POST',
                body: JSON.stringify({ media_id: mediaId, status: 'watching' }),
            });
            showGlobalToast('Berhasil', res.message || 'Ditambahkan ke koleksi.', 'success');
        } catch (err) {
            const type = err.status === 409 ? 'warning' : 'error';
            showGlobalToast(err.status === 409 ? 'Sudah di Koleksi' : 'Gagal', err.message, type);
        } finally {
            setButtonLoading(btn, false);
        }
    }

    function renderPagination(meta) {
        const el = document.getElementById('paginationContainer');
        if (!meta || meta.last_page <= 1) { el.innerHTML = ''; return; }
        let html = '';
        for (let p = 1; p <= meta.last_page; p++) {
            const active = p === meta.current_page
                ? 'gradient-brand text-white font-bold'
                : 'bg-purple-950/30 text-slate-300 border border-purple-900/40 hover:bg-purple-900/40';
            html += `<button onclick="loadCatalog(${p})" class="px-3.5 py-1.5 rounded-full text-xs transition ${active}">${p}</button>`;
        }
        el.innerHTML = html;
    }

    function setFilterType(type) {
        currentType = type;
        const map = { '': 'btnFilterAll', anime: 'btnFilterAnime', manga: 'btnFilterManga' };
        Object.entries(map).forEach(([key, id]) => {
            const btn = document.getElementById(id);
            btn.className = key === type
                ? 'px-4 py-1.5 rounded-full font-bold transition gradient-brand text-white'
                : 'px-4 py-1.5 rounded-full font-bold transition text-slate-300 hover:text-white';
        });
        loadCatalog(1);
    }

    function debounceSearch() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            currentSearch = document.getElementById('searchInput').value.trim();
            loadCatalog(1);
        }, 300);
    }

    function openTrailerModal() {
        const modal = document.getElementById('video-modal');
        const video = document.getElementById('modal-video');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        if (video) video.play().catch(() => {});
    }

    function closeTrailerModal() {
        const modal = document.getElementById('video-modal');
        const video = document.getElementById('modal-video');
        if (video) video.pause();
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function previewContactMessage(e) {
        e.preventDefault();
        const nama = document.getElementById('contact_nama').value;
        const email = document.getElementById('contact_email').value;
        const topik = document.getElementById('contact_topik').value;
        const pesan = document.getElementById('contact_pesan').value;
        const box = document.getElementById('contact-preview');
        box.innerHTML = `<strong>Pratinjau Pesan Terkirim:</strong><br>Dari: ${escapeHtml(nama)} (${escapeHtml(email)})<br>Topik: ${escapeHtml(topik)}<br>Pesan: "${escapeHtml(pesan)}"`;
        box.classList.remove('hidden');
    }

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[s]));
    }
</script>
@endpush
