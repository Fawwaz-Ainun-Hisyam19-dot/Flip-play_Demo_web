@extends('layouts.app')

@section('title', 'Creator Studio — FlipPlay')

@section('content')
<div class="space-y-8">

    <!-- HEADER CREATOR STUDIO -->
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-800 pb-5">
        <div>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-500/30 text-[10px] font-bold uppercase">
                <i class="fa-solid fa-shield-halved"></i> Role: creator
            </span>
            <h1 class="text-2xl font-extrabold text-slate-100 mt-2">Creator Studio</h1>
            <p class="text-xs text-slate-400">Kelola konten Anime & Manga serta unggah cover/thumbnail ke public storage (<code class="text-emerald-400">/api/creator/media</code>)</p>
        </div>
        <a href="/" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition">
            <i class="fa-solid fa-eye mr-1.5"></i> Lihat Katalog Publik
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- FORM TAMBAH / EDIT KONTEN (FormData + File Upload) -->
        <section class="bg-slate-900/80 border border-slate-800 rounded-3xl p-6 space-y-5 h-fit">
            <div class="flex items-center justify-between">
                <h2 id="formTitle" class="text-base font-bold text-slate-100 flex items-center gap-2">
                    <i class="fa-solid fa-plus-circle text-emerald-400"></i> Tambah Konten Baru
                </h2>
                <button id="btnCancelEdit" type="button" onclick="resetFormMode()" class="hidden text-xs text-slate-400 hover:text-slate-200 underline">
                    Batal Edit
                </button>
            </div>

            <div id="studioFormAlert" class="hidden rounded-xl p-3 text-xs border"></div>

            <form id="creatorForm" onsubmit="submitCreatorForm(event)" class="space-y-4 text-xs" enctype="multipart/form-data">
                <input type="hidden" id="editingId" value="">

                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Judul Konten *</label>
                    <input type="text" id="title" name="title" placeholder="Contoh: Solo Leveling Season 2" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-slate-100 focus:outline-none focus:border-emerald-500">
                    <p id="err_title" class="text-rose-400 text-[11px] mt-1 hidden"></p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Jenis Media *</label>
                        <select id="type" name="type" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-slate-100 focus:outline-none focus:border-emerald-500">
                            <option value="anime">Anime</option>
                            <option value="manga">Manga</option>
                        </select>
                        <p id="err_type" class="text-rose-400 text-[11px] mt-1 hidden"></p>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Tahun Rilis</label>
                        <input type="number" id="release_year" name="release_year" value="2025" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-slate-100 focus:outline-none focus:border-emerald-500">
                        <p id="err_release_year" class="text-rose-400 text-[11px] mt-1 hidden"></p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Genre *</label>
                        <input type="text" id="genre" name="genre" placeholder="Action, Fantasy" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-slate-100 focus:outline-none focus:border-emerald-500">
                        <p id="err_genre" class="text-rose-400 text-[11px] mt-1 hidden"></p>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-300 mb-1">Studio / Author</label>
                        <input type="text" id="creator" name="creator" placeholder="A-1 Pictures" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-slate-100 focus:outline-none focus:border-emerald-500">
                        <p id="err_creator" class="text-rose-400 text-[11px] mt-1 hidden"></p>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Sinopsis</label>
                    <textarea id="description" name="description" rows="3" placeholder="Deskripsi singkat konten..." class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-slate-100 focus:outline-none focus:border-emerald-500"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-slate-300 mb-1">Cover / Thumbnail (JPG, PNG, WEBP max 2MB)</label>
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/webp" onchange="previewSelectedImage(event)" class="w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-500/15 file:text-emerald-300 hover:file:bg-emerald-500/25 cursor-pointer bg-slate-950 border border-slate-800 rounded-xl p-1.5">
                    <p id="err_thumbnail" class="text-rose-400 text-[11px] mt-1 hidden"></p>
                    <img id="thumbnailPreview" src="" alt="Preview Cover" class="hidden mt-3 w-full h-36 object-cover rounded-xl border border-slate-800">
                </div>

                <button type="submit" id="btnCreatorSubmit" class="w-full py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold transition shadow-lg shadow-emerald-500/20">
                    <i class="fa-solid fa-cloud-arrow-up mr-1.5"></i> Simpan Konten
                </button>
            </form>
        </section>

        <!-- DAFTAR KONTEN CREATOR -->
        <section class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-100">Daftar Konten Terkelola</h2>
                <button onclick="loadCreatorMedia()" class="px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800 hover:bg-slate-800 text-xs text-slate-300 transition">
                    <i class="fa-solid fa-rotate mr-1"></i> Refresh
                </button>
            </div>

            <div id="studioListContainer" class="space-y-3"></div>
        </section>

    </div>

</div>
@endsection

