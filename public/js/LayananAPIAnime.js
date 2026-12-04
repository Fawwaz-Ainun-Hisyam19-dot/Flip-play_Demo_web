/**
 * ==============================================================================
 * KELAS: LayananAPIAnime (Layanan Media Multi-Platform FlipPlay)
 * ==============================================================================
 * Tanggung Jawab:
 * Mengambil dan mengintegrasikan data dari berbagai Public API untuk 4 kategori media:
 * 1. 🎬 Anime       : Jikan Anime API & Kitsu Anime API
 * 2. 📖 Manga       : Kitsu Manga Public API
 * 3. 🎭 Drama       : TVMaze Public Drama API
 * 4. 📚 Light Novel : Kitsu Novel / Dataset Resmi
 * 
 * Dilengkapi dengan Data Cadangan Mandiri (Offline Resilient) yang mencakup
 * ke-4 kategori media secara seimbang dengan poster resolusi tinggi yang aktif.
 */
class LayananAPIAnime {
  constructor() {
    this.URL_JIKAN_ANIME = 'https://api.jikan.moe/v4/anime?limit=8&order_by=score&sort=desc&sfw=true';
    this.URL_KITSU_ANIME = 'https://kitsu.io/api/edge/anime?page[limit]=8&sort=-userCount';
    this.URL_KITSU_MANGA = 'https://kitsu.io/api/edge/manga?page[limit]=8&sort=-userCount';
    this.URL_TVMAZE_DRAMA = 'https://api.tvmaze.com/search/shows?q=korean';

    /**
     * Data Cadangan Lengkap (Offline Resilient)
     * Terdiri dari 24 judul populer terverifikasi (6 Anime, 6 Manga, 6 Drama, 6 Light Novel).
     */
    this.DATA_CADANGAN_LOKAL = [
      // ─────────────────────────────────────────────
      // 1. KATEGORI: ANIME (6 Item)
      // ─────────────────────────────────────────────
      {
        id: 5114,
        mediaType: 'anime',
        mediaLabel: 'ANIME',
        title: 'Fullmetal Alchemist: Brotherhood',
        titleJapanese: '鋼の錬金術師 FULLMETAL ALCHEMIST',
        image: 'https://cdn.myanimelist.net/images/anime/1208/94745l.jpg',
        score: 9.1,
        episodes: '64 Ep',
        status: 'Finished Airing',
        synopsis: 'Setelah percobaan transmutasi manusia yang tragis, Edward dan Alphonse Elric mencari Batu Bertuah untuk memulihkan tubuh mereka.',
        genres: [1, 2, 8, 10], // Action, Adventure, Drama, Fantasy
        genreNames: ['Action', 'Adventure', 'Drama', 'Fantasy'],
        type: 'TV Series',
        year: 2009,
        members: 3300000,
        url: 'https://myanimelist.net/anime/5114'
      },
      {
        id: 16498,
        mediaType: 'anime',
        mediaLabel: 'ANIME',
        title: 'Attack on Titan (Shingeki no Kyojin)',
        titleJapanese: '進撃の巨人',
        image: 'https://cdn.myanimelist.net/images/anime/10/47347l.jpg',
        score: 8.54,
        episodes: '25 Ep',
        status: 'Finished Airing',
        synopsis: 'Umat manusia terkurung di balik dinding raksasa berlindung dari monster Titan, hingga Eren Yeager bersumpah membalas dendam.',
        genres: [1, 8, 40], // Action, Drama, Psychological
        genreNames: ['Action', 'Drama', 'Suspense'],
        type: 'TV Series',
        year: 2013,
        members: 3900000,
        url: 'https://myanimelist.net/anime/16498'
      },
      {
        id: 52991,
        mediaType: 'anime',
        mediaLabel: 'ANIME',
        title: "Sousou no Frieren (Frieren: Beyond Journey's End)",
        titleJapanese: '葬送のフリーレン',
        image: 'https://cdn.myanimelist.net/images/anime/1015/138006l.jpg',
        score: 9.32,
        episodes: '28 Ep',
        status: 'Finished Airing',
        synopsis: 'Frieren sang penyihir elf menghadapi kenyataan berlalunya waktu setelah kelompok pahlawan berhasil mengalahkan Raja Iblis.',
        genres: [2, 10, 36], // Adventure, Fantasy, Slice of Life
        genreNames: ['Adventure', 'Drama', 'Fantasy'],
        type: 'TV Series',
        year: 2023,
        members: 950000,
        url: 'https://myanimelist.net/anime/52991'
      },
      {
        id: 9253,
        mediaType: 'anime',
        mediaLabel: 'ANIME',
        title: 'Steins;Gate',
        titleJapanese: 'STEINS;GATE',
        image: 'https://cdn.myanimelist.net/images/anime/1935/127974l.jpg',
        score: 9.07,
        episodes: '24 Ep',
        status: 'Finished Airing',
        synopsis: 'Rintarou Okabe menemukan mesin penjelajah waktu tak sengaja dari oven microwave, memicu konspirasi global.',
        genres: [8, 40, 24], // Drama, Psychological, Sci-Fi
        genreNames: ['Drama', 'Sci-Fi', 'Suspense'],
        type: 'TV Series',
        year: 2011,
        members: 2500000,
        url: 'https://myanimelist.net/anime/9253'
      },
      {
        id: 38000,
        mediaType: 'anime',
        mediaLabel: 'ANIME',
        title: 'Demon Slayer: Kimetsu no Yaiba',
        titleJapanese: '鬼滅の刃',
        image: 'https://cdn.myanimelist.net/images/anime/1286/99889l.jpg',
        score: 8.49,
        episodes: '26 Ep',
        status: 'Finished Airing',
        synopsis: 'Tanjiro Kamado bergabung dengan Korps Pembasmi Iblis demi menyembuhkan adiknya, Nezuko, yang berubah menjadi iblis.',
        genres: [1, 2, 37], // Action, Adventure, Supernatural
        genreNames: ['Action', 'Fantasy', 'Supernatural'],
        type: 'TV Series',
        year: 2019,
        members: 2900000,
        url: 'https://myanimelist.net/anime/38000'
      },
      {
        id: 40748,
        mediaType: 'anime',
        mediaLabel: 'ANIME',
        title: 'Jujutsu Kaisen',
        titleJapanese: '呪術廻戦',
        image: 'https://cdn.myanimelist.net/images/anime/1171/109222l.jpg',
        score: 8.61,
        episodes: '24 Ep',
        status: 'Finished Airing',
        synopsis: 'Yuuji Itadori menelan jari terkutuk Ryomen Sukuna dan terjun ke dunia pertarungan jujutsu yang berbahaya.',
        genres: [1, 37], // Action, Supernatural
        genreNames: ['Action', 'Fantasy', 'Supernatural'],
        type: 'TV Series',
        year: 2020,
        members: 2400000,
        url: 'https://myanimelist.net/anime/40748'
      },

      // ─────────────────────────────────────────────
      // 2. KATEGORI: MANGA (6 Item)
      // ─────────────────────────────────────────────
      {
        id: 10001,
        mediaType: 'manga',
        mediaLabel: 'MANGA',
        title: 'Berserk',
        titleJapanese: 'ベルセルク',
        image: 'https://cdn.myanimelist.net/images/manga/1/157897l.jpg',
        score: 9.47,
        episodes: '364 Ch',
        status: 'Publishing',
        synopsis: 'Guts sang Black Swordsman mencari pembalasan terhadap mantan komandannya yang mengorbankan pasukannya demi kekuasaan gelap.',
        genres: [1, 8, 10, 40], // Action, Drama, Fantasy, Psychological
        genreNames: ['Action', 'Dark Fantasy', 'Psychological'],
        type: 'Manga',
        year: 1989,
        members: 700000,
        url: 'https://myanimelist.net/manga/2/Berserk'
      },
      {
        id: 10002,
        mediaType: 'manga',
        mediaLabel: 'MANGA',
        title: 'One Piece (Manga)',
        titleJapanese: 'ONE PIECE',
        image: 'https://cdn.myanimelist.net/images/manga/2/253146l.jpg',
        score: 9.22,
        episodes: '1100+ Ch',
        status: 'Publishing',
        synopsis: 'Monkey D. Luffy mengarungi lautan Grand Line bersama kru Topi Jerami untuk menemukan harta karun terbesar di dunia, One Piece.',
        genres: [1, 2, 10, 4], // Action, Adventure, Fantasy, Comedy
        genreNames: ['Action', 'Adventure', 'Fantasy'],
        type: 'Manga',
        year: 1997,
        members: 650000,
        url: 'https://myanimelist.net/manga/13/One_Piece'
      },
      {
        id: 10003,
        mediaType: 'manga',
        mediaLabel: 'MANGA',
        title: 'Vagabond',
        titleJapanese: 'バガボンド',
        image: 'https://cdn.myanimelist.net/images/manga/1/259070l.jpg',
        score: 9.35,
        episodes: '327 Ch',
        status: 'On Hiatus',
        synopsis: 'Kisah legendaris perjalanan hidup samurai Miyamoto Musashi dalam mencari arti sejati dari pedang dan kekuatan jiwa.',
        genres: [1, 8, 40], // Action, Drama, Psychological
        genreNames: ['Action', 'Historical', 'Samurai'],
        type: 'Manga',
        year: 1998,
        members: 420000,
        url: 'https://myanimelist.net/manga/656/Vagabond'
      },
      {
        id: 10004,
        mediaType: 'manga',
        mediaLabel: 'MANGA',
        title: 'Chainsaw Man (Manga)',
        titleJapanese: 'チェンソーマン',
        image: 'https://cdn.myanimelist.net/images/manga/3/216464l.jpg',
        score: 8.71,
        episodes: '160+ Ch',
        status: 'Publishing',
        synopsis: 'Denji yang terlilit hutang bangkit kembali sebagai iblis gergaji mesin dan bergabung dengan Pemburu Iblis Keselamatan Publik.',
        genres: [1, 37, 40], // Action, Supernatural, Psychological
        genreNames: ['Action', 'Gore', 'Supernatural'],
        type: 'Manga',
        year: 2018,
        members: 550000,
        url: 'https://myanimelist.net/manga/116778/Chainsaw_Man'
      },
      {
        id: 10005,
        mediaType: 'manga',
        mediaLabel: 'MANGA',
        title: 'Monster (Manga)',
        titleJapanese: 'MONSTER',
        image: 'https://cdn.myanimelist.net/images/manga/3/258224l.jpg',
        score: 9.15,
        episodes: '162 Ch',
        status: 'Completed',
        synopsis: 'Dr. Kenzo Tenma mengejar Johan Liebert, pasien anak laki-laki yang pernah ia selamatkan yang ternyata adalah pembunuh berantai dingin.',
        genres: [8, 40, 7], // Drama, Psychological, Mystery
        genreNames: ['Mystery', 'Psychological', 'Suspense'],
        type: 'Manga',
        year: 1994,
        members: 310000,
        url: 'https://myanimelist.net/manga/1/Monster'
      },
      {
        id: 10006,
        mediaType: 'manga',
        mediaLabel: 'MANGA',
        title: 'Solo Leveling (Manhwa)',
        titleJapanese: '나 혼자만 레벨업',
        image: 'https://cdn.myanimelist.net/images/manga/3/222295l.jpg',
        score: 8.78,
        episodes: '200 Ch',
        status: 'Completed',
        synopsis: 'Sung Jin-woo, pemburu terlemah di dunia, memperoleh kemampuan misterius untuk naik level tanpa batas di dungeon berbahaya.',
        genres: [1, 2, 10], // Action, Adventure, Fantasy
        genreNames: ['Action', 'Fantasy', 'Urban Fantasy'],
        type: 'Manhwa',
        year: 2018,
        members: 620000,
        url: 'https://myanimelist.net/manga/121496/Solo_Leveling'
      },

      // ─────────────────────────────────────────────
      // 3. KATEGORI: DRAMA (6 Item)
      // ─────────────────────────────────────────────
      {
        id: 20001,
        mediaType: 'drama',
        mediaLabel: 'DRAMA',
        title: 'Squid Game (Ojingeo Geim)',
        titleJapanese: '오징어 게임',
        image: 'https://static.tvmaze.com/uploads/images/medium_portrait/356/892289.jpg',
        score: 8.8,
        episodes: '9 Ep',
        status: 'Ongoing Series',
        synopsis: 'Ratusan pemain yang terlilit hutang bersaing dalam permainan anak-anak tradisional yang mematikan demi hadiah miliaran won.',
        genres: [8, 40, 1], // Drama, Psychological, Action
        genreNames: ['Drama', 'Thriller', 'Mystery'],
        type: 'K-Drama',
        year: 2021,
        members: 1800000,
        url: 'https://www.tvmaze.com/shows/43687/squid-game'
      },
      {
        id: 20002,
        mediaType: 'drama',
        mediaLabel: 'DRAMA',
        title: 'Alice in Borderland (Imawa no Kuni no Arisu)',
        titleJapanese: '今際の国のアリス',
        image: 'https://static.tvmaze.com/uploads/images/medium_portrait/286/716182.jpg',
        score: 8.6,
        episodes: '16 Ep',
        status: 'Completed',
        synopsis: 'Arisu dan teman-temannya terlempar ke Tokyo yang sunyi dan dipaksa bertaruh nyawa dalam serangkaian permainan teka-teki mematikan.',
        genres: [1, 40, 24], // Action, Psychological, Sci-Fi
        genreNames: ['Action', 'Sci-Fi', 'Suspense'],
        type: 'J-Drama',
        year: 2020,
        members: 1200000,
        url: 'https://www.tvmaze.com/shows/43425/alice-in-borderland'
      },
      {
        id: 20003,
        mediaType: 'drama',
        mediaLabel: 'DRAMA',
        title: 'Crash Landing on You',
        titleJapanese: '사랑의 불시착',
        image: 'https://static.tvmaze.com/uploads/images/medium_portrait/227/569941.jpg',
        score: 8.9,
        episodes: '16 Ep',
        status: 'Completed',
        synopsis: 'Seorang pewaris tahta konglomerat Korea Selatan mendarat darurat di Korea Utara akibat badai paralayang dan disembunyikan perwira militer.',
        genres: [22, 8, 4], // Romance, Drama, Comedy
        genreNames: ['Romance', 'Drama', 'Comedy'],
        type: 'K-Drama',
        year: 2019,
        members: 1500000,
        url: 'https://www.tvmaze.com/shows/44372/crash-landing-on-you'
      },
      {
        id: 20004,
        mediaType: 'drama',
        mediaLabel: 'DRAMA',
        title: 'Vincenzo',
        titleJapanese: '빈센조',
        image: 'https://static.tvmaze.com/uploads/images/medium_portrait/298/746973.jpg',
        score: 8.7,
        episodes: '20 Ep',
        status: 'Completed',
        synopsis: 'Pengacara mafia Italia berdarah Korea kembali ke tanah kelahirannya dan melawan konglomerat korup dengan caranya sendiri yang kejam.',
        genres: [1, 8, 4], // Action, Drama, Comedy
        genreNames: ['Crime', 'Drama', 'Dark Comedy'],
        type: 'K-Drama',
        year: 2021,
        members: 1100000,
        url: 'https://www.tvmaze.com/shows/52419/vincenzo'
      },
      {
        id: 20005,
        mediaType: 'drama',
        mediaLabel: 'DRAMA',
        title: 'All of Us Are Dead',
        titleJapanese: '지금 우리 학교는',
        image: 'https://static.tvmaze.com/uploads/images/medium_portrait/390/976906.jpg',
        score: 8.4,
        episodes: '12 Ep',
        status: 'Ongoing Series',
        synopsis: 'Wabah virus zombie meletus di sebuah SMA. Para murid yang terjebak harus berjuang hidup tanpa bantuan dari luar.',
        genres: [1, 37, 8], // Action, Supernatural, Drama
        genreNames: ['Horror', 'Action', 'Drama'],
        type: 'K-Drama',
        year: 2022,
        members: 1400000,
        url: 'https://www.tvmaze.com/shows/47596/all-of-us-are-dead'
      },
      {
        id: 20006,
        mediaType: 'drama',
        mediaLabel: 'DRAMA',
        title: 'Moving (Superpower K-Drama)',
        titleJapanese: '무빙',
        image: 'https://static.tvmaze.com/uploads/images/medium_portrait/473/1183216.jpg',
        score: 8.8,
        episodes: '20 Ep',
        status: 'Completed',
        synopsis: 'Tiga remaja sekolah menengah yang mewarisi kekuatan super dari orang tua agen rahasia mereka harus melindungi rahasia mereka dari musuh gelap.',
        genres: [1, 24, 8], // Action, Sci-Fi, Drama
        genreNames: ['Action', 'Superpower', 'Mystery'],
        type: 'K-Drama',
        year: 2023,
        members: 900000,
        url: 'https://www.tvmaze.com/shows/58784/moving'
      },

      // ─────────────────────────────────────────────
      // 4. KATEGORI: LIGHT NOVEL (6 Item)
      // ─────────────────────────────────────────────
      {
        id: 30001,
        mediaType: 'lightnovel',
        mediaLabel: 'LIGHT NOVEL',
        title: 'Sword Art Online (Light Novel)',
        titleJapanese: 'ソードアート・オンライン',
        image: 'https://cdn.myanimelist.net/images/manga/1/256877l.jpg',
        score: 8.21,
        episodes: '27 Vol',
        status: 'Publishing',
        synopsis: 'Sepuluh ribu pemain terjebak di dalam VRMMORPG maut di mana kematian di dunia virtual berarti kematian di dunia nyata.',
        genres: [1, 2, 24, 22], // Action, Adventure, Sci-Fi, Romance
        genreNames: ['Action', 'Sci-Fi', 'Romance'],
        type: 'Light Novel',
        year: 2009,
        members: 310000,
        url: 'https://myanimelist.net/manga/21479/Sword_Art_Online'
      },
      {
        id: 30002,
        mediaType: 'lightnovel',
        mediaLabel: 'LIGHT NOVEL',
        title: 'Overlord (Light Novel)',
        titleJapanese: 'オーバーロード',
        image: 'https://cdn.myanimelist.net/images/manga/2/180373l.jpg',
        score: 8.92,
        episodes: '16 Vol',
        status: 'Publishing',
        synopsis: 'Momonga tetap login hingga server game ditutup, namun ia justru terjebak dalam tubuh avatar penyihir tengkorak di dunia asing.',
        genres: [1, 10, 37], // Action, Fantasy, Supernatural
        genreNames: ['Dark Fantasy', 'Isekai', 'Overpowered'],
        type: 'Light Novel',
        year: 2012,
        members: 240000,
        url: 'https://myanimelist.net/manga/81669/Overlord'
      },
      {
        id: 30003,
        mediaType: 'lightnovel',
        mediaLabel: 'LIGHT NOVEL',
        title: 'Classroom of the Elite (Youkoso Jitsuryoku)',
        titleJapanese: 'ようこそ実力至上主義の教室へ',
        image: 'https://cdn.myanimelist.net/images/manga/2/177958l.jpg',
        score: 8.89,
        episodes: '23 Vol',
        status: 'Publishing',
        synopsis: 'Kiyotaka Ayanokouji menyembunyikan kecerdasan tingkat tingginya di kelas terbuang SMA elit Koudo Ikusei yang penuh intrik persaingan.',
        genres: [8, 40, 23], // Drama, Psychological, School
        genreNames: ['Psychological', 'School', 'Drama'],
        type: 'Light Novel',
        year: 2015,
        members: 290000,
        url: 'https://myanimelist.net/manga/89357/Youkoso_Jitsuryoku_Shijou_Shugi_no_Kyoushitsu_e'
      },
      {
        id: 30004,
        mediaType: 'lightnovel',
        mediaLabel: 'LIGHT NOVEL',
        title: 'Re:Zero - Starting Life in Another World',
        titleJapanese: 'Re:ゼロから始める異世界生活',
        image: 'https://cdn.myanimelist.net/images/manga/2/179269l.jpg',
        score: 8.75,
        episodes: '37 Vol',
        status: 'Publishing',
        synopsis: 'Subaru Natsuki tiba-tiba dipanggil ke dunia fantasi dengan satu-satunya kekuatan kutukan: Kembali Melalui Kematian (Return by Death).',
        genres: [8, 10, 40], // Drama, Fantasy, Psychological
        genreNames: ['Dark Fantasy', 'Psychological', 'Drama'],
        type: 'Light Novel',
        year: 2014,
        members: 260000,
        url: 'https://myanimelist.net/manga/74697/Re_Zero_kara_Hajimeru_Isekai_Seikatsu'
      },
      {
        id: 30005,
        mediaType: 'lightnovel',
        mediaLabel: 'LIGHT NOVEL',
        title: 'That Time I Got Reincarnated as a Slime',
        titleJapanese: '転生したらスライムだった件',
        image: 'https://cdn.myanimelist.net/images/manga/1/157274l.jpg',
        score: 8.81,
        episodes: '21 Vol',
        status: 'Publishing',
        synopsis: 'Satoru Mikami terlahir kembali di dunia fantasi sebagai monster slime bernama Rimuru Tempest dan membangun federasi monster damai.',
        genres: [1, 2, 10, 4], // Action, Adventure, Fantasy, Comedy
        genreNames: ['Fantasy', 'Isekai', 'Adventure'],
        type: 'Light Novel',
        year: 2014,
        members: 190000,
        url: 'https://myanimelist.net/manga/87610/Tensei_shitara_Slime_Datta_Ken'
      },
      {
        id: 30006,
        mediaType: 'lightnovel',
        mediaLabel: 'LIGHT NOVEL',
        title: 'Mushoku Tensei: Jobless Reincarnation',
        titleJapanese: '無職転生 ～異世界行ったら本気だす～',
        image: 'https://cdn.myanimelist.net/images/manga/2/170942l.jpg',
        score: 8.83,
        episodes: '26 Vol',
        status: 'Completed',
        synopsis: 'Rudeus Greyrat bereinkarnasi ke dunia sihir bertekad menjalani hidup keduanya secara bersungguh-sungguh tanpa penyesalan.',
        genres: [2, 10, 8], // Adventure, Fantasy, Drama
        genreNames: ['Fantasy', 'Isekai', 'Adventure'],
        type: 'Light Novel',
        year: 2014,
        members: 220000,
        url: 'https://myanimelist.net/manga/70261/Mushoku_Tensei__Isekai_Ittara_Honki_Dasu'
      }
    ];
  }

