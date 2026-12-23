@extends('layouts.app')

@section('title', 'FlipPlay — Katalog Anime & Manga')

@section('content')
<div class="space-y-6">

    <!-- HERO / HEADER KATALOG -->
    <section class="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-emerald-950/50 border border-slate-800 p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-[11px] font-semibold">
                <i class="fa-solid fa-fire"></i> FlipPlay Catalog
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-100">
                Jelajahi Anime & Manga Pilihan
            </h1>
            <p class="text-xs sm:text-sm text-slate-400 leading-relaxed">
                Seluruh konten dimuat langsung dari Laravel REST API (<code class="text-emerald-400">/api/media</code>). Login untuk menyimpan media ke koleksi pribadi, atau masuk sebagai <strong>Creator</strong> untuk mengelola konten dan mengunggah cover di <strong>Creator Studio</strong>.
            </p>
        </div>
        <div id="heroRoleCta" class="shrink-0 flex flex-wrap gap-3">
            <!-- Diisi dinamis oleh JS -->
        </div>
    </section>

    <!-- SEARCH & FILTER BAR -->
    <section class="bg-slate-900/70 border border-slate-800 rounded-2xl p-4 flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-[220px]">
            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-slate-500 text-xs"></i>
            <input type="text" id="searchInput" oninput="debounceSearch()" placeholder="Cari judul anime atau manga..." class="w-full bg-slate-950 border border-slate-800 rounded-xl pl-9 pr-4 py-2 text-xs text-slate-100 placeholder-slate-500 focus:outline-none focus:border-emerald-500">
        </div>

        <div class="flex items-center bg-slate-950 p-1 rounded-xl border border-slate-800 text-xs">
            <button onclick="setFilterType('')" id="btnFilterAll" class="px-3.5 py-1.5 rounded-lg font-semibold transition bg-emerald-500 text-slate-950">Semua</button>
            <button onclick="setFilterType('anime')" id="btnFilterAnime" class="px-3.5 py-1.5 rounded-lg font-semibold transition text-slate-400 hover:text-slate-200">Anime</button>
            <button onclick="setFilterType('manga')" id="btnFilterManga" class="px-3.5 py-1.5 rounded-lg font-semibold transition text-slate-400 hover:text-slate-200">Manga</button>
        </div>
    </section>

    <!-- MEDIA GRID -->
    <section id="mediaContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <!-- Loading state awal -->
    </section>

    <!-- PAGINATION -->
    <div id="paginationContainer" class="flex items-center justify-center gap-2 pt-2"></div>

</div>
@endsection