@push('scripts')
<script>
    // ROUTE GUARD: Hanya mengizinkan pengguna yang login DAN memiliki role 'creator'
    (function enforceCreatorGuard() {
        if (!AuthStorage.isLoggedIn()) {
            sessionStorage.setItem('flipplay_flash_error', 'Silakan login sebagai creator untuk mengakses Creator Studio.');
            window.location.href = '/login';
            return;
        }
        if (!AuthStorage.hasRole('creator')) {
            sessionStorage.setItem('flipplay_flash_error', 'Akses ditolak (403): Halaman Creator Studio hanya dapat diakses oleh role creator.');
            window.location.href = '/';
            return;
        }
    })();

    let loadedItems = [];

    document.addEventListener('DOMContentLoaded', () => {
        if (AuthStorage.isLoggedIn() && AuthStorage.hasRole('creator')) {
            loadCreatorMedia();
        }
    });

    async function loadCreatorMedia() {
        const container = document.getElementById('studioListContainer');
        container.innerHTML = `
            <div class="py-12 text-center text-slate-400 text-xs bg-slate-900/50 border border-slate-800 rounded-2xl">
                <i class="fa-solid fa-spinner fa-spin text-2xl text-emerald-400 mb-2"></i>
                <p>Memuat daftar konten Creator Studio...</p>
            </div>
        `;

        try {
            const res = await apiFetch('/creator/media');
            loadedItems = res.data || [];

            if (loadedItems.length === 0) {
                container.innerHTML = `
                    <div class="py-12 text-center text-slate-500 text-xs bg-slate-900/50 border border-slate-800 rounded-2xl">
                        Belum ada konten. Tambahkan konten pertama melalui form di sebelah kiri.
                    </div>
                `;
                return;
            }

            container.innerHTML = loadedItems.map(item => `
                <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-4 min-w-0">
                        ${item.thumbnail_url
                            ? `<a href="${item.thumbnail_url}" target="_blank" title="Buka gambar di tab baru">
                                   <img src="${item.thumbnail_url}" alt="${escapeHtml(item.title)}" class="w-20 h-20 object-cover rounded-xl border border-slate-700 shrink-0 hover:opacity-90">
                               </a>`
                            : `<div class="w-20 h-20 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-center text-slate-600 shrink-0">
                                   <i class="fa-regular fa-image text-xl"></i>
                               </div>`
                        }
                        <div class="min-w-0 space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded-full bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">${item.type}</span>
                                <span class="text-xs text-slate-500 font-mono">${item.release_year || '-'}</span>
                            </div>
                            <h3 class="font-bold text-slate-100 text-sm truncate">${escapeHtml(item.title)}</h3>
                            <p class="text-[11px] text-slate-400">${escapeHtml(item.genre)} • ${escapeHtml(item.creator || '-')}</p>
                            ${item.thumbnail_url
                                ? `<a href="${item.thumbnail_url}" target="_blank" class="inline-block text-[11px] text-teal-400 hover:underline break-all">
                                       <i class="fa-solid fa-link mr-1"></i> ${item.thumbnail_url}
                                   </a>`
                                : `<span class="text-[11px] text-slate-500 italic">Belum ada thumbnail</span>`
                            }
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0 w-full sm:w-auto justify-end">
                        <button onclick="startEdit(${item.id})" class="px-3 py-2 rounded-xl bg-sky-500/10 hover:bg-sky-500 hover:text-slate-950 text-sky-300 border border-sky-500/30 text-xs font-semibold transition">
                            <i class="fa-solid fa-pen-to-square mr-1"></i> Edit
                        </button>
                        <button onclick="deleteCreatorMedia(${item.id}, this)" class="px-3 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500 hover:text-white text-rose-400 border border-rose-500/20 text-xs font-semibold transition">
                            <i class="fa-solid fa-trash-can mr-1"></i> Hapus
                        </button>
                    </div>
                </div>
            `).join('');
        } catch (err) {
            container.innerHTML = `
                <div class="py-10 px-4 text-center text-rose-300 text-xs bg-rose-950/40 border border-rose-500/40 rounded-2xl">
                    <i class="fa-solid fa-ban text-2xl mb-2 text-rose-400"></i>
                    <p class="font-bold">Gagal Mengakses Creator Studio (HTTP ${err.status || 500})</p>
                    <p class="mt-1">${err.message}</p>
                </div>
            `;
        }
    }

    async function submitCreatorForm(e) {
        e.preventDefault();
        clearFormErrors();

        const btn = document.getElementById('btnCreatorSubmit');
        const alertBox = document.getElementById('studioFormAlert');
        const editingId = document.getElementById('editingId').value;

        // Gunakan FormData agar mendukung upload file multipart/form-data
        const formData = new FormData();
        formData.append('title', document.getElementById('title').value.trim());
        formData.append('type', document.getElementById('type').value);
        formData.append('genre', document.getElementById('genre').value.trim());
        formData.append('creator', document.getElementById('creator').value.trim());
        const yearVal = document.getElementById('release_year').value;
        if (yearVal) formData.append('release_year', yearVal);
        formData.append('description', document.getElementById('description').value.trim());

        const fileInput = document.getElementById('thumbnail');
        if (fileInput.files.length > 0) {
            formData.append('thumbnail', fileInput.files[0]);
        }

        // Method Spoofing (_method=PATCH) agar file upload di method update tetap terbaca oleh Laravel
        let endpoint = '/creator/media';
        if (editingId) {
            endpoint = `/creator/media/${editingId}`;
            formData.append('_method', 'PATCH');
        }

        setButtonLoading(btn, true, editingId ? 'Memperbarui...' : 'Mengunggah...');

        try {
            const res = await apiFetch(endpoint, {
                method: 'POST',
                body: formData,
            });

            showGlobalToast('Berhasil', res.message || 'Konten berhasil disimpan.', 'success');
            resetFormMode();
            loadCreatorMedia();
        } catch (err) {
            if (err.status === 422 && err.errors) {
                Object.entries(err.errors).forEach(([field, msgs]) => {
                    const el = document.getElementById(`err_${field}`);
                    if (el) {
                        el.textContent = msgs[0];
                        el.classList.remove('hidden');
                    }
                });
            }
            alertBox.textContent = err.message || 'Gagal menyimpan konten.';
            alertBox.className = 'rounded-xl p-3 text-xs border bg-rose-950/70 border-rose-500/40 text-rose-200 block';
        } finally {
            setButtonLoading(btn, false);
        }
    }

    function startEdit(id) {
        const item = loadedItems.find(x => x.id === id);
        if (!item) return;

        clearFormErrors();
        document.getElementById('editingId').value = item.id;
        document.getElementById('title').value = item.title || '';
        document.getElementById('type').value = item.type || 'anime';
        document.getElementById('genre').value = item.genre || '';
        document.getElementById('creator').value = item.creator || '';
        document.getElementById('release_year').value = item.release_year || '';
        document.getElementById('description').value = item.description || '';

        const preview = document.getElementById('thumbnailPreview');
        if (item.thumbnail_url) {
            preview.src = item.thumbnail_url;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }

        document.getElementById('formTitle').innerHTML = '<i class="fa-solid fa-pen-to-square text-sky-400"></i> Edit Konten #' + item.id;
        document.getElementById('btnCancelEdit').classList.remove('hidden');
        document.getElementById('btnCreatorSubmit').innerHTML = '<i class="fa-solid fa-floppy-disk mr-1.5"></i> Update Konten';
        document.getElementById('btnCreatorSubmit').dataset.originalHtml = '<i class="fa-solid fa-floppy-disk mr-1.5"></i> Update Konten';
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function resetFormMode() {
        clearFormErrors();
        document.getElementById('creatorForm').reset();
        document.getElementById('editingId').value = '';
        document.getElementById('thumbnailPreview').classList.add('hidden');
        document.getElementById('formTitle').innerHTML = '<i class="fa-solid fa-plus-circle text-emerald-400"></i> Tambah Konten Baru';
        document.getElementById('btnCancelEdit').classList.add('hidden');
        const submitBtn = document.getElementById('btnCreatorSubmit');
        submitBtn.innerHTML = '<i class="fa-solid fa-cloud-arrow-up mr-1.5"></i> Simpan Konten';
        submitBtn.dataset.originalHtml = '<i class="fa-solid fa-cloud-arrow-up mr-1.5"></i> Simpan Konten';
    }

    async function deleteCreatorMedia(id, btn) {
        if (!confirm('Apakah Anda yakin ingin menghapus konten ini secara permanen?')) return;
        setButtonLoading(btn, true, 'Menghapus...');
        try {
            const res = await apiFetch(`/creator/media/${id}`, { method: 'DELETE' });
            showGlobalToast('Dihapus', res.message || 'Konten berhasil dihapus.', 'success');
            loadCreatorMedia();
        } catch (err) {
            showGlobalToast('Gagal', err.message, 'error');
            setButtonLoading(btn, false);
        }
    }

    function previewSelectedImage(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('thumbnailPreview');
        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        }
    }

    function clearFormErrors() {
        ['title', 'type', 'genre', 'creator', 'release_year', 'thumbnail'].forEach(f => {
            const el = document.getElementById(`err_${f}`);
            if (el) {
                el.textContent = '';
                el.classList.add('hidden');
            }
        });
        document.getElementById('studioFormAlert').className = 'hidden';
    }

    function escapeHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[s]));
    }
</script>
@endpush
