/**
 * ==============================================================================
 * KELAS: PengelolaGridVibe
 * ==============================================================================
 * Tanggung Jawab:
 * Mengatur seluruh state, interaksi, dan antarmuka komponen "The Vibe Grid":
 * - Integrasi Fetch API via LayananAPIAnime (Anime, Manga, Drama, Light Novel)
 * - Event Handling:
 *   1. "input" -> Unified Search real-time dengan debouncing
 *   2. "click" -> Filter Tipe Media (Anime, Manga, Drama, Light Novel)
 *   3. "click" -> Filter Aura (High Energy, Melancholy, Binge Mode, Chill, Romance)
 *   4. "click" -> Simulasi Demo pengujian dosen/aslab
 * - 5 Array Methods: filter, find, reduce, map, forEach
 * - Template Literal untuk rendering kartu dinamis
 */
class PengelolaGridVibe {
  constructor(layananAPI) {
    this.layananAPI = layananAPI;

    // State Internal
    this.daftarMedia = [];
    this.mediaAktif = 'all';    // 'all' | 'anime' | 'manga' | 'drama' | 'lightnovel'
    this.auraAktif = 'all';     // 'all' | 'high-energy' | 'melancholy' | 'binge-mode' | 'chill' | 'romance'
    this.kataKunciCari = '';
    this.timerDebounce = null;

    // Pemetaan Aura ke ID Genre Jikan
    this.PETA_GENRE_AURA = {
      'all': [],
      'high-energy': [1, 2, 24, 37],       // Action, Adventure, Sci-Fi, Supernatural
      'melancholy': [8, 40, 7],             // Drama, Psychological, Mystery
      'binge-mode': [10, 4, 30],            // Fantasy, Comedy, Sports
      'chill': [36, 47, 23],                // Slice of Life, Gourmet, School
      'romance': [22, 8, 26]                // Romance, Drama, Girls Love
    };

    // Styling Kelas Badge Aura
    this.PETA_BADGE_AURA = {
      'high-energy': 'badge-high-energy',
      'melancholy': 'badge-melancholy',
      'binge-mode': 'badge-binge-mode',
      'chill': 'badge-chill',
      'romance': 'badge-romance'
    };

    // Styling Kelas Badge Media Type
    this.PETA_BADGE_MEDIA = {
      'anime': { kelas: 'badge-media-anime', icon: '🎬', label: 'ANIME' },
      'manga': { kelas: 'badge-media-manga', icon: '📖', label: 'MANGA' },
      'drama': { kelas: 'badge-media-drama', icon: '🎭', label: 'DRAMA' },
      'lightnovel': { kelas: 'badge-media-lightnovel', icon: '📚', label: 'LIGHT NOVEL' }
    };

    // Elemen DOM
    this.kontainerGrid = document.querySelector('#vibe-grid-container');
    this.elemenLoading = document.querySelector('#vibe-loading');
    this.elemenError = document.querySelector('#vibe-error');
    this.elemenPesanError = document.querySelector('#vibe-error-msg');
    this.elemenKosong = document.querySelector('#vibe-empty');
    this.inputPencarian = document.querySelector('#vibe-search');
    this.tombolCobaLagi = document.querySelector('#vibe-retry');
    this.tombolGunakanCadangan = document.querySelector('#vibe-use-fallback');
    this.daftarTombolMedia = document.querySelectorAll('.vibe-media-btn');
    this.daftarTombolAura = document.querySelectorAll('.aura-btn');

    // Tombol Simulasi Pengujian Asisten / Dosen
    this.tombolDemoLoading = document.querySelector('#demo-simulate-loading');
    this.tombolDemoError = document.querySelector('#demo-simulate-error');
    this.tombolDemoFetch = document.querySelector('#demo-fetch-real');
  }

  /**
   * Menginisialisasi komponen grid dan memuat data pertama kali
   */
  inisialisasi() {
    if (!this.kontainerGrid) return;

    this.pasangEventListener();
    this.muatDataDariAPI();
  }