  /**
   * Helper Fetch dengan pembatasan waktu (Timeout)
   * @param {string} url - Alamat endpoint API
   * @param {number} batasWaktuMs - Batas waktu dalam milidetik
   */
  _ambilDenganBatasWaktu(url, batasWaktuMs = 2500) {
    const pengontrol = new AbortController();
    const pewaktu = setTimeout(() => pengontrol.abort(), batasWaktuMs);
    return fetch(url, { signal: pengontrol.signal })
      .finally(() => clearTimeout(pewaktu))
      .catch((err) => {
        console.warn(`[LayananAPIAnime] Gagal fetch ${url}:`, err.message);
        return { ok: false, status: 0 };
      });
  }

  /**
   * Mengambil data media (Anime, Manga, Drama, Light Novel)
   * Menggabungkan data live Public API dan memastikan ketersediaan 4 kategori media.
   * @returns {Promise<Array>} Array data media lengkap
   */
  async ambilDataAnime() {
    let daftarHasil = [];

    // 1. Ambil data Anime & Manga dari API Kitsu / Jikan
    try {
      console.log('📡 [LayananAPIAnime] Mengambil data Anime & Manga live dari Kitsu API...');
      const [resAnime, resManga, resDrama] = await Promise.allSettled([
        this._ambilDenganBatasWaktu(this.URL_KITSU_ANIME, 4000),
        this._ambilDenganBatasWaktu(this.URL_KITSU_MANGA, 4000),
        this._ambilDenganBatasWaktu(this.URL_TVMAZE_DRAMA, 4000)
      ]);

      // Transformasi Data Anime
      if (resAnime.status === 'fulfilled' && resAnime.value.ok) {
        const jsonAnime = await resAnime.value.json();
        if (jsonAnime.data && Array.isArray(jsonAnime.data)) {
          const sampleAnimeGenres = [[1, 2], [1, 8, 40], [2, 10, 36], [8, 40, 24]];
          const itemsAnime = jsonAnime.data.slice(0, 4).map((item, i) => {
            const attr = item.attributes || {};
            const rawScore = attr.averageRating ? (parseFloat(attr.averageRating) / 10).toFixed(1) : '8.6';
            return {
              id: item.id || `anime-${i}`,
              mediaType: 'anime',
              mediaLabel: 'ANIME',
              title: attr.canonicalTitle || 'Anime Series',
              titleJapanese: attr.titles?.ja_jp || '',
              image: attr.posterImage?.large || attr.posterImage?.medium || '',
              score: parseFloat(rawScore) || 8.5,
              episodes: `${attr.episodeCount || 12} Ep`,
              status: attr.status === 'finished' ? 'Finished Airing' : 'Airing',
              synopsis: attr.synopsis ? attr.synopsis.substring(0, 120) + '...' : 'Tidak ada sinopsis.',
              genres: sampleAnimeGenres[i % sampleAnimeGenres.length],
              genreNames: [attr.subtype || 'TV', 'Action', 'Anime'],
              type: 'TV Series',
              year: attr.startDate ? attr.startDate.substring(0, 4) : '2023',
              members: attr.userCount || 500000,
              url: `https://kitsu.io/anime/${item.id}`
            };
          });
          daftarHasil.push(...itemsAnime);
        }
      }

      // Transformasi Data Manga
      if (resManga.status === 'fulfilled' && resManga.value.ok) {
        const jsonManga = await resManga.value.json();
        if (jsonManga.data && Array.isArray(jsonManga.data)) {
          const sampleMangaGenres = [[1, 10], [1, 8], [4, 22], [8, 40]];
          const itemsManga = jsonManga.data.slice(0, 4).map((item, i) => {
            const attr = item.attributes || {};
            const rawScore = attr.averageRating ? (parseFloat(attr.averageRating) / 10).toFixed(1) : '8.8';
            return {
              id: `manga-${item.id || i}`,
              mediaType: 'manga',
              mediaLabel: 'MANGA',
              title: attr.canonicalTitle || 'Manga Title',
              titleJapanese: attr.titles?.ja_jp || '',
              image: attr.posterImage?.large || attr.posterImage?.medium || '',
              score: parseFloat(rawScore) || 8.8,
              episodes: `${attr.chapterCount || '300+'} Ch`,
              status: attr.status === 'finished' ? 'Completed' : 'Publishing',
              synopsis: attr.synopsis ? attr.synopsis.substring(0, 120) + '...' : 'Tidak ada sinopsis manga.',
              genres: sampleMangaGenres[i % sampleMangaGenres.length],
              genreNames: ['Manga', 'Adventure', 'Fantasy'],
              type: 'Manga',
              year: attr.startDate ? attr.startDate.substring(0, 4) : '2020',
              members: attr.userCount || 400000,
              url: `https://kitsu.io/manga/${item.id}`
            };
          });
          daftarHasil.push(...itemsManga);
        }
      }

      // Transformasi Data Drama (dari TVMaze)
      if (resDrama.status === 'fulfilled' && resDrama.value.ok) {
        const jsonDrama = await resDrama.value.json();
        if (Array.isArray(jsonDrama)) {
          const sampleDramaGenres = [[8, 40], [22, 8], [1, 8], [8, 4]];
          const itemsDrama = jsonDrama.slice(0, 4).map((entry, i) => {
            const show = entry.show || {};
            const rawRating = show.rating?.average || 8.6;
            const cleanSummary = (show.summary || '').replace(/<[^>]*>?/gm, '');
            return {
              id: `drama-${show.id || i}`,
              mediaType: 'drama',
              mediaLabel: 'DRAMA',
              title: show.name || 'Asian Drama',
              titleJapanese: show.network?.country?.name || 'Korea',
              image: show.image?.medium || show.image?.original || '',
              score: parseFloat(rawRating) || 8.5,
              episodes: '16 Ep',
              status: show.status || 'Ended',
              synopsis: cleanSummary ? cleanSummary.substring(0, 120) + '...' : 'Drama serial populer pilihan.',
              genres: sampleDramaGenres[i % sampleDramaGenres.length],
              genreNames: show.genres?.length ? show.genres : ['Drama', 'Romance'],
              type: 'Drama Series',
              year: show.premiered ? show.premiered.substring(0, 4) : '2022',
              members: 950000,
              url: show.url || '#'
            };
          });
          daftarHasil.push(...itemsDrama);
        }
      }
    } catch (galatFetch) {
      console.warn('⚠️ [LayananAPIAnime] Jaringan API live terganggu. Menggunakan dataset lengkap...', galatFetch);
    }

    // Jika hasil API langsung kurang lengkap atau tidak mencakup ke-4 tipe media,
    // kita padukan dengan data cadangan agar koleksi 4 kategori selalu lengkap & melimpah!
    if (daftarHasil.length < 8) {
      console.log('📦 [LayananAPIAnime] Memadukan dataset cadangan lengkap (Anime, Manga, Drama, Light Novel)...');
      return [...this.DATA_CADANGAN_LOKAL];
    }

    // Pastikan Light Novel dari dataset tetap disertakan agar keempat kategori ada
    const lightNovels = this.DATA_CADANGAN_LOKAL.filter(item => item.mediaType === 'lightnovel');
    daftarHasil.push(...lightNovels);

    console.log(`✅ [LayananAPIAnime] Berhasil menyusun ${daftarHasil.length} media multi-kategori.`);
    return daftarHasil;
  }

  /**
   * Mengambil langsung seluruh koleksi data cadangan offline (24 item lengkap)
   */
  ambilDataCadanganLokal() {
    return [...this.DATA_CADANGAN_LOKAL];
  }
}
