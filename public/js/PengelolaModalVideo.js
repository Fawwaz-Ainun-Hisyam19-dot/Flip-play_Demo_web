/**
 * ==============================================================================
 * KELAS: PengelolaModalVideo
 * ==============================================================================
 * Tanggung Jawab:
 * Mengatur sembulan modal pratinjau cuplikan video trailer
 * (membuka, memutar otomatis, menjeda, menutup dengan tombol atau Escape key).
 */
class PengelolaModalVideo {
  constructor() {
    this.elemenModal = document.querySelector('#video-modal');
    this.tombolTutup = document.querySelector('#close-modal');
    this.elemenVideo = document.querySelector('#modal-video');
    this.daftarTombolPutar = document.querySelectorAll('.play-modal-btn');
  }

  /**
   * Menginisialisasi seluruh event listener modal video
   */
  inisialisasi() {
    if (!this.elemenModal || !this.elemenVideo) return;

    // Pasang event klik pada semua tombol putar trailer
    this.daftarTombolPutar.forEach((tombol) => {
      tombol.addEventListener('click', (event) => {
        event.preventDefault();
        this.bukaModal();
      });
    });

    // Event tombol tutup
    if (this.tombolTutup) {
      this.tombolTutup.addEventListener('click', () => this.tutupModal());
    }

    // Klik di area luar konten (latar belakang redup) untuk menutup
    this.elemenModal.addEventListener('click', (event) => {
      if (event.target === this.elemenModal) this.tutupModal();
    });

    // Tekan tombol Escape keyboard untuk menutup modal
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && !this.elemenModal.classList.contains('hidden')) {
        this.tutupModal();
      }
    });
  }

  /**
   * Menampilkan modal dan memutar video secara otomatis
   */
  bukaModal() {
    this.elemenModal.classList.remove('hidden');
    this.elemenModal.classList.add('flex');
    this.elemenVideo.play().catch(() => {});
  }

  /**
   * Menyembunyikan modal dan menjeda pemutaran video
   */
  tutupModal() {
    this.elemenModal.classList.add('hidden');
    this.elemenModal.classList.remove('flex');
    this.elemenVideo.pause();
  }
}