  /**
   * Memasang seluruh event listener (Event Handling: input, click)
   */
  pasangEventListener() {
    // 1. EVENT TYPE: "input" -> Unified Search Real-Time dengan teknik Debouncing
    if (this.inputPencarian) {
      this.inputPencarian.addEventListener('input', (event) => {
        clearTimeout(this.timerDebounce);
        this.timerDebounce = setTimeout(() => {
          this.kataKunciCari = event.target.value.trim();
          this.filterDanTampilkan();
        }, 250);
      });
    }

    // 2. EVENT TYPE: "click" -> Filter Tipe Media (Anime, Manga, Drama, Light Novel)
    if (this.daftarTombolMedia.length > 0) {
      this.daftarTombolMedia.forEach((tombol) => {
        tombol.addEventListener('click', () => {
          this.daftarTombolMedia.forEach((b) => b.classList.remove('active-media-tab'));
          tombol.classList.add('active-media-tab');

          this.mediaAktif = tombol.getAttribute('data-media') || 'all';
          this.filterDanTampilkan();
        });
      });
    }

    // 3. EVENT TYPE: "click" -> Aura-Based Discovery Filter
    if (this.daftarTombolAura.length > 0) {
      this.daftarTombolAura.forEach((tombol) => {
        tombol.addEventListener('click', () => {
          this.daftarTombolAura.forEach((b) => b.classList.remove('active-aura'));
          tombol.classList.add('active-aura');

          this.auraAktif = tombol.getAttribute('data-aura') || 'all';
          this.filterDanTampilkan();
        });
      });
    }

    // 4. EVENT TYPE: "click" -> Tombol Coba Lagi saat terjadi galat
    if (this.tombolCobaLagi) {
      this.tombolCobaLagi.addEventListener('click', () => {
        this.muatDataDariAPI();
      });
    }

    // 5. EVENT TYPE: "click" -> Tombol Fail-Safe Memuat Data Cadangan Offline Lengkap
    if (this.tombolGunakanCadangan) {
      this.tombolGunakanCadangan.addEventListener('click', () => {
        this.daftarMedia = this.layananAPI.ambilDataCadanganLokal();
        this.sembunyikanLoading();
        this.filterDanTampilkan();
      });
    }

    // 6. EVENT TYPE: "click" -> Tombol Simulasi Demo (Pengujian Asisten / Dosen)
    if (this.tombolDemoLoading) {
      this.tombolDemoLoading.addEventListener('click', () => {
        this.tampilkanLoading();
        setTimeout(() => {
          this.sembunyikanLoading();
          this.filterDanTampilkan();
        }, 2000);
      });
    }

    if (this.tombolDemoError) {
      this.tombolDemoError.addEventListener('click', () => {
        this.tampilkanError('Simulasi Error: Pengambilan data gagal (HTTP 500 / Network Timeout).');
      });
    }

    if (this.tombolDemoFetch) {
      this.tombolDemoFetch.addEventListener('click', () => {
        this.muatDataDariAPI();
      });
    }
  }

  /**
   * Mengambil data dari Layanan API dan menampilkannya ke grid
   */
  async muatDataDariAPI() {
    this.tampilkanLoading();
    try {
      this.daftarMedia = await this.layananAPI.ambilDataAnime();
      this.sembunyikanLoading();
      this.filterDanTampilkan();
    } catch (galat) {
      console.error('[PengelolaGridVibe] Gagal mengambil data:', galat);
      this.tampilkanError('Terjadi kesalahan saat memproses data media.');
    }
  }

  // ─────────────────────────────────────────────
  // Manajemen Tampilan UI (State Helpers)
  // ─────────────────────────────────────────────
  tampilkanLoading() {
    if (!this.elemenLoading) return;
    this.elemenLoading.classList.remove('hidden');
    this.elemenLoading.classList.add('flex');
    this.kontainerGrid?.classList.add('hidden');
    this.elemenError?.classList.add('hidden');
    this.elemenKosong?.classList.add('hidden');
  }

  sembunyikanLoading() {
    if (!this.elemenLoading) return;
    this.elemenLoading.classList.add('hidden');
    this.elemenLoading.classList.remove('flex');
  }

  tampilkanError(pesan) {
    this.sembunyikanLoading();
    this.kontainerGrid?.classList.add('hidden');
    this.elemenKosong?.classList.add('hidden');
    if (this.elemenError) {
      this.elemenError.classList.remove('hidden');
    }
    if (this.elemenPesanError) {
      this.elemenPesanError.textContent = pesan || 'Terjadi kesalahan saat mengambil data dari API.';
    }
  }

