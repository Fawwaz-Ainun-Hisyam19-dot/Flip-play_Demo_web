@extends('layouts.app')

@section('title', 'Register — FlipPlay PRO')

@section('content')
<div class="mx-auto max-w-md px-6 py-12">
    <div class="glass-card border border-purple-900/40 rounded-3xl p-6 sm:p-8 space-y-6 shadow-2xl">
        <div class="space-y-1.5">
            <h1 class="text-2xl font-black text-white">Daftar <span class="gradient-text">Akun Baru</span></h1>
            <p class="text-xs text-slate-400">Role default otomatis <code class="text-cyan-300">user</code> (<code class="text-purple-300">POST /api/auth/register</code>)</p>
        </div>

        <div id="registerAlert" class="hidden rounded-xl p-3.5 text-xs border"></div>

        <form id="registerForm" onsubmit="handleRegister(event)" class="space-y-4 text-xs">
            <div>
                <label class="block font-semibold text-slate-300 mb-1.5">Nama Lengkap</label>
                <input type="text" id="name" placeholder="Nama Anda" class="w-full bg-[#07050e] border border-purple-900/40 rounded-xl px-4 py-2.5 text-slate-100 focus:outline-none focus:border-purple-500">
                <p id="err_name" class="text-rose-400 text-[11px] mt-1 hidden"></p>
            </div>

            <div>
                <label class="block font-semibold text-slate-300 mb-1.5">Email</label>
                <input type="email" id="email" placeholder="email@contoh.com" class="w-full bg-[#07050e] border border-purple-900/40 rounded-xl px-4 py-2.5 text-slate-100 focus:outline-none focus:border-purple-500">
                <p id="err_email" class="text-rose-400 text-[11px] mt-1 hidden"></p>
            </div>

            <div>
                <label class="block font-semibold text-slate-300 mb-1.5">Password (minimal 6 karakter)</label>
                <input type="password" id="password" placeholder="••••••••" class="w-full bg-[#07050e] border border-purple-900/40 rounded-xl px-4 py-2.5 text-slate-100 focus:outline-none focus:border-purple-500">
                <p id="err_password" class="text-rose-400 text-[11px] mt-1 hidden"></p>
            </div>

            <div>
                <label class="block font-semibold text-slate-300 mb-1.5">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" placeholder="••••••••" class="w-full bg-[#07050e] border border-purple-900/40 rounded-xl px-4 py-2.5 text-slate-100 focus:outline-none focus:border-purple-500">
            </div>

            <button type="submit" id="btnRegisterSubmit" class="w-full py-3 rounded-full gradient-brand text-white font-extrabold transition shadow-lg glow-purple hover:brightness-110">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-xs text-slate-400">
            Sudah punya akun? <a href="/login" class="text-purple-400 font-semibold hover:underline">Login di sini</a>
        </p>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
            alertBox.textContent = err.message || 'Registrasi gagal. Periksa kembali input Anda.';
            alertBox.className = 'rounded-xl p-3.5 text-xs border bg-rose-950/70 border-rose-500/40 text-rose-200 block';
        } finally {
            setButtonLoading(btn, false);
        }
    }
</script>
@endpush
