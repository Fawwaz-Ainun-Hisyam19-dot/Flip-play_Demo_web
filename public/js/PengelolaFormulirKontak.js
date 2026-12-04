/**
 * ==============================================================================
 * KELAS: PengelolaFormulirKontak
 * ==============================================================================
 * Tanggung Jawab:
 * Mengatur validasi masukan formulir kontak dan pembuatan notifikasi
 * umpan balik pratinjau pesan pengguna secara interaktif.
 */
class PengelolaFormulirKontak {
  constructor() {
    this.formulir = document.querySelector('#contact-form');
    this.statusPesan = document.querySelector('#form-status');
  }

  /**
   * Menginisialisasi event listener pengiriman formulir
   */
  inisialisasi() {
    if (!this.formulir || !this.statusPesan) return;

    this.formulir.addEventListener('submit', (event) => this.tanganiKirim(event));
  }

  /**
   * Menangani pengiriman formulir, validasi teks, dan menampilkan pratinjau pesan
   * @param {SubmitEvent} event - Objek event submit formulir
   */
  tanganiKirim(event) {
    event.preventDefault();

    if (!this.formulir.reportValidity()) return;

    const dataForm = new FormData(this.formulir);
    const nama = String(dataForm.get('nama') || '').trim();
    const topik = String(dataForm.get('topik') || '');
    const pesan = String(dataForm.get('pesan') || '').trim();

    if (!nama || !pesan) {
      this.statusPesan.textContent = 'Isi nama dan pesan dengan teks, bukan hanya spasi.';
    } else {
      this.statusPesan.textContent = `✨ Terima kasih, ${nama}! Pratinjau pesan untuk topik "${topik}" berhasil dibuat. Tim FlipPlay akan memproses masukanmu.`;
    }

    this.statusPesan.classList.remove('hidden');
    this.statusPesan.focus();
  }
}