  tampilkanKosong() {
    this.kontainerGrid?.classList.add('hidden');
    this.elemenError?.classList.add('hidden');
    this.elemenKosong?.classList.remove('hidden');
  }

  tampilkanGrid() {
    this.kontainerGrid?.classList.remove('hidden');
    this.elemenError?.classList.add('hidden');
    this.elemenKosong?.classList.add('hidden');
  }

  // ─────────────────────────────────────────────
  // Logika Penyaringan & Penentuan Aura
  // ─────────────────────────────────────────────

  /**
   * Menentukan aura/mood dominan item media berdasarkan genre ID.
   * PENGGUNAAN ARRAY METHOD: reduce() untuk mencari aura dengan kecocokan terbanyak.
   */
  deteksiAura(daftarIdGenre) {
    const daftarKunciAura = Object.keys(this.PETA_GENRE_AURA).filter(kunci => kunci !== 'all');

    const auraTerbaik = daftarKunciAura.reduce((terbaik, kunciAura) => {
      const jumlahCocok = this.PETA_GENRE_AURA[kunciAura].filter(id => daftarIdGenre.includes(id)).length;
      if (jumlahCocok > terbaik.skor) {
        return { kunci: kunciAura, skor: jumlahCocok };
      }
      return terbaik;
    }, { kunci: 'chill', skor: 0 });

    return auraTerbaik.kunci;
  }

  /**
   * Menyaring data media berdasarkan Tipe Media, Aura, dan Pencarian Judul.
   * PENGGUNAAN ARRAY METHOD: filter() dan find().
   */
  filterDanTampilkan() {
    // 1. PENGGUNAAN ARRAY METHOD: filter()
    const hasilSaring = this.daftarMedia.filter((item) => {
      // Saring berdasarkan Tipe Media (Anime, Manga, Drama, Light Novel)
      const cocokMedia = this.mediaAktif === 'all' || item.mediaType === this.mediaAktif;

      // Saring berdasarkan kata kunci pencarian
      const kataKunci = this.kataKunciCari.toLowerCase();
      const cocokPencarian = kataKunci === '' ||
        item.title.toLowerCase().includes(kataKunci) ||
        (item.titleJapanese && item.titleJapanese.toLowerCase().includes(kataKunci));

      // Saring berdasarkan aura aktif
      let cocokAura = true;
      if (this.auraAktif !== 'all') {
        const daftarGenreAura = this.PETA_GENRE_AURA[this.auraAktif] || [];
        // 2. PENGGUNAAN ARRAY METHOD: find()
        cocokAura = item.genres.find(idGenre => daftarGenreAura.includes(idGenre)) !== undefined;
      }

      return cocokMedia && cocokPencarian && cocokAura;
    });

    if (hasilSaring.length === 0) {
      this.tampilkanKosong();
      if (this.kontainerGrid) this.kontainerGrid.innerHTML = '';
      return;
    }

    this.tampilkanGrid();
    this.renderKartu(hasilSaring);
  }

