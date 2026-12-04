/**
 * ==============================================================================
 * FLIPPLAY - APLIKASI WEB STREAMING & DIGITAL READING
 * File Utama: script.js (Orkestrator Aplikasi)
 * ==============================================================================
 * 
 * Seluruh kelas modul fungsional telah dipisahkan ke dalam folder `src/js/`:
 * 1. src/js/PengelolaNavigasi.js       -> Menu seluler (hamburger drawer)
 * 2. src/js/PengelolaFilterKoleksi.js  -> Tab filter kategori koleksi lokal
 * 3. src/js/PengelolaModalVideo.js     -> Modal popup pratinjau video trailer
 * 4. src/js/PengelolaFormulirKontak.js -> Validasi & pratinjau formulir kontak
 * 5. src/js/LayananAPIAnime.js         -> Layanan Fetch API multi-tingkat (Jikan, Kitsu, Lokal)
 * 6. src/js/PengelolaGridVibe.js       -> Manajemen filter, search, & render The Vibe Grid
 */

// ==============================================================================
// KELAS UTAMA: AplikasiFlipPlay
// Bertanggung jawab mengorkestrasi dan menjalankan seluruh modul kelas aplikasi.
// ==============================================================================
class AplikasiFlipPlay {
  constructor() {
    this.pengelolaNavigasi = new PengelolaNavigasi();
    this.pengelolaFilterKoleksi = new PengelolaFilterKoleksi();
    this.pengelolaModalVideo = new PengelolaModalVideo();
    this.pengelolaFormulirKontak = new PengelolaFormulirKontak();
    this.layananAPI = new LayananAPIAnime();
    this.pengelolaGridVibe = new PengelolaGridVibe(this.layananAPI);
  }

  /**
   * Menjalankan seluruh inisialisasi aplikasi saat dokumen HTML siap
   */
  jalankan() {
    this.pengelolaNavigasi.inisialisasi();
    this.pengelolaFilterKoleksi.inisialisasi();
    this.pengelolaModalVideo.inisialisasi();
    this.pengelolaFormulirKontak.inisialisasi();
    this.pengelolaGridVibe.inisialisasi();

    console.log('🚀 [AplikasiFlipPlay] Seluruh modul kelas OOP berhasil diinisialisasi.');
  }
}

// Inisialisasi Aplikasi Saat Seluruh Elemen DOM Selesai Dimuat
document.addEventListener('DOMContentLoaded', () => {
  const aplikasi = new AplikasiFlipPlay();
  aplikasi.jalankan();
});
