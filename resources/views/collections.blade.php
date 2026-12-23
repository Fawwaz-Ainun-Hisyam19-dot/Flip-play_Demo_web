@extends('layouts.app')

@section('title', 'Koleksi Saya — FlipPlay')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-100">Koleksi Media Saya</h1>
            <p class="text-xs text-slate-400">Protected Route (<code class="text-emerald-400">GET /api/users/{id}/collections</code>)</p>
        </div>
        <a href="/" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition">
            <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Katalog
        </a>
    </div>

    <div id="collectionContainer" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4"></div>
</div>
@endsection

@push('scripts')
<script>
    // Route Guard: Wajib login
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
                <i class="fa-solid fa-spinner fa-spin text-2xl text-emerald-400 mb-2"></i>
                <p>Memuat koleksi pribadi...</p>
            </div>
        `;

        try {
            const res = await apiFetch(`/users/${user.id}/collections`);
            const items = res.data?.media_collection || [];

            if (items.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full py-14 text-center text-slate-500 text-xs bg-slate-900/50 border border-slate-800 rounded-2xl">
                        Koleksi Anda masih kosong. Tambahkan anime atau manga dari halaman Katalog.
                    </div>
                `;
                return;
            }

            container.innerHTML = items.map(m => `
                <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-4 flex flex-col justify-between gap-3">
                    <div class="space-y-2">
                        ${m.thumbnail_url
                            ? `<img src="${m.thumbnail_url}" alt="${m.title}" class="w-full h-36 object-cover rounded-xl border border-slate-800">`
                            : ''}
                        <div class="flex items-center justify-between text-[10px]">
                            <span class="uppercase font-bold px-2 py-0.5 rounded-full bg-teal-500/15 text-teal-300 border border-teal-500/30">${m.type}</span>
                            <span class="text-slate-400">${m.collection_status || 'watching'}</span>
                        </div>
                        <h3 class="font-bold text-slate-100 text-sm">${m.title}</h3>
                        <p class="text-[11px] text-slate-400">${m.genre}</p>
                    </div>
                    <button onclick="removeFromCollection(${m.id}, this)" class="w-full py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500 hover:text-white text-rose-400 border border-rose-500/20 text-xs font-semibold transition">
                        <i class="fa-solid fa-trash-can mr-1.5"></i> Hapus dari Koleksi
                    </button>
                </div>
            `).join('');
        } catch (err) {
            container.innerHTML = `
                <div class="col-span-full py-10 text-center text-rose-400 text-xs bg-rose-950/30 border border-rose-500/30 rounded-2xl">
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
