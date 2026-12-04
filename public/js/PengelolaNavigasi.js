/**
 * ==============================================================================
 * KELAS: PengelolaNavigasi
 * ==============================================================================
 * Tanggung Jawab:
 * Mengatur interaktivitas menu drawer seluler (hamburger toggle),
 * penutupan otomatis saat tautan diklik, tombol Escape, dan penyesuaian breakpoint.
 */
class PengelolaNavigasi {
  constructor() {
    this.tombolToggle = document.querySelector('#menu-toggle');
    this.menuSeluler = document.querySelector('#mobile-menu');
    this.labelToggle = document.querySelector('#menu-label');
  }

  /**
   * Menginisialisasi seluruh event listener navigasi seluler
   */
  inisialisasi() {
    if (!this.tombolToggle || !this.menuSeluler || !this.labelToggle) return;

    // Event Klik tombol hamburger
    this.tombolToggle.addEventListener('click', () => this.alihMenu());

    // Event Klik setiap tautan di dalam menu seluler untuk otomatis menutup
    this.menuSeluler.querySelectorAll('a').forEach((tautan) => {
      tautan.addEventListener('click', () => this.tutupMenu());
    });

    // Event Tombol Escape pada keyboard untuk menutup menu
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && this.tombolToggle.getAttribute('aria-expanded') === 'true') {
        this.tutupMenu(true);
      }
    });

    // Otomatis menutup menu jika ukuran layar kembali ke ukuran desktop (>= 768px)
    window.matchMedia('(min-width: 768px)').addEventListener('change', (event) => {
      if (event.matches) {
        this.tutupMenu();
      }
    });
  }

  /**
   * Buka atau tutup menu seluler sesuai kondisi saat ini
   */
  alihMenu() {
    const sedangTerbuka = this.tombolToggle.getAttribute('aria-expanded') === 'true';
    this.menuSeluler.classList.toggle('hidden', sedangTerbuka);
    this.tombolToggle.setAttribute('aria-expanded', String(!sedangTerbuka));
    this.labelToggle.textContent = sedangTerbuka ? 'Menu' : 'Tutup';
  }

  /**
   * Menutup menu seluler dan mengembalikan status aksesibilitas
   */
  tutupMenu(kembalikanFokus = false) {
    this.menuSeluler.classList.add('hidden');
    this.tombolToggle.setAttribute('aria-expanded', 'false');
    this.labelToggle.textContent = 'Menu';
    if (kembalikanFokus) this.tombolToggle.focus();
  }
}
