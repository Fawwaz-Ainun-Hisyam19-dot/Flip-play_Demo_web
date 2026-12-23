@extends('layouts.app')

@section('title', 'Koleksi Saya — FlipPlay PRO')

@section('content')
<div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-16 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-purple-900/30 pb-5">
        <div>
            <h1 class="text-2xl font-black text-white">Koleksi <span class="gradient-text">Media Saya</span></h1>
            <p class="text-xs text-slate-400">Protected Route (<code class="text-purple-300">GET /api/users/{id}/collections</code>)</p>
        </div>
        <a href="/#katalog" class="px-4 py-2 rounded-full border border-purple-700/40 bg-purple-950/40 hover:bg-purple-900/40 text-xs font-semibold text-slate-200 transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Katalog
        </a>
    </div>

    <div id="collectionContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5"></div>
</div>
@endsection

@push('scripts')
<script>
    if (!AuthStorage.isLoggedIn()) {
        sessionStorage.setItem('flipplay_flash_error', 'Silakan login terlebih dahulu untuk mengakses Koleksi Saya.');
        window.location.href = '/login';
    }

    document.addEventListener('DOMContentLoaded', loadMyCollections);

    async function loadMyCollections() {
        const user = AuthStorage.getUser();
        if (!user) return;

        const container = document.getElementById('collectionContainer');
        container.innerHTML = `
            <div class="col-span-full py-12 text-center text-slate-400 text-xs">
                <i class="fa-solid fa-spinner fa-spin text-2xl text-purple-400 mb-2"></i>
                <p>Memuat koleksi pribadi...</p>
            </div>
        `;

        try {
            const res = await apiFetch(`/users/${user.id}/collections`);
            const items = res.data?.media_collection || [];

            if (items.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full py-14 text-center text-slate-400 text-xs glass-card border border-purple-900/30 rounded-3xl">
                        Koleksi Anda masih kosong. Tambahkan anime atau manga dari halaman Katalog.
                    </div>
                `;
                return;
            }

            container.innerHTML = items.map(m => `
                <div class="group glass-card border border-purple-900/30 hover:border-purple-500/50 rounded-3xl p-4 flex flex-col justify-between gap-3 transition">
                    <a href="/media/${m.id}" class="block space-y-2 focus:outline-none">
                        ${m.thumbnail_url
                            ? `<img src="${m.thumbnail_url}" alt="${m.title}" class="w-full h-40 object-cover rounded-2xl border border-purple-900/30 group-hover:scale-[1.02] transition">`
                            : `<div class="w-full h-40 rounded-2xl bg-gradient-to-br from-purple-950/60 to-slate-900 border border-purple-900/30 flex items-center justify-center text-purple-400/60"><i class="fa-solid ${m.type === 'anime' ? 'fa-film' : 'fa-book-open'} text-3xl"></i></div>`}
                        <div class="flex items-center justify-between text-[10px]">
                            <span class="uppercase font-bold px-2.5 py-0.5 rounded-full bg-purple-500/20 text-purple-300 border border-purple-500/30">${m.type}</span>
                            <span class="text-cyan-300 font-semibold">${m.collection_status || 'watching'}</span>
                        </div>
                        <h3 class="font-bold text-white group-hover:text-purple-300 text-sm transition">${m.title}</h3>
                        <p class="text-[11px] text-slate-400">${m.genre}</p>
                    </a>
                    <div class="flex items-center gap-2 pt-2 border-t border-purple-900/30">
                        <a href="/media/${m.id}" class="flex-1 text-center py-2 rounded-full border border-purple-500/30 bg-purple-950/40 hover:bg-purple-600/30 text-purple-200 text-xs font-semibold transition">
                            Detail
                        </a>
                        <button onclick="removeFromCollection(${m.id}, this)" class="flex-1 py-2 rounded-full bg-rose-500/10 hover:bg-rose-600 hover:text-white text-rose-300 border border-rose-500/30 text-xs font-semibold transition">
                            <i class="fa-solid fa-trash-can mr-1"></i> Hapus
                        </button>
                    </div>
                </div>
            `).join('');
        } catch (err) {
            container.innerHTML = `
                <div class="col-span-full py-10 text-center text-rose-300 text-xs bg-rose-950/30 border border-rose-500/30 rounded-3xl">
                    ${err.message}
                </div>
            `;
        }
    }

    async function removeFromCollection(mediaId, btn) {
        if (!confirm('Hapus media ini dari koleksi pribadi Anda?')) return;
        const user = AuthStorage.getUser();
        setButtonLoading(btn, true, 'Menghapus...');
        try {
            const res = await apiFetch(`/users/${user.id}/collections/${mediaId}`, { method: 'DELETE' });
            showGlobalToast('Dihapus', res.message || 'Media dihapus dari koleksi.', 'success');
            loadMyCollections();
        } catch (err) {
            showGlobalToast('Gagal', err.message, 'error');
            setButtonLoading(btn, false);
        }
    }
</script>
@endpush
