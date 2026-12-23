/**
 * ==============================================================================
 * FlipPlay Frontend API Client (Modul 6 - Integrasi Frontend)
 * ==============================================================================
 * - Base URL terpusat dari environment/konfigurasi Laravel
 * - Satu fungsi apiFetch() untuk seluruh request (GET, POST, PATCH, DELETE)
 * - Otomatis melampirkan JWT Bearer Token dari localStorage
 * - Otomatis menangani 401 Unauthorized (token kedaluwarsa / tidak valid)
 */

const API_BASE_URL = (window.FLIPPLAY_CONFIG && window.FLIPPLAY_CONFIG.apiBaseUrl)
    ? window.FLIPPLAY_CONFIG.apiBaseUrl
    : 'http://127.0.0.1:8000/api';

const AuthStorage = {
    getToken() {
        return localStorage.getItem('flipplay_token');
    },
    getUser() {
        try {
            const raw = localStorage.getItem('flipplay_user');
            return raw ? JSON.parse(raw) : null;
        } catch {
            return null;
        }
    },
    setSession(token, user) {
        localStorage.setItem('flipplay_token', token);
        localStorage.setItem('flipplay_user', JSON.stringify(user));
    },
    clearSession() {
        localStorage.removeItem('flipplay_token');
        localStorage.removeItem('flipplay_user');
    },
    isLoggedIn() {
        return Boolean(this.getToken() && this.getUser());
    },
    hasRole(role) {
        const user = this.getUser();
        return Boolean(user && user.role === role);
    }
};

/**
 * Penanganan global ketika token kedaluwarsa, dihapus, atau tidak valid (HTTP 401)
 */
function handleExpiredSession(message = 'Sesi Anda telah berakhir atau token tidak valid. Silakan login kembali.') {
    AuthStorage.clearSession();
    const isAuthPage = window.location.pathname === '/login' || window.location.pathname === '/register';
    if (!isAuthPage) {
        sessionStorage.setItem('flipplay_flash_error', message);
        window.location.href = '/login';
    }
}

/**
 * Fungsi Fetch Terpusat (apiFetch)
 * @param {string} endpoint - contoh: '/media', '/auth/login', '/creator/media'
 * @param {RequestInit} options - fetch options (method, body, headers, dll)
 */
async function apiFetch(endpoint, options = {}) {
    const token = AuthStorage.getToken();
    const isFormData = options.body instanceof FormData;

    const headers = {
        'Accept': 'application/json',
        ...(isFormData ? {} : { 'Content-Type': 'application/json' }),
        ...(options.headers || {}),
    };

    if (token) {
        headers['Authorization'] = `Bearer ${token}`;
    }

    const url = `${API_BASE_URL}${endpoint}`;
    const response = await fetch(url, {
        ...options,
        headers,
    });

    // Tangani 401 secara terpusat (kecuali saat endpoint login salah kredensial)
    if (response.status === 401 && !endpoint.startsWith('/auth/login')) {
        let msg = 'Sesi berakhir. Silakan login kembali.';
        try {
            const errJson = await response.json();
            if (errJson.message) msg = errJson.message;
        } catch {}
        handleExpiredSession(msg);
        throw { status: 401, message: msg, errors: {} };
    }

    let data = null;
    try {
        data = await response.json();
    } catch {
        data = null;
    }

    if (!response.ok) {
        throw {
            status: response.status,
            message: (data && data.message) ? data.message : `Terjadi kesalahan (HTTP ${response.status})`,
            errors: (data && data.errors) ? data.errors : {},
            raw: data,
        };
    }

    return data;
}

/**
 * Proses Logout Global: memanggil /api/auth/logout lalu menghapus token di localStorage
 */
async function performLogout() {
    try {
        if (AuthStorage.getToken()) {
            await apiFetch('/auth/logout', { method: 'POST' });
        }
    } catch (err) {
        // Tetap hapus token lokal meskipun request gagal (mis. token sudah kedaluwarsa)
        console.warn('Logout API info:', err);
    } finally {
        AuthStorage.clearSession();
        sessionStorage.setItem('flipplay_flash_success', 'Anda telah berhasil logout.');
        window.location.href = '/login';
    }
}

/**
 * Helper UI: Mengatur tombol submit agar tidak double-submit & menampilkan loading state
 */
function setButtonLoading(button, isLoading, loadingText = 'Memproses...') {
    if (!button) return;
    if (isLoading) {
        if (!button.dataset.originalHtml) {
            button.dataset.originalHtml = button.innerHTML;
        }
        button.disabled = true;
        button.classList.add('opacity-70', 'cursor-not-allowed');
        button.innerHTML = `<i class="fa-solid fa-spinner fa-spin mr-2"></i>${loadingText}`;
    } else {
        button.disabled = false;
        button.classList.remove('opacity-70', 'cursor-not-allowed');
        if (button.dataset.originalHtml) {
            button.innerHTML = button.dataset.originalHtml;
        }
    }
}