  /**
   * Merender daftar kartu media (Anime, Manga, Drama, Light Novel) ke grid.
   * PENGGUNAAN ARRAY METHOD: map(), reduce(), forEach() & TEMPLATE LITERALS.
   */
  renderKartu(daftarItem) {
    if (!this.kontainerGrid) return;

    // PENGGUNAAN ARRAY METHOD: map() dan TEMPLATE LITERAL (Backticks `...`)
    const stringHTMLKartu = daftarItem.map((item) => {
      const aura = this.deteksiAura(item.genres);
      const kelasBadgeAura = this.PETA_BADGE_AURA[aura] || 'badge-chill';
      const labelAura = aura.replace('-', ' ').replace(/\b\w/g, c => c.toUpperCase());

      // Konfigurasi Badge Tipe Media
      const infoMedia = this.PETA_BADGE_MEDIA[item.mediaType] || {
        kelas: 'badge-media-anime',
        icon: '🎬',
        label: (item.type || 'MEDIA').toUpperCase()
      };

      // PENGGUNAAN ARRAY METHOD: reduce() untuk menyusun maksimal 3 label genre
      const tagGenre = item.genreNames.reduce((akumulator, namaGenre, indeks) => {
        if (indeks < 3) akumulator.push(namaGenre);
        return akumulator;
      }, []).join(' • ');

      // Kelas styling skor rating
      const kelasSkor = item.score >= 8.5 ? 'score-high' :
                        item.score >= 7.5 ? 'score-med' : 'score-low';

      // Format pembacaan jumlah anggota/fans
      const formatFans = item.members > 1000000
        ? `${(item.members / 1000000).toFixed(1)}M`
        : item.members > 1000
          ? `${(item.members / 1000).toFixed(0)}K`
          : item.members;

      // Template Literal untuk pembuatan elemen kartu yang elegan & dinamis
      return `
        <article class="vibe-card group relative flex flex-col overflow-hidden rounded-3xl border border-purple-900/30 bg-[#110d1f] transition-all duration-500 hover:-translate-y-2 hover:border-purple-500/50 hover:shadow-2xl hover:shadow-purple-950/60"
          data-media-id="${item.id}" data-media-type="${item.mediaType}">

          <!-- Poster Gambar Media -->
          <figure class="relative aspect-[3/4] w-full overflow-hidden bg-purple-950/30">
            <img src="${item.image}" alt="${item.title}"
              loading="lazy" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
              onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 300 400%22%3E%3Crect fill=%22%23110d1f%22 width=%22300%22 height=%22400%22/%3E%3Ctext fill=%22%23a855f7%22 x=%22150%22 y=%22200%22 text-anchor=%22middle%22 font-size=%2218%22 font-family=%22sans-serif%22%3EFlipPlay Poster%3C/text%3E%3C/svg%3E'" />

            <!-- Badge Tipe Media Dinamis (Anime / Manga / Drama / Light Novel) -->
            <span class="absolute top-3 left-3 rounded-lg px-2.5 py-1 text-[10px] font-black tracking-wider backdrop-blur-sm shadow-md flex items-center gap-1 ${infoMedia.kelas}">
              ${infoMedia.icon} ${infoMedia.label}
            </span>

            <!-- Badge Skor Rating -->
            <span class="absolute top-3 right-3 rounded-lg bg-black/75 px-2.5 py-1 text-[11px] font-bold ${kelasSkor} backdrop-blur-sm flex items-center gap-1">
              ⭐ ${item.score > 0 ? item.score.toFixed(1) : 'N/A'}
            </span>

            <!-- Badge Aura Visual Tag -->
            <span class="absolute bottom-3 left-3 rounded-full ${kelasBadgeAura} px-3 py-1 text-[10px] font-bold backdrop-blur-sm shadow-md">
              ⚡ ${labelAura}
            </span>

            <!-- Efek Gradient Hover -->
            <div class="absolute inset-0 bg-gradient-to-t from-[#110d1f] via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          </figure>

          <!-- Informasi Detail Media -->
          <section class="flex flex-col flex-1 p-5">
            <h3 class="text-sm font-extrabold text-white leading-snug group-hover:text-purple-400 transition-colors line-clamp-2">
              ${item.title}
            </h3>

            <p class="mt-1.5 text-[11px] text-slate-500 font-medium">
              ${item.year} • ${item.episodes} • ${formatFans} peminat
            </p>

            <!-- Tag Genre -->
            <p class="mt-2 text-[10px] font-semibold text-purple-400/80 line-clamp-1">
              ${tagGenre || 'Popular'}
            </p>

            <p class="mt-2 text-[11px] leading-relaxed text-slate-400 flex-1 line-clamp-3">
              ${item.synopsis}
            </p>

            <footer class="mt-4 pt-3 border-t border-purple-900/20 flex items-center justify-between">
              <span class="text-[10px] text-slate-500 font-medium">${item.status}</span>
              <a href="${item.url}" target="_blank" rel="noopener noreferrer"
                class="inline-flex items-center gap-1 text-[11px] font-bold text-purple-400 hover:text-white transition">
                Lihat Detail ↗
              </a>
            </footer>
          </section>
        </article>
      `;
    }).join('');

    this.kontainerGrid.innerHTML = stringHTMLKartu;

    // PENGGUNAAN ARRAY METHOD: forEach() untuk menganimasikan kartu secara bertahap
    const kartuTerender = this.kontainerGrid.querySelectorAll('.vibe-card');
    kartuTerender.forEach((kartu, indeks) => {
      kartu.style.opacity = '0';
      kartu.style.transform = 'translateY(20px)';
      setTimeout(() => {
        kartu.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
        kartu.style.opacity = '1';
        kartu.style.transform = 'translateY(0)';
      }, indeks * 25);
    });
  }
}
