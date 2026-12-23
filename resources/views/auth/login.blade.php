@extends('layouts.app')

@section('title', 'Login — FlipPlay')

@section('content')
<div class="max-w-md mx-auto py-8">
    <div class="bg-slate-900/80 border border-slate-800 rounded-3xl p-6 sm:p-8 space-y-6 shadow-xl">
        <div class="space-y-1.5">
            <h1 class="text-2xl font-extrabold text-slate-100">Masuk ke FlipPlay</h1>
            <p class="text-xs text-slate-400">Autentikasi menggunakan JWT Token (<code class="text-emerald-400">POST /api/auth/login</code>)</p>
        </div>

        <div id="loginAlert" class="hidden rounded-xl p-3.5 text-xs border"></div>

        <form id="loginForm" onsubmit="handleLogin(event)" class="space-y-4 text-xs">
            <div>
                <label class="block font-semibold text-slate-300 mb-1.5">Email</label>
                <input type="email" id="email" placeholder="contoh: creator@flipplay.id" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-slate-100 focus:outline-none focus:border-emerald-500">
                <p id="err_email" class="text-rose-400 text-[11px] mt-1 hidden"></p>
            </div>

            <div>
                <label class="block font-semibold text-slate-300 mb-1.5">Password</label>
                <input type="password" id="password" placeholder="••••••••" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-slate-100 focus:outline-none focus:border-emerald-500">
                <p id="err_password" class="text-rose-400 text-[11px] mt-1 hidden"></p>
            </div>

            <button type="submit" id="btnLoginSubmit" class="w-full py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold transition shadow-lg shadow-emerald-500/20">
                Login
            </button>
        </form>

        <!-- Akun Demo Quick Fill -->
        <div class="border-t border-slate-800 pt-4 space-y-2.5">
            <p class="text-[11px] text-slate-400 font-semibold">Akun Demo Seeder (klik untuk isi otomatis):</p>
            <div class="grid grid-cols-2 gap-2 text-[11px]">
                <button type="button" onclick="fillDemo('vip_user@flipplay.id', 'password123')" class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 hover:border-sky-500/40 text-left transition">
                    <div class="font-bold text-sky-300">Role: user</div>
                    <div class="text-slate-400 truncate">vip_user@flipplay.id</div>
                </button>
                <button type="button" onclick="fillDemo('creator@flipplay.id', 'password123')" class="p-2.5 rounded-xl bg-slate-950 border border-slate-800 hover:border-emerald-500/40 text-left transition">
                    <div class="font-bold text-emerald-300">Role: creator</div>
                    <div class="text-slate-400 truncate">creator@flipplay.id</div>
                </button>
            </div>
        </div>

        <p class="text-center text-xs text-slate-400">
            Belum punya akun? <a href="/register" class="text-emerald-400 font-semibold hover:underline">Daftar di sini</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillDemo(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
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

            // Simpan JWT token dan data user (termasuk role) ke localStorage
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
            alertBox.textContent = err.message || 'Login gagal.';
            alertBox.className = 'rounded-xl p-3.5 text-xs border bg-rose-950/70 border-rose-500/40 text-rose-200 block';
        } finally {
            setButtonLoading(btn, false);
        }
    }
</script>
@endpush