@push('scripts')
<script>
    let currentPage = 1;
    let currentType = '';
    let currentSearch = '';
    let searchTimer = null;

    document.addEventListener('DOMContentLoaded', () => {
        renderHeroCta();
        loadCatalog(1);
    });

    function renderHeroCta() {
        const container = document.getElementById('heroRoleCta');
        if (!AuthStorage.isLoggedIn()) {
            container.innerHTML = `
                <a href="/login" class="px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition shadow-lg shadow-emerald-500/20">
                    <i class="fa-solid fa-right-to-bracket mr-1.5"></i> Masuk Sekarang
                </a>
            `;
        } else if (AuthStorage.hasRole('creator')) {
            container.innerHTML = `
                <a href="/creator-studio" class="px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs transition shadow-lg shadow-emerald-500/20">
                    <i class="fa-solid fa-wand-magic-sparkles mr-1.5"></i> Buka Creator Studio
                </a>
            `;
        } else {
            container.innerHTML = `
                <a href="/collections" class="px-4 py-2.5 rounded-xl bg-teal-500/15 hover:bg-teal-500/25 text-teal-300 border border-teal-500/30 font-bold text-xs transition">
                    <i class="fa-solid fa-bookmark mr-1.5"></i> Lihat Koleksi Saya
                </a>
            `;
        }
    }

    async function loadCatalog(page = 1) {
        currentPage = page;
        const container = document.getElementById('mediaContainer');
        container.innerHTML = `
            <div class="col-span-full py-16 text-center text-slate-400 text-xs">
                <i class="fa-solid fa-spinner fa-spin text-2xl text-emerald-400 mb-3"></i>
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
                    <div class="col-span-full py-16 text-center text-slate-500 text-xs bg-slate-900/50 border border-slate-800 rounded-2xl">
                        <i class="fa-regular fa-folder-open text-2xl mb-2"></i>
                        <p>Belum ada konten media yang sesuai filter.</p>
                    </div>
                `;
                document.getElementById('paginationContainer').innerHTML = '';
                return;
            }

            container.innerHTML = items.map(item => renderMediaCard(item)).join('');
            renderPagination(res.meta);
        } catch (err) {
            container.innerHTML = `
                <div class="col-span-full py-12 text-center text-rose-400 text-xs bg-rose-950/30 border border-rose-500/30 rounded-2xl">
                    <i class="fa-solid fa-triangle-exclamation text-xl mb-2"></i>
                    <p>Gagal memuat katalog: ${err.message || 'Server tidak merespons'}</p>
                </div>
            `;
        }
    }

    function renderMediaCard(item) {
        const isAnime = item.type === 'anime';
        const badgeCls = isAnime
            ? 'bg-sky-500/15 text-sky-300 border-sky-500/30'
            : 'bg-amber-500/15 text-amber-300 border-amber-500/30';

        const coverHtml = item.thumbnail_url
            ? `<img src="${item.thumbnail_url}" alt="${escapeHtml(item.title)}" class="w-full h-44 object-cover rounded-xl border border-slate-800">`
            : `<div class="w-full h-44 rounded-xl bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-800 flex flex-col items-center justify-center text-slate-500 text-xs">
                   <i class="fa-solid ${isAnime ? 'fa-film' : 'fa-book-open'} text-2xl mb-1.5 text-emerald-500/60"></i>
                   <span>Tidak ada cover</span>
               </div>`;

        const collectBtn = AuthStorage.isLoggedIn()
            ? `<button onclick="simpanKeKoleksi(${item.id}, this)" class="w-full py-2 px-3 rounded-xl bg-emerald-500/10 hover:bg-emerald-500 hover:text-slate-950 text-emerald-300 border border-emerald-500/30 text-xs font-bold transition flex items-center justify-center gap-1.5">
                   <i class="fa-solid fa-bookmark"></i> Simpan ke Koleksi
               </button>`
            : `<a href="/login" class="block text-center w-full py-2 px-3 rounded-xl bg-slate-800/80 hover:bg-slate-800 text-slate-400 text-xs font-semibold transition">
                   Login untuk mengoleksi
               </a>`;

        return `
            <article class="bg-slate-900/70 border border-slate-800 hover:border-slate-700 rounded-2xl p-4 flex flex-col justify-between gap-4 transition">
                <div class="space-y-3">
                    ${coverHtml}
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] uppercase font-bold px-2.5 py-0.5 rounded-full border ${badgeCls}">${item.type}</span>
                        <span class="text-xs text-slate-500 font-mono">${item.release_year || '-'}</span>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-100 text-base leading-snug">${escapeHtml(item.title)}</h3>
                        <p class="text-[11px] text-emerald-400 mt-1"><i class="fa-solid fa-tag mr-1"></i> ${escapeHtml(item.genre)}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5"><i class="fa-solid fa-user-pen mr-1"></i> ${escapeHtml(item.creator || 'FlipPlay Studio')}</p>
                    </div>
                    <p class="text-xs text-slate-400 line-clamp-2">${escapeHtml(item.description || 'Belum ada sinopsis.')}</p>
                </div>
                <div class="pt-2 border-t border-slate-800/80">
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
                ? 'bg-emerald-500 text-slate-950 font-bold'
                : 'bg-slate-900 text-slate-300 border border-slate-800 hover:bg-slate-800';
            html += `<button onclick="loadCatalog(${p})" class="px-3.5 py-1.5 rounded-xl text-xs transition ${active}">${p}</button>`;
        }
        el.innerHTML = html;
    }

    function setFilterType(type) {
        currentType = type;
        const map = { '': 'btnFilterAll', anime: 'btnFilterAnime', manga: 'btnFilterManga' };
        Object.entries(map).forEach(([key, id]) => {
            const btn = document.getElementById(id);
            btn.className = key === type
                ? 'px-3.5 py-1.5 rounded-lg font-semibold transition bg-emerald-500 text-slate-950'
                : 'px-3.5 py-1.5 rounded-lg font-semibold transition text-slate-400 hover:text-slate-200';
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
