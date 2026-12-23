@extends('layouts.app')

@section('title', 'Detail Media — FlipPlay PRO')

@section('content')
<div class="mx-auto max-w-6xl px-6 sm:px-10 lg:px-16 py-8 space-y-6">
    <!-- Breadcrumb / Back -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="/#katalog" class="inline-flex items-center gap-2 rounded-full border border-purple-900/40 bg-purple-950/30 px-4 py-2 text-xs font-semibold text-slate-200 hover:border-purple-400 hover:text-white transition">
            <i class="fa-solid fa-arrow-left text-purple-400"></i> Kembali ke Katalog
        </a>
        <span id="creatorShortcut"></span>
    </div>

    <!-- Container Detail -->
    <div id="detailContainer">
        <div class="py-20 text-center text-slate-400 text-xs glass-card rounded-3xl border border-purple-900/30">
            <i class="fa-solid fa-spinner fa-spin text-3xl text-purple-400 mb-3"></i>
            <p>Memuat detail anime / manga dari server...</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const MEDIA_ID = @json(request()->route('id'));

    document.addEventListener('DOMContentLoaded', () => {
        loadMediaDetail();
    });

    async function loadMediaDetail() {
        const container = document.getElementById('detailContainer');
        try {
            const res = await apiFetch(`/media/${MEDIA_ID}`);
            const item = res.data;

            if (!item) {
                renderNotFound('Data media tidak ditemukan.');
                return;
            }

            document.title = `${item.title} — FlipPlay PRO`;

            const isAnime = item.type === 'anime';
            const badgeCls = isAnime
                ? 'bg-purple-500/20 text-purple-200 border-purple-400/40'
                : 'bg-cyan-500/20 text-cyan-200 border-cyan-400/40';

            const genres = (item.genre || '').split(',').map(g => g.trim()).filter(Boolean);
            const collectors = item.collected_by_users || [];

            if (AuthStorage.hasRole('creator')) {
                document.getElementById('creatorShortcut').innerHTML = `
                    <a href="/creator-studio" class="inline-flex items-center gap-2 rounded-full border border-purple-500/40 bg-purple-600/20 px-4 py-2 text-xs font-bold text-purple-200 hover:bg-purple-600 hover:text-white transition">
                        <i class="fa-solid fa-pen-to-square"></i> Kelola di Creator Studio
                    </a>
                `;
            }

            const coverHtml = item.thumbnail_url
                ? `<a href="${item.thumbnail_url}" target="_blank" title="Klik untuk melihat ukuran penuh" class="block group relative overflow-hidden rounded-2xl border border-purple-500/30 shadow-2xl">
                       <img src="${item.thumbnail_url}" alt="${escapeHtml(item.title)}" class="w-full h-[360px] sm:h-[420px] object-cover transition duration-500 group-hover:scale-105">
                       <span class="absolute bottom-3 right-3 rounded-lg bg-black/75 px-3 py-1.5 text-[11px] font-semibold text-white backdrop-blur-sm opacity-90">
                           <i class="fa-solid fa-up-right-from-square mr-1"></i> Buka Cover
                       </span>
                   </a>`
                : `<div class="w-full h-[360px] rounded-2xl bg-gradient-to-br from-purple-950/60 to-slate-900 border border-purple-900/30 flex flex-col items-center justify-center text-slate-400 text-xs">
                       <i class="fa-solid ${isAnime ? 'fa-film' : 'fa-book-open'} text-5xl mb-3 text-purple-400/70"></i>
                       <span>Cover belum diunggah</span>
                   </div>`;

            const actionBox = AuthStorage.isLoggedIn()
                ? `<div class="flex flex-wrap items-center gap-3 pt-2">
                       <select id="collectStatus" class="rounded-full border border-purple-800/50 bg-[#120d24] px-4 py-2.5 text-xs text-slate-200 focus:border-purple-400 focus:outline-none">
                           <option value="watching">Watching / Sedang Ditonton</option>
                           <option value="reading">Reading / Sedang Dibaca</option>
                           <option value="plan_to_consume">Plan to Consume / Rencana</option>
                           <option value="completed">Completed / Selesai</option>
                       </select>
                       <button id="btnDetailCollect" onclick="simpanKeKoleksiDetail(${item.id}, this)"
                               class="inline-flex items-center gap-2 rounded-full gradient-brand px-6 py-2.5 text-xs font-extrabold text-white shadow-lg glow-purple hover:brightness-110 transition">
                           <i class="fa-solid fa-bookmark"></i> Simpan ke Koleksi
                       </button>
                   </div>`
                : `<a href="/login" class="inline-flex items-center gap-2 rounded-full gradient-brand px-6 py-3 text-xs font-extrabold text-white shadow-lg glow-purple hover:brightness-110 transition">
                       <i class="fa-solid fa-right-to-bracket"></i> Login untuk Menyimpan ke Koleksi
                   </a>`;

            const collectorsHtml = collectors.length > 0
                ? `<div class="flex flex-wrap gap-2">
                       ${collectors.map(u => `
                           <span class="inline-flex items-center gap-2 rounded-full border border-purple-900/40 bg-[#120d24] px-3 py-1.5 text-xs text-slate-200">
                               <i class="fa-solid fa-circle-user text-purple-400"></i> ${escapeHtml(u.name)}
                           </span>
                       `).join('')}
                   </div>`
                : `<p class="text-xs text-slate-500 italic">Belum ada pengguna yang memasukkan judul ini ke koleksi.</p>`;

            container.innerHTML = `
                <article class="relative overflow-hidden rounded-3xl border border-purple-500/25 glass-card shadow-2xl">
                    ${item.thumbnail_url ? `<img src="${item.thumbnail_url}" alt="" class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-10 blur-xl scale-110">` : ''}

                    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-[340px_1fr] gap-8 p-6 sm:p-8 lg:p-10">
                        <div>
                            ${coverHtml}
                        </div>

                        <div class="flex flex-col justify-between space-y-6">
                            <div class="space-y-4">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="rounded-full border px-3 py-1 text-[11px] font-black uppercase tracking-wider ${badgeCls}">
                                        <i class="fa-solid ${isAnime ? 'fa-film' : 'fa-book-open'} mr-1"></i> ${escapeHtml(item.type)}
                                    </span>
                                    <span class="rounded-full border border-slate-700/60 bg-slate-900/60 px-3 py-1 text-[11px] font-mono text-slate-300">
                                        <i class="fa-regular fa-calendar mr-1 text-purple-400"></i> ${item.release_year || 'TBA'}
                                    </span>
                                </div>

                                <h1 class="text-3xl sm:text-4xl font-black text-white leading-tight">${escapeHtml(item.title)}</h1>

                                <div class="flex flex-wrap gap-2">
                                    ${genres.map(g => `<span class="rounded-lg bg-purple-950/60 border border-purple-800/40 px-3 py-1 text-[11px] font-semibold text-purple-200">${escapeHtml(g)}</span>`).join('')}
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 text-xs">
                                    <div class="rounded-2xl border border-purple-900/40 bg-[#0b0816]/80 p-3.5">
                                        <span class="text-slate-400 block text-[10px] uppercase tracking-wider font-bold">Studio / Author</span>
                                        <span class="text-white font-bold mt-1 block">${escapeHtml(item.creator || 'FlipPlay Studio')}</span>
                                    </div>
                                    <div class="rounded-2xl border border-purple-900/40 bg-[#0b0816]/80 p-3.5">
                                        <span class="text-slate-400 block text-[10px] uppercase tracking-wider font-bold">Total Pengoleksi</span>
                                        <span class="text-cyan-300 font-bold mt-1 block">${collectors.length} Pengguna</span>
                                    </div>
                                </div>

                                <div class="space-y-2 pt-2">
                                    <h2 class="text-xs font-extrabold uppercase tracking-wider text-purple-300">Sinopsis Lengkap</h2>
                                    <p class="text-sm leading-relaxed text-slate-300 whitespace-pre-line">
                                        ${escapeHtml(item.description || 'Belum ada sinopsis lengkap untuk judul ini.')}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-5 pt-5 border-t border-purple-900/30">
                                ${actionBox}

                                <div class="space-y-2">
                                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                        <i class="fa-solid fa-users mr-1 text-purple-400"></i> Dikoleksi Oleh (Relasi Eloquent)
                                    </h3>
                                    ${collectorsHtml}
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            `;
        } catch (err) {
            renderNotFound(err.message || 'Media tidak ditemukan.');
        }
    }

    function renderNotFound(msg) {
        document.getElementById('detailContainer').innerHTML = `
            <div class="py-16 px-6 text-center glass-card rounded-3xl border border-rose-500/30 space-y-4">
                <i class="fa-solid fa-circle-exclamation text-4xl text-rose-400"></i>
                <h2 class="text-xl font-bold text-white">Konten Tidak Ditemukan</h2>
                <p class="text-xs text-slate-400">${escapeHtml(msg)}</p>
                <a href="/#katalog" class="inline-flex items-center gap-2 rounded-full gradient-brand px-6 py-2.5 text-xs font-bold text-white">
                    Kembali ke Katalog
                </a>
            </div>
        `;
    }

    async function simpanKeKoleksiDetail(mediaId, btn) {
        const user = AuthStorage.getUser();
        if (!user) { window.location.href = '/login'; return; }
        const status = document.getElementById('collectStatus').value;
        setButtonLoading(btn, true, 'Menyimpan...');
        try {
            const res = await apiFetch(`/users/${user.id}/collections`, {
                method: 'POST',
                body: JSON.stringify({ media_id: mediaId, status }),
            });
            showGlobalToast('Berhasil', res.message || 'Berhasil ditambahkan ke koleksi.', 'success');
            loadMediaDetail();
        } catch (err) {
            const type = err.status === 409 ? 'warning' : 'error';
            showGlobalToast(err.status === 409 ? 'Sudah di Koleksi' : 'Gagal', err.message, type);
        } finally {
            setButtonLoading(btn, false);
        }
    }

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[s]));
    }
</script>
@endpush
