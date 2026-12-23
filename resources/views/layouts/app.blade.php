<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FlipPlay — Platform Anime & Manga')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    <script>
        // Konfigurasi Base URL API terpusat dari Environment Variable (.env)
        window.FLIPPLAY_CONFIG = {
            apiBaseUrl: @json(rtrim(env('VITE_API_BASE_URL', url('/api')), '/'))
        };
    </script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <header class="border-b border-slate-800 bg-slate-900/90 backdrop-blur sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-500 to-teal-400 flex items-center justify-center text-slate-950 font-black text-lg shadow-lg shadow-emerald-500/20 group-hover:scale-105 transition">
                    <i class="fa-solid fa-play"></i>
                </div>
                <div>
                    <span class="text-lg font-extrabold tracking-tight bg-gradient-to-r from-emerald-400 to-teal-200 bg-clip-text text-transparent">
                        FlipPlay
                    </span>
                    <p class="text-[11px] text-slate-400">Anime & Manga Streaming • Modul 6</p>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="flex flex-wrap items-center gap-2 sm:gap-3 text-xs font-semibold">
                <a href="/" class="px-3 py-2 rounded-xl hover:bg-slate-800 transition {{ request()->is('/') ? 'bg-slate-800 text-emerald-400' : 'text-slate-300' }}">
                    <i class="fa-solid fa-house mr-1.5"></i> Katalog
                </a>

                <!-- Muncul hanya jika sudah login -->
                <a id="navCollections" href="/collections" class="hidden px-3 py-2 rounded-xl hover:bg-slate-800 transition {{ request()->is('collections') ? 'bg-slate-800 text-emerald-400' : 'text-slate-300' }}">
                    <i class="fa-solid fa-bookmark mr-1.5"></i> Koleksi Saya
                </a>

                <!-- Muncul HANYA jika role === 'creator' -->
                <a id="navCreatorStudio" href="/creator-studio" class="hidden px-3 py-2 rounded-xl border border-emerald-500/30 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-300 transition {{ request()->is('creator-studio') ? 'ring-2 ring-emerald-400/50' : '' }}">
                    <i class="fa-solid fa-wand-magic-sparkles mr-1.5"></i> Creator Studio
                </a>

                <!-- Guest Menu -->
                <div id="navGuest" class="flex items-center gap-2">
                    <a href="/login" class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 transition">
                        Login
                    </a>
                    <a href="/register" class="px-3.5 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold transition shadow-lg shadow-emerald-500/20">
                        Register
                    </a>
                </div>

                <!-- Authenticated User Info & Logout -->
                <div id="navAuth" class="hidden flex items-center gap-2.5 pl-2 border-l border-slate-800">
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-900 border border-slate-800">
                        <i class="fa-solid fa-circle-user text-emerald-400 text-sm"></i>
                        <span id="navUserName" class="text-slate-200 max-w-[140px] truncate">User</span>
                        <span id="navUserRole" class="px-2 py-0.5 text-[10px] uppercase font-bold rounded-full bg-slate-800 text-slate-300">user</span>
                    </div>
                    <button id="btnLogout" onclick="performLogout()" class="px-3.5 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500 hover:text-white text-rose-400 border border-rose-500/20 transition">
                        <i class="fa-solid fa-right-from-bracket mr-1"></i> Logout
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <!-- FLASH / TOAST NOTIFICATION -->
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4">
        <div id="globalToast" class="hidden rounded-2xl p-4 border text-xs transition-all">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div id="globalToastIcon" class="text-base mt-0.5"></div>
                    <div>
                        <h4 id="globalToastTitle" class="font-bold text-sm"></h4>
                        <p id="globalToastMsg" class="mt-0.5 opacity-90"></p>
                    </div>
                </div>
                <button onclick="hideGlobalToast()" class="opacity-60 hover:opacity-100 text-sm">✕</button>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="border-t border-slate-800/80 py-5 text-center text-xs text-slate-500">
        FlipPlay &copy; {{ date('Y') }} • Integrasi Frontend, JWT Auth, RBAC & File Upload (Modul 6 Web)
    </footer>

    <!-- API CLIENT SCRIPT -->
    <script src="/js/api.js"></script>
    <script>
        function showGlobalToast(title, msg, type = 'info') {
            const box = document.getElementById('globalToast');
            const icon = document.getElementById('globalToastIcon');
            document.getElementById('globalToastTitle').textContent = title;
            document.getElementById('globalToastMsg').textContent = msg;

            if (type === 'success') {
                box.className = 'rounded-2xl p-4 border text-xs bg-emerald-950/80 border-emerald-500/40 text-emerald-200 block';
                icon.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-400"></i>';
            } else if (type === 'error') {
                box.className = 'rounded-2xl p-4 border text-xs bg-rose-950/80 border-rose-500/40 text-rose-200 block';
                icon.innerHTML = '<i class="fa-solid fa-circle-exclamation text-rose-400"></i>';
            } else if (type === 'warning') {
                box.className = 'rounded-2xl p-4 border text-xs bg-amber-950/80 border-amber-500/40 text-amber-200 block';
                icon.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-amber-400"></i>';
            } else {
                box.className = 'rounded-2xl p-4 border text-xs bg-sky-950/80 border-sky-500/40 text-sky-200 block';
                icon.innerHTML = '<i class="fa-solid fa-circle-info text-sky-400"></i>';
            }
        }

        function hideGlobalToast() {
            document.getElementById('globalToast').className = 'hidden';
        }

        // Sinkronkan tampilan Navbar berdasarkan status login & role di localStorage
        function syncNavbarUI() {
            const isLoggedIn = AuthStorage.isLoggedIn();
            const user = AuthStorage.getUser();

            const navGuest = document.getElementById('navGuest');
            const navAuth = document.getElementById('navAuth');
            const navCollections = document.getElementById('navCollections');
            const navCreatorStudio = document.getElementById('navCreatorStudio');

            if (isLoggedIn && user) {
                navGuest.classList.add('hidden');
                navAuth.classList.remove('hidden');
                navCollections.classList.remove('hidden');

                document.getElementById('navUserName').textContent = user.name || user.email;
                const roleBadge = document.getElementById('navUserRole');
                roleBadge.textContent = user.role || 'user';

                if (user.role === 'creator') {
                    navCreatorStudio.classList.remove('hidden');
                    roleBadge.className = 'px-2 py-0.5 text-[10px] uppercase font-bold rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/30';
                } else {
                    navCreatorStudio.classList.add('hidden');
                    roleBadge.className = 'px-2 py-0.5 text-[10px] uppercase font-bold rounded-full bg-sky-500/20 text-sky-300 border border-sky-500/30';
                }
            } else {
                navGuest.classList.remove('hidden');
                navAuth.classList.add('hidden');
                navCollections.classList.add('hidden');
                navCreatorStudio.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            syncNavbarUI();

            // Tampilkan flash message jika ada (mis. hasil redirect 401, 403, atau logout)
            const flashErr = sessionStorage.getItem('flipplay_flash_error');
            if (flashErr) {
                showGlobalToast('Perhatian', flashErr, 'error');
                sessionStorage.removeItem('flipplay_flash_error');
            }
            const flashOk = sessionStorage.getItem('flipplay_flash_success');
            if (flashOk) {
                showGlobalToast('Berhasil', flashOk, 'success');
                sessionStorage.removeItem('flipplay_flash_success');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
