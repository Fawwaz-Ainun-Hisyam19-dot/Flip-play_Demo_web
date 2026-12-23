@extends('layouts.app')

@section('title', 'FlipPlay PRO | Platform Streaming & Reading Digital')

@section('content')
<!-- 1. HERO SECTION TEMA ASLI FLIPPLAY PRO -->
<section id="beranda" class="relative overflow-hidden py-14 lg:py-20">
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
                        🔥 TRENDING #1 ANIME & MANGA
                    </span>
                </p>

                <h1 class="text-4xl font-black tracking-tight text-white sm:text-5xl lg:text-6xl leading-[1.08]">
                    Nikmati Cerita Tanpa Batas.<br />
                    <span class="gradient-text">Tonton & Baca.</span>
                </h1>

                <p class="mt-5 max-w-xl text-sm sm:text-base leading-relaxed text-slate-300">
                    Dari anime aksi kualitas 4K Ultra HD hingga manga pilihan. FlipPlay menyatukan pengalaman streaming, koleksi pribadi, dan Creator Studio berbasis Laravel REST API.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3.5" id="heroActionButtons">
                    <a href="#katalog" class="inline-flex items-center justify-center gap-2.5 rounded-full gradient-brand px-7 py-3.5 text-sm font-extrabold text-white shadow-xl glow-purple transition hover:scale-105">
                        <i class="fa-solid fa-play"></i> Jelajahi Katalog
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
                        <a href="#katalog" class="rounded-xl bg-purple-600/30 p-2.5 text-purple-300 border border-purple-500/30 hover:bg-purple-600 hover:text-white transition">
                            <i class="fa-solid fa-arrow-down"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. KATALOG MEDIA FLIPPLAY (TERHUBUNG KE LARAVEL API /api/media) -->
