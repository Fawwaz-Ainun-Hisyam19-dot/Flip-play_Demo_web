<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="color-scheme" content="dark" />
    <title>@yield('title', 'FlipPlay PRO | Platform Streaming & Reading Digital')</title>

    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20viewBox%3D%220%200%2032%2032%22%3E%3Crect%20width%3D%2232%22%20height%3D%2232%22%20rx%3D%229%22%20fill%3D%22%23a855f7%22/%3E%3Cpath%20d%3D%22m11%208%2013%208-13%208V8Z%22%20fill%3D%22%23ffffff%22/%3E%3C/svg%3E" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="/css/output.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #07050e; }
        .gradient-brand { background: linear-gradient(135deg, #9333ea 0%, #6366f1 55%, #06b6d4 100%); }
        .gradient-text { background: linear-gradient(135deg, #c084fc 0%, #818cf8 50%, #22d3ee 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .glass-nav { background: rgba(7, 5, 14, 0.85); backdrop-filter: blur(16px); }
        .glass-card { background: rgba(17, 13, 30, 0.72); backdrop-filter: blur(14px); }
        .glow-purple { box-shadow: 0 10px 35px -5px rgba(147, 51, 234, 0.45); }
    </style>
    <script>
        // Base URL API terpusat dari Environment Variable (.env)
        window.FLIPPLAY_CONFIG = {
            apiBaseUrl: @json(rtrim(env('VITE_API_BASE_URL', url('/api')), '/'))
        };
    </script>
</head>
<body class="bg-[#07050e] text-slate-100 min-h-screen flex flex-col antialiased selection:bg-purple-500/30 selection:text-purple-200">

    <!-- NAVBAR TERPADU TEMA FLIPPLAY PRO -->
    <header class="glass-nav sticky top-0 z-50 border-b border-purple-900/30">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-6 py-3.5 sm:px-10 lg:px-16">

            <!-- Logo Brand -->
            <a href="/" class="inline-flex items-center gap-3 group">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl gradient-brand text-white shadow-lg shadow-purple-600/30 transition-transform duration-300 group-hover:scale-110">
                    <svg viewBox="0 0 24 24" class="h-5 w-5 fill-current">
                        <path d="m8 5 11 7-11 7V5Z" />
                    </svg>
                </span>
                <span class="text-xl font-extrabold tracking-tight text-white flex items-center gap-1.5">
                    Flip<span class="gradient-text">Play</span>
                    <span class="rounded-md bg-purple-500/20 px-1.5 py-0.5 text-[10px] font-bold tracking-wider text-purple-300 border border-purple-500/30">PRO</span>
                </span>
            </a>

            <!-- Navigasi Utama Lengkap -->
            <nav class="flex flex-wrap items-center gap-2 sm:gap-4 text-xs font-semibold whitespace-nowrap">
                <a href="/#beranda" class="transition {{ request()->is('/') ? 'text-white' : 'text-slate-300 hover:text-white' }}">
                    Beranda
                </a>
                <a href="/#vibe-grid" class="hidden md:inline-block text-slate-300 transition hover:text-purple-300">
                    The Vibe Grid
                </a>
                <a href="/#katalog" class="text-slate-300 transition hover:text-purple-300">
                    Katalog
                </a>
                <a href="/#tentang" class="hidden xl:inline-block text-slate-300 transition hover:text-purple-300">
                    Tentang
                </a>
                <a href="/#kontak" class="hidden xl:inline-block text-slate-300 transition hover:text-purple-300">
                    Kontak
                </a>

                <!-- Muncul hanya saat sudah login -->
                <a id="navCollections" href="/collections" class="hidden transition {{ request()->is('collections') ? 'text-purple-300' : 'text-slate-300 hover:text-white' }}">
                    <i class="fa-solid fa-bookmark mr-1 text-purple-400"></i> Koleksi
                </a>

                <!-- Muncul HANYA untuk role 'creator' -->
                <a id="navCreatorStudio" href="/creator-studio" class="hidden rounded-full border border-purple-500/40 bg-purple-500/15 px-3 py-1.5 text-xs font-bold text-purple-200 transition hover:bg-purple-600 hover:text-white {{ request()->is('creator-studio') ? 'ring-2 ring-purple-400/50' : '' }}">
                    <i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Creator Studio
                </a>

                <!-- Guest Buttons -->
                <div id="navGuest" class="flex items-center gap-2 pl-2 border-l border-purple-900/40">
                    <a href="/login" class="rounded-full border border-purple-700/40 bg-purple-950/40 px-4 py-1.5 text-xs font-bold text-slate-200 transition hover:border-purple-400 hover:text-white">
                        Login
                    </a>
                    <a href="/register" class="rounded-full gradient-brand px-4 py-1.5 text-xs font-bold text-white shadow-lg shadow-purple-600/25 transition hover:scale-105">
                        Register
                    </a>
                </div>

                <!-- Authenticated User & Logout -->
                <div id="navAuth" class="hidden flex items-center gap-2 pl-2 border-l border-purple-900/40">
                    <div class="hidden sm:flex items-center gap-1.5 rounded-full border border-purple-800/40 bg-purple-950/30 px-2.5 py-1 text-xs">
                        <i class="fa-solid fa-circle-user text-purple-400"></i>
                        <span id="navUserName" class="max-w-[110px] truncate text-slate-100">User</span>
                        <span id="navUserRole" class="rounded-full px-1.5 py-0.5 text-[9px] font-bold uppercase">user</span>
                    </div>
                    <button id="btnLogout" onclick="performLogout()" class="rounded-full border border-rose-500/30 bg-rose-500/10 px-3 py-1.5 text-xs font-bold text-rose-300 transition hover:bg-rose-600 hover:text-white">
                        <i class="fa-solid fa-right-from-bracket mr-1"></i> Logout
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <!-- FLASH / TOAST NOTIFICATION -->
    <div id="toastWrapper" class="mx-auto w-full max-w-7xl px-6 sm:px-10 lg:px-16">
        <div id="globalToast" class="hidden mt-4 rounded-2xl p-4 border text-xs backdrop-blur-md">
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
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- FOOTER FLIPPLAY PRO -->
    <footer class="border-t border-purple-900/30 bg-[#05040a] py-10">
        <div class="mx-auto max-w-7xl px-6 sm:px-10 lg:px-16">
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between border-b border-purple-900/20 pb-6">
                <div>
                    <a href="/#beranda" class="inline-flex items-center gap-3">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl gradient-brand text-white text-sm font-bold">
                            <svg viewBox="0 0 24 24" class="h-4 w-4 fill-current"><path d="m8 5 11 7-11 7V5Z" /></svg>
                        </span>
                        <span class="text-lg font-black tracking-tight text-white">Flip<span class="gradient-text">Play</span></span>
                    </a>
                    <p class="mt-2 text-xs text-slate-400">Platform tontonan anime & bacaan digital dalam satu genggaman.</p>
                </div>
                <nav class="flex flex-wrap gap-6 text-xs text-slate-300 font-medium">
                    <a href="/#beranda" class="hover:text-purple-400 transition">Beranda</a>
                    <a href="/#vibe-grid" class="hover:text-purple-400 transition">The Vibe Grid</a>
                    <a href="/#katalog" class="hover:text-purple-400 transition">Katalog</a>
                    <a href="/#tentang" class="hover:text-purple-400 transition">Tentang Kami</a>
                    <a href="/#kontak" class="hover:text-purple-400 transition">Kontak</a>
                </nav>
            </div>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} FlipPlay Digital Platform. Laravel REST API + JWT Auth + RBAC.</p>
                <a href="/#beranda" class="text-purple-400 hover:text-white underline transition">Kembali ke atas &uarr;</a>
            </div>
        </div>
    </footer>

    <script src="/js/api.js"></script>
    <script>
        function showGlobalToast(title, msg, type = 'info') {
            const box = document.getElementById('globalToast');
            const icon = document.getElementById('globalToastIcon');
            document.getElementById('globalToastTitle').textContent = title;
            document.getElementById('globalToastMsg').textContent = msg;

            if (type === 'success') {
                box.className = 'mt-4 rounded-2xl p-4 border text-xs bg-emerald-950/80 border-emerald-500/40 text-emerald-200 block';
                icon.innerHTML = '<i class="fa-solid fa-circle-check text-emerald-400"></i>';
            } else if (type === 'error') {
                box.className = 'mt-4 rounded-2xl p-4 border text-xs bg-rose-950/80 border-rose-500/40 text-rose-200 block';
                icon.innerHTML = '<i class="fa-solid fa-circle-exclamation text-rose-400"></i>';
            } else if (type === 'warning') {
                box.className = 'mt-4 rounded-2xl p-4 border text-xs bg-amber-950/80 border-amber-500/40 text-amber-200 block';
                icon.innerHTML = '<i class="fa-solid fa-triangle-exclamation text-amber-400"></i>';
            } else {
                box.className = 'mt-4 rounded-2xl p-4 border text-xs bg-purple-950/80 border-purple-500/40 text-purple-200 block';
                icon.innerHTML = '<i class="fa-solid fa-circle-info text-purple-400"></i>';
            }
        }

        function hideGlobalToast() {
            document.getElementById('globalToast').className = 'hidden';
        }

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
                    roleBadge.className = 'rounded-full px-2 py-0.5 text-[10px] font-bold uppercase bg-purple-500/25 text-purple-200 border border-purple-400/40';
                } else {
                    navCreatorStudio.classList.add('hidden');
                    roleBadge.className = 'rounded-full px-2 py-0.5 text-[10px] font-bold uppercase bg-cyan-500/20 text-cyan-300 border border-cyan-500/30';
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
