@extends('layouts.app')

@section('title', 'Login — FlipPlay PRO')

@section('content')
<section class="relative min-h-[calc(100vh-80px)] flex items-center justify-center px-4 py-10 sm:px-6 lg:px-8 overflow-hidden">
    <!-- Ambient Glow Background -->
    <div class="pointer-events-none absolute -top-24 -left-24 h-96 w-96 rounded-full bg-purple-600/20 blur-[120px]"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-24 h-96 w-96 rounded-full bg-cyan-500/15 blur-[120px]"></div>

    <div class="relative z-10 w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 overflow-hidden rounded-3xl border border-purple-500/25 glass-card shadow-2xl shadow-purple-950/50">

        <!-- SISI KIRI: BRANDING & VISUAL SHOWCASE -->
        <div class="relative hidden lg:flex flex-col justify-between p-10 overflow-hidden border-r border-purple-900/30">
            <img src="/assets/Generated_Image_dy5pabdy5pabdy5p.jpeg" alt="FlipPlay Cinema"
                 class="absolute inset-0 h-full w-full object-cover opacity-45 scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-[#07050e] via-[#0d0720]/80 to-[#07050e]/50"></div>

            <div class="relative z-10">
                <span class="inline-flex items-center gap-2 rounded-full border border-purple-400/30 bg-purple-950/60 px-3.5 py-1 text-[11px] font-bold uppercase tracking-wider text-purple-200 backdrop-blur-md">
                    <i class="fa-solid fa-shield-halved text-cyan-300"></i> JWT Secured Access
                </span>
            </div>

            <div class="relative z-10 space-y-5">
                <h2 class="text-3xl font-black leading-tight text-white">
                    Selamat Datang Kembali di <span class="gradient-text">FlipPlay PRO</span>
                </h2>
                <p class="text-sm leading-relaxed text-slate-300">
                    Nikmati katalog anime & manga terbaru, simpan koleksi favoritmu, dan kelola konten eksklusif melalui Creator Studio.
                </p>

                <div class="space-y-3 pt-2 text-xs text-slate-200">
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-purple-500/20 text-purple-300 border border-purple-400/30">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <span>Autentikasi stateless berbasis <strong>JWT Bearer Token</strong></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-cyan-500/20 text-cyan-300 border border-cyan-400/30">
                            <i class="fa-solid fa-user-shield"></i>
                        </span>
                        <span>Akses berbasis peran (<strong>RBAC</strong>): User & Creator</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-indigo-500/20 text-indigo-300 border border-indigo-400/30">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                        </span>
                        <span>Upload cover & kelola media real-time di <strong>Creator Studio</strong></span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-6 border-t border-white/10 flex items-center justify-between text-[11px] text-slate-400">
                <span>FlipPlay Digital Platform</span>
                <span class="text-purple-300 font-semibold">4K UHD &bull; Ad-Free</span>
            </div>
        </div>

        <!-- SISI KANAN: FORM LOGIN -->
        <div class="p-7 sm:p-10 lg:p-12 flex flex-col justify-center bg-[#0b0816]/85">
            <div class="space-y-2 mb-7">
                <div class="inline-flex h-11 w-11 items-center justify-center rounded-2xl gradient-brand text-white shadow-lg shadow-purple-600/30 mb-1 lg:hidden">
                    <i class="fa-solid fa-play"></i>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-white">Masuk ke Akun</h1>
                <p class="text-xs text-slate-400">Masukkan email dan password yang terdaftar untuk melanjutkan.</p>
            </div>

            <div id="loginAlert" class="hidden mb-5 rounded-xl p-3.5 text-xs border"></div>

            <form id="loginForm" onsubmit="handleLogin(event)" class="space-y-5 text-xs">
                <div>
                    <label for="email" class="block font-semibold text-slate-200 mb-2">Alamat Email</label>
                    <div class="relative">
                        <i class="fa-regular fa-envelope absolute left-4 top-3.5 text-slate-400"></i>
                        <input type="email" id="email" autocomplete="email" placeholder="nama@flipplay.id"
                               class="w-full bg-[#120d24] border border-purple-900/50 rounded-xl pl-11 pr-4 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-500/30 transition">
                    </div>
                    <p id="err_email" class="text-rose-400 text-[11px] mt-1.5 hidden"></p>
                </div>

                <div>
                    <label for="password" class="block font-semibold text-slate-200 mb-2">Password</label>
                    <div class="relative">
                        <i class="fa-solid fa-key absolute left-4 top-3.5 text-slate-400"></i>
                        <input type="password" id="password" autocomplete="current-password" placeholder="Masukkan password Anda"
                               class="w-full bg-[#120d24] border border-purple-900/50 rounded-xl pl-11 pr-11 py-3 text-sm text-white placeholder-slate-500 focus:outline-none focus:border-purple-400 focus:ring-2 focus:ring-purple-500/30 transition">
                        <button type="button" onclick="togglePasswordVisibility('password', this)" aria-label="Tampilkan password"
                                class="absolute right-3.5 top-3 text-slate-400 hover:text-purple-300 transition p-0.5">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                    <p id="err_password" class="text-rose-400 text-[11px] mt-1.5 hidden"></p>
                </div>

                <button type="submit" id="btnLoginSubmit"
                        class="w-full py-3.5 rounded-full gradient-brand text-white text-sm font-extrabold transition shadow-xl glow-purple hover:brightness-110 active:scale-[0.99]">
                    <i class="fa-solid fa-right-to-bracket mr-2"></i> Masuk Sekarang
                </button>
            </form>

            <!-- Akun Demo Quick Fill -->
            <div class="mt-7 pt-6 border-t border-purple-900/30 space-y-3">
                <p class="text-[11px] text-slate-400 font-semibold flex items-center gap-1.5">
                    <i class="fa-solid fa-bolt text-purple-400"></i> Akun Demo Cepat (klik untuk isi otomatis):
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-[11px]">
                    <button type="button" onclick="fillDemo('vip_user@flipplay.id', 'password123')"
                            class="group flex items-center gap-3 p-3 rounded-2xl bg-[#120d24] border border-purple-900/40 hover:border-cyan-400/60 hover:bg-cyan-950/20 text-left transition">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-cyan-500/15 text-cyan-300">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <span class="min-w-0">
                            <span class="block font-bold text-cyan-300">Role: User</span>
                            <span class="block text-slate-400 truncate">vip_user@flipplay.id</span>
                        </span>
                    </button>
                    <button type="button" onclick="fillDemo('creator@flipplay.id', 'password123')"
                            class="group flex items-center gap-3 p-3 rounded-2xl bg-[#120d24] border border-purple-900/40 hover:border-purple-400/60 hover:bg-purple-950/30 text-left transition">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-purple-500/20 text-purple-300">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                        </span>
                        <span class="min-w-0">
                            <span class="block font-bold text-purple-300">Role: Creator</span>
                            <span class="block text-slate-400 truncate">creator@flipplay.id</span>
                        </span>
                    </button>
                </div>
            </div>

            <p class="mt-6 text-center text-xs text-slate-400">
                Belum punya akun? <a href="/register" class="text-purple-400 font-bold hover:text-purple-300 hover:underline">Daftar gratis di sini</a>
            </p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }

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

    function clearFieldErrors() {
        ['email', 'password'].forEach(f => {
            const el = document.getElementById(`err_${f}`);
            el.textContent = '';
            el.classList.add('hidden');
        });
        document.getElementById('loginAlert').className = 'hidden';
    }

    async function handleLogin(e) {
        e.preventDefault();
        clearFieldErrors();

        const btn = document.getElementById('btnLoginSubmit');
        const alertBox = document.getElementById('loginAlert');
        setButtonLoading(btn, true, 'Memverifikasi...');

        try {
            const res = await apiFetch('/auth/login', {
                method: 'POST',
                body: JSON.stringify({
                    email: document.getElementById('email').value.trim(),
                    password: document.getElementById('password').value,
                }),
            });

            AuthStorage.setSession(res.access_token, res.user);
            sessionStorage.setItem('flipplay_flash_success', `Selamat datang, ${res.user.name} (Role: ${res.user.role}).`);
            window.location.href = res.user.role === 'creator' ? '/creator-studio' : '/';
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
            alertBox.innerHTML = `<i class="fa-solid fa-circle-exclamation mr-1.5"></i> ${err.message || 'Login gagal.'}`;
            alertBox.className = 'mb-5 rounded-xl p-3.5 text-xs border bg-rose-950/70 border-rose-500/40 text-rose-200 block';
        } finally {
            setButtonLoading(btn, false);
        }
    }
</script>
@endpush