<section id="katalog" class="scroll-mt-24 border-t border-purple-900/30 bg-[#090712] py-14">
    <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-16 space-y-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <p class="text-xs font-extrabold tracking-[0.2em] text-purple-400 uppercase">⚡ LIVE LARAVEL REST API</p>
                <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">
                    Katalog <span class="gradient-text">FlipPlay</span>
                </h2>
            </div>

            <!-- Search & Filter -->
            <div class="flex flex-wrap items-center gap-3">
                <div class="relative min-w-[230px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-purple-400 text-xs"></i>
                    <input type="text" id="searchInput" oninput="debounceSearch()" placeholder="Cari judul anime / manga..."
                        class="w-full rounded-full border border-purple-900/40 bg-purple-950/30 pl-9 pr-4 py-2 text-xs text-white placeholder-slate-400 focus:border-purple-500 focus:outline-none">
                </div>

                <div class="flex items-center rounded-full border border-purple-900/40 bg-purple-950/30 p-1 text-xs">
                    <button onclick="setFilterType('')" id="btnFilterAll" class="px-4 py-1.5 rounded-full font-bold transition gradient-brand text-white">Semua</button>
                    <button onclick="setFilterType('anime')" id="btnFilterAnime" class="px-4 py-1.5 rounded-full font-bold transition text-slate-300 hover:text-white">Anime</button>
                    <button onclick="setFilterType('manga')" id="btnFilterManga" class="px-4 py-1.5 rounded-full font-bold transition text-slate-300 hover:text-white">Manga</button>
                </div>
            </div>
        </div>

        <!-- Media Cards Grid -->
        <div id="mediaContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"></div>

        <!-- Pagination -->
        <div id="paginationContainer" class="flex items-center justify-center gap-2 pt-2"></div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    let currentPage = 1;
    let currentType = '';
    let currentSearch = '';
    let searchTimer = null;

    document.addEventListener('DOMContentLoaded', () => {
        renderHeroSecondaryCta();
        loadCatalog(1);
    });

    function renderHeroSecondaryCta() {
        const container = document.getElementById('heroSecondaryBtn');
        if (!AuthStorage.isLoggedIn()) {
            container.innerHTML = `
                <a href="/login" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/20 bg-white/5 px-7 py-3.5 text-sm font-bold text-white backdrop-blur-md transition hover:border-purple-400 hover:bg-white/10">
                    <i class="fa-solid fa-right-to-bracket"></i> Login / Register
                </a>
            `;
        } else if (AuthStorage.hasRole('creator')) {
            container.innerHTML = `
                <a href="/creator-studio" class="inline-flex items-center justify-center gap-2 rounded-full border border-purple-400/50 bg-purple-600/20 px-7 py-3.5 text-sm font-bold text-purple-200 transition hover:bg-purple-600 hover:text-white">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> Buka Creator Studio
                </a>
            `;
        } else {
            container.innerHTML = `
                <a href="/collections" class="inline-flex items-center justify-center gap-2 rounded-full border border-cyan-400/40 bg-cyan-500/15 px-7 py-3.5 text-sm font-bold text-cyan-200 transition hover:bg-cyan-500/25">
                    <i class="fa-solid fa-bookmark"></i> Koleksi Saya
                </a>
            `;
        }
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
                container.innerHTML = `
                    <div class="col-span-full py-14 text-center text-slate-400 text-xs glass-card border border-purple-900/30 rounded-3xl">
                        Belum ada konten media yang sesuai pencarian.
                    </div>
                `;
                document.getElementById('paginationContainer').innerHTML = '';
                return;
            }

            container.innerHTML = items.map(item => renderMediaCard(item)).join('');
            renderPagination(res.meta);
        } catch (err) {
            container.innerHTML = `
                <div class="col-span-full py-12 text-center text-rose-300 text-xs bg-rose-950/30 border border-rose-500/30 rounded-3xl">
                    Gagal memuat katalog: ${err.message || 'Server tidak merespons'}
                </div>
            `;
        }
    }

    function renderMediaCard(item) {
        const isAnime = item.type === 'anime';
        const badgeCls = isAnime
            ? 'bg-purple-500/20 text-purple-300 border-purple-500/30'
            : 'bg-cyan-500/20 text-cyan-300 border-cyan-500/30';

        const coverHtml = item.thumbnail_url
            ? `<img src="${item.thumbnail_url}" alt="${escapeHtml(item.title)}" class="w-full h-48 object-cover rounded-2xl border border-purple-900/30">`
            : `<div class="w-full h-48 rounded-2xl bg-gradient-to-br from-purple-950/60 to-slate-900 border border-purple-900/30 flex flex-col items-center justify-center text-slate-400 text-xs">
                   <i class="fa-solid ${isAnime ? 'fa-film' : 'fa-book-open'} text-3xl mb-2 text-purple-400/70"></i>
                   <span>Cover belum diunggah</span>
               </div>`;

        const collectBtn = AuthStorage.isLoggedIn()
            ? `<button onclick="simpanKeKoleksi(${item.id}, this)" class="w-full py-2.5 px-4 rounded-full bg-purple-600/20 hover:bg-purple-600 text-purple-200 hover:text-white border border-purple-500/30 text-xs font-bold transition flex items-center justify-center gap-1.5">
                   <i class="fa-solid fa-bookmark"></i> Simpan ke Koleksi
               </button>`
            : `<a href="/login" class="block text-center w-full py-2.5 px-4 rounded-full bg-white/5 hover:bg-white/10 text-slate-300 border border-white/10 text-xs font-semibold transition">
                   Login untuk Mengoleksi
               </a>`;

        return `
            <article class="glass-card border border-purple-900/30 hover:border-purple-500/50 rounded-3xl p-4 flex flex-col justify-between gap-4 transition">
                <div class="space-y-3">
                    ${coverHtml}
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] uppercase font-bold px-2.5 py-0.5 rounded-full border ${badgeCls}">${item.type}</span>
                        <span class="text-xs text-slate-400 font-mono">${item.release_year || '-'}</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-white text-base leading-snug">${escapeHtml(item.title)}</h3>
                        <p class="text-[11px] text-purple-300 mt-1"><i class="fa-solid fa-tag mr-1"></i> ${escapeHtml(item.genre)}</p>
                        <p class="text-[11px] text-slate-400 mt-0.5"><i class="fa-solid fa-user-pen mr-1"></i> ${escapeHtml(item.creator || 'FlipPlay Studio')}</p>
                    </div>
                    <p class="text-xs text-slate-400 line-clamp-2">${escapeHtml(item.description || 'Belum ada sinopsis.')}</p>
                </div>
                <div class="pt-2 border-t border-purple-900/30">
                    ${collectBtn}
                </div>
            </article>
        `;
    }

    async function simpanKeKoleksi(mediaId, btn) {
        const user = AuthStorage.getUser();
        if (!user) {
            window.location.href = '/login';
            return;
        }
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
        if (!meta || meta.last_page <= 1) {
            el.innerHTML = '';
            return;
        }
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

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[s]));
    }
</script>
@endpush
