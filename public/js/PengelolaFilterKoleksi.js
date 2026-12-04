/**
 * ==============================================================================
 * KELAS: PengelolaFilterKoleksi
 * ==============================================================================
 * Tanggung Jawab:
 * Mengatur filter tab kategori pada grid koleksi lokal
 * (All, Anime, Drama, Manga, Light Novel) serta efek animasi kartu.
 */
class PengelolaFilterKoleksi {
  constructor() {
    this.daftarTombolFilter = document.querySelectorAll('.filter-btn');
    this.daftarKartuKoleksi = document.querySelectorAll('.collection-card');
  }

  /**
   * Menginisialisasi event click pada seluruh tombol filter kategori
   */
  inisialisasi() {
    if (this.daftarTombolFilter.length === 0 || this.daftarKartuKoleksi.length === 0) return;

    this.daftarTombolFilter.forEach((tombol) => {
      tombol.addEventListener('click', () => {
        const kategori = tombol.getAttribute('data-filter');
        this.perbaruiTampilanTombol(tombol);
        this.saringKartu(kategori);
      });
    });
  }

  /**
   * Memperbarui visual styling tombol tab yang sedang aktif
   * @param {HTMLElement} tombolAktif - Tombol yang baru saja diklik
   */
  perbaruiTampilanTombol(tombolAktif) {
    this.daftarTombolFilter.forEach((tombol) => {
      tombol.classList.remove('bg-purple-600', 'text-white', 'shadow-lg', 'shadow-purple-600/30');
      tombol.classList.add('bg-purple-950/30', 'text-gray-300', 'border-purple-900/40');
    });

    tombolAktif.classList.remove('bg-purple-950/30', 'text-gray-300', 'border-purple-900/40');
    tombolAktif.classList.add('bg-purple-600', 'text-white', 'shadow-lg', 'shadow-purple-600/30');
  }

  /**
   * Menyaring kartu koleksi berdasarkan kategori terpilih
   * @param {string} kategoriTerpilih - Kategori yang difilter ('all', 'anime', dll.)
   */
  saringKartu(kategoriTerpilih) {
    this.daftarKartuKoleksi.forEach((kartu) => {
      const kategoriKartu = kartu.getAttribute('data-category');
      if (kategoriTerpilih === 'all' || kategoriTerpilih === kategoriKartu) {
        kartu.style.display = 'flex';
        kartu.classList.add('animate-fadeIn');
      } else {
        kartu.style.display = 'none';
      }
    });
  }
}
