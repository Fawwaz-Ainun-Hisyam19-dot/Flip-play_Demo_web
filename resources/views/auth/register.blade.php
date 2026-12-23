@extends('layouts.app')

@section('title', 'Register — FlipPlay PRO')

@section('content')
<section class="relative min-h-[calc(100vh-80px)] flex items-center justify-center px-4 py-10 sm:px-6 lg:px-8 overflow-hidden">
    <!-- Ambient Glow Background -->
    <div class="pointer-events-none absolute -top-24 -right-24 h-96 w-96 rounded-full bg-purple-600/20 blur-[120px]"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-cyan-500/15 blur-[120px]"></div>

    <div class="relative z-10 w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 overflow-hidden rounded-3xl border border-purple-500/25 glass-card shadow-2xl shadow-purple-950/50">

        <!-- SISI KIRI: BRANDING & VISUAL SHOWCASE -->
        <div class="relative hidden lg:flex flex-col justify-between p-10 overflow-hidden border-r border-purple-900/30">
            <img src="/assets/Generated_Image_dy5pabdy5pabdy5p.jpeg" alt="FlipPlay Cinema"
                 class="absolute inset-0 h-full w-full object-cover opacity-45 scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-[#07050e] via-[#0d0720]/80 to-[#07050e]/50"></div>

            <div class="relative z-10">
                <span class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-950/50 px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-cyan-200 backdrop-blur-md">
                    <i class="fa-solid fa-sparkles text-cyan-300"></i> Free Account Registration
                </span>
            </div>

            <div class="relative z-10 space-y-5">
                <h2 class="text-3xl font-black leading-tight text-white">
                    Bergabung dengan Komunitas <span class="gradient-text">FlipPlay PRO</span>
                </h2>
                <p class="text-sm leading-relaxed text-slate-300">
                    Buat akun gratis untuk menyimpan daftar anime & manga favoritmu ke koleksi pribadi yang tersinkron dengan database.
                </p>

                <div class="space-y-3 pt-2 text-xs text-slate-200">
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-cyan-500/20 text-cyan-300 border border-cyan-400/30">
                            <i class="fa-solid fa-user-check"></i>
                        </span>
                        <span>Role default otomatis <strong>user</strong> (aman dari privilege escalation)</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-purple-500/20 text-purple-300 border border-purple-400/30">
                            <i class="fa-solid fa-bookmark"></i>
                        </span>
                        <span>Simpan & kelola koleksi tontonan/bacaan pribadi</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-500/20 text-indigo-300 border border-indigo-400/30">
                            <i class="fa-solid fa-shield-halved"></i>
                        </span>
                        <span>Password di-hash otomatis & validasi form real-time</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-6 border-t border-white/10 flex items-center justify-between text-[11px] text-slate-400">
                <span>FlipPlay Digital Platform</span>
                <span class="text-cyan-300 font-semibold">Protected by Laravel</span>
            </div>
        </div>

        <!-- SISI KANAN: FORM REGISTER -->
        <div class="p-7 sm:p-10 lg:p-12 flex flex-col justify-center bg-[#0b0816]/85">
            <div class="space-y-2 mb-6">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-2xl gradient-brand text-white shadow-lg shadow-purple-600/30 mb-1 lg:hidden">
                    <i class="fa-solid fa-user-plus"></i>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-white">Buat Akun Baru</h1>
                <p class="text-xs text-slate-400">Lengkapi data di bawah ini. Akun baru otomatis mendapat role <strong class="text-cyan-300">user</strong>.</p>
            </div>

            <div id="registerAlert" class="hidden mb-5 rounded-xl p-3.5 text-xs border"></div>

            <form id="registerForm" onsubmit="handleRegister(event)" class="space-y-4 text-xs">
                <div>
                    <label for="name" class="block font-semibold text-slate-200 mb-1.5">Nama Lengkap</label>
                    <div class="relative">
                        <i class="fa-regular fa-user absolute left-4 top-3.5 text-slate-400"></i>
                        <input type="text" id="name" autocomplete="name" placeholder="Nama lengkap Anda"
                               class="w-full bg-[#120d24] border border-purple-900/50 rounded-xl pl-11 pr-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-500/30 transition">
                    </div>
                    <p id="err_name" class="text-rose-400 text-[11px] mt-1 hidden"></p>
                </div>

                <div>
                    <label for="email" class="block font-semibold text-slate-200 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <i class="fa-regular fa-envelope absolute left-4 top-3.5 text-slate-400"></i>
                        <input type="email" id="email" autocomplete="email" placeholder="email@contoh.com"
                               class="w-full bg-[#120d24] border border-purple-900/50 rounded-xl pl-11 pr-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-500/30 transition">
                    </div>
                    <p id="err_email" class="text-rose-400 text-[11px] mt-1 hidden"></p>
                </div>

                <div>
                    <label for="password" class="block font-semibold text-slate-200 mb-1.5">Password (minimal 6 karakter)</label>
                    <div class="relative">
                        <i class="fa-solid fa-key absolute left-4 top-3.5 text-slate-400"></i>
                        <input type="password" id="password" autocomplete="new-password" placeholder="Buat password"
                               class="w-full bg-[#120d24] border border-purple-900/50 rounded-xl pl-11 pr-11 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-500/30 transition">
                        <button type="button" onclick="togglePasswordVisibility('password', this)" aria-label="Tampilkan password"
                                class="absolute right-3.5 top-3 text-slate-400 hover:text-purple-300 transition p-0.5">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    <p id="err_password" class="text-rose-400 text-[11px] mt-1 hidden"></p>
                </div>

                <div>
                    <label for="password_confirmation" class="block font-semibold text-slate-200 mb-1.5">Konfirmasi Password</label>
                    <div class="relative">
                        <i class="fa-solid fa-shield absolute left-4 top-3.5 text-slate-400"></i>
                        <input type="password" id="password_confirmation" autocomplete="new-password" placeholder="Ulangi password"
                               class="w-full bg-[#120d24] border border-purple-900/50 rounded-xl pl-11 pr-11 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-500/30 transition">
                        <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)" aria-label="Tampilkan konfirmasi password"
                                class="absolute right-3.5 top-3 text-slate-400 hover:text-purple-300 transition p-0.5">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" id="btnRegisterSubmit"
                        class="w-full mt-2 py-3.5 rounded-full gradient-brand text-white text-sm font-extrabold transition shadow-xl glow-purple hover:brightness-110 active:scale-[0.99]">
                    <i class="fa-solid fa-user-plus mr-2"></i> Daftar Sekarang
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-400">
                Sudah punya akun? <a href="/login" class="text-purple-400 font-bold hover:text-purple-300 hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fa-regular fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fa-regular fa-eye';
        }
    }

    function clearRegisterErrors() {
        ['name', 'email', 'password'].forEach(f => {
            const el = document.getElementById(`err_${f}`);
            el.textContent = '';
            el.classList.add('hidden');
        });
        document.getElementById('registerAlert').className = 'hidden';
    }

    async function handleRegister(e) {
        e.preventDefault();
        clearRegisterErrors();

        const btn = document.getElementById('btnRegisterSubmit');
        const alertBox = document.getElementById('registerAlert');
        setButtonLoading(btn, true, 'Mendaftarkan...');

        try {
            await apiFetch('/auth/register', {
                method: 'POST',
                body: JSON.stringify({
                    name: document.getElementById('name').value.trim(),
                    email: document.getElementById('email').value.trim(),
                    password: document.getElementById('password').value,
                    password_confirmation: document.getElementById('password_confirmation').value,
                }),
            });

            sessionStorage.setItem('flipplay_flash_success', 'Registrasi berhasil! Silakan login dengan akun baru Anda.');
            window.location.href = '/login';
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
            alertBox.innerHTML = `<i class="fa-solid fa-circle-exclamation mr-1.5"></i> ${err.message || 'Registrasi gagal. Periksa kembali input Anda.'}`;
            alertBox.className = 'mb-5 rounded-xl p-3.5 text-xs border bg-rose-950/70 border-rose-500/40 text-rose-200 block';
        } finally {
            setButtonLoading(btn, false);
        }
    }
</script>
@endpush
