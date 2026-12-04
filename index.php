<?php

/**
 * ==============================================================================
 * FLIPPLAY BACKEND ENGINE SIMULATION (PHP OOP)
 * Modul 3: Pemrograman Web - PHP Prosedural & PHP OOP
 * ------------------------------------------------------------------------------
 * Memenuhi 8 Ketentuan Praktikum Modul 3:
 * 1. Minimal 3 Class (Media, Anime, Manga, User, FlipPlayLibrary)
 * 2. Constructor (__construct)
 * 3. Property & Method
 * 4. Access Modifier (public, protected, private)
 * 5. Inheritance & Polymorphism
 * 6. Type Hinting & Return Type
 * 7. Namespace (FlipPlay\Models & FlipPlay\Services)
 * 8. Entry Point Tunggal (index.php) yang dieksekusi via CLI/Terminal
 * ==============================================================================
 */

// ==============================================================================
// BLOK 1: NAMESPACE FlipPlay\Models
// Berisi entitas data: Media (Parent), Anime (Child), Manga (Child), dan User
// ==============================================================================
namespace FlipPlay\Models {

    /**
     * ==========================================================================
     * [CONTOH PILAR OOP: ABSTRACTION & ENCAPSULATION]
     * 1. ABSTRACT PARENT CLASS: Media
     * --------------------------------------------------------------------------
     * - ABSTRACTION (Abstraksi):
     *   Menggunakan kata kunci 'abstract class Media'. Objek Media tidak bisa
     *   di-instansiasi langsung ($m = new Media() akan ERROR). Terdapat abstract
     *   method seperti consume() yang wajib diwujudkan oleh kelas anaknya.
     * 
     * - ENCAPSULATION (Enkapsulasi):
     *   Property penting di bawah dibungkus dengan access modifier 'protected'
     *   agar aman dari modifikasi sembarangan dari luar class, dan hanya bisa
     *   diakses lewat method getter (seperti getId(), getTitle(), dll).
     * ==========================================================================
     */
    abstract class Media
    {
        // [ENCAPSULATION]: Property dilindungi dengan modifier protected
        protected string $id;
        protected string $title;
        protected string $genre;
        protected float $rating;
        protected int $releaseYear;

        public function __construct(
            string $id,
            string $title,
            string $genre,
            float $rating,
            int $releaseYear
        ) {
            $this->id = $id;
            $this->title = $title;
            $this->genre = $genre;
            $this->rating = $rating;
            $this->releaseYear = $releaseYear;
        }

        public function getId(): string
        {
            return $this->id;
        }

        public function getTitle(): string
        {
            return $this->title;
        }

        public function getGenre(): string
        {
            return $this->genre;
        }

        public function getRating(): float
        {
            return $this->rating;
        }

        public function getReleaseYear(): int
        {
            return $this->releaseYear;
        }

        // [ABSTRACTION]: Abstract methods yang menjadi kontrak wajib bagi child class
        abstract public function getType(): string;
        abstract public function getDetailInfo(): string;
        abstract public function consume(): string;
    }

    /**
     * ==========================================================================
     * [CONTOH PILAR OOP: INHERITANCE (PEWARISAN)]
     */
    class Anime extends Media
    {
        // [ENCAPSULATION]: Property spesifik Anime diset 'private'
        private int $episodeCount;
        private string $studio;
        private string $videoQuality;

        public function __construct(
            string $id,
            string $title,
            string $genre,
            float $rating,
            int $releaseYear,
            int $episodeCount,
            string $studio,
            string $videoQuality = "1080p FHD"
        ) {
            // [INHERITANCE]: Memanggil constructor milik class parent (Media)
            parent::__construct($id, $title, $genre, $rating, $releaseYear);

            $this->episodeCount = $episodeCount;
            $this->studio = $studio;
            $this->videoQuality = $videoQuality;
        }

        public function getType(): string
        {
            return "Anime (Video Streaming)";
        }

        public function getEpisodeCount(): int
        {
            return $this->episodeCount;
        }

        public function getStudio(): string
        {
            return $this->studio;
        }

        public function getVideoQuality(): string
        {
            return $this->videoQuality;
        }

        // [POLYMORPHISM]: Override method getDetailInfo() dengan tampilan detail video Anime
        public function getDetailInfo(): string
        {
            return sprintf(
                "[%s] %s (%d)\n" .
                "  • Tipe        : %s\n" .
                "  • Genre       : %s\n" .
                "  • Rating      : ⭐ %.1f / 10.0\n" .
                "  • Studio      : %s\n" .
                "  • Total Durasi: %d Episode\n" .
                "  • Kualitas    : %s (FlipStream Player)",
                $this->id,
                $this->title,
                $this->releaseYear,
                $this->getType(),
                $this->genre,
                $this->rating,
                $this->studio,
                $this->episodeCount,
                $this->videoQuality
            );
        }

        /**
         * [CONTOH PILAR OOP: POLYMORPHISM (BANYAK BENTUK)]
         * Nama method sama dengan di Manga ('consume()'), tetapi perilakunya
         * berbeda: untuk Anime adalah memutar video streaming.
         */
        public function consume(): string
        {
            return "▶️  Memulai pemutaran video anime '{$this->title}' [Studio: {$this->studio}] kualitas {$this->videoQuality}...";
        }
    }

    /**
     * ==========================================================================
     * [CONTOH PILAR OOP: INHERITANCE (PEWARISAN)]
     * 3. CHILD CLASS: Manga (Mewarisi Media)
     * --------------------------------------------------------------------------
     * - INHERITANCE (Pewarisan):
     *   Class Manga juga merupakan turunan ('extends Media') yang mewarisi
     *   semua sifat dasar Media, lalu menambahkan property unik untuk bacaan.
     * ==========================================================================
     */
    class Manga extends Media
    {
        // [ENCAPSULATION]: Property spesifik Manga diset 'private'
        private int $chapterCount;
        private string $author;
        private string $readingFormat;

        public function __construct(
            string $id,
            string $title,
            string $genre,
            float $rating,
            int $releaseYear,
            int $chapterCount,
            string $author,
            string $readingFormat = "FlipReader E-Book"
        ) {
            // [INHERITANCE]: Memanggil constructor parent Media
            parent::__construct($id, $title, $genre, $rating, $releaseYear);

            $this->chapterCount = $chapterCount;
            $this->author = $author;
            $this->readingFormat = $readingFormat;
        }

        public function getType(): string
        {
            return "Manga / Digital Reading";
        }

        public function getChapterCount(): int
        {
            return $this->chapterCount;
        }

        public function getAuthor(): string
        {
            return $this->author;
        }

        public function getReadingFormat(): string
        {
            return $this->readingFormat;
        }

        // [POLYMORPHISM]: Override method getDetailInfo() dengan tampilan bab bacaan Manga
        public function getDetailInfo(): string
        {
            return sprintf(
                "[%s] %s (%d)\n" .
                "  • Tipe        : %s\n" .
                "  • Genre       : %s\n" .
                "  • Rating      : ⭐ %.1f / 10.0\n" .
                "  • Penulis/Art : %s\n" .
                "  • Total Bab   : %d Chapter\n" .
                "  • Format Baca : %s",
                $this->id,
                $this->title,
                $this->releaseYear,
                $this->getType(),
                $this->genre,
                $this->rating,
                $this->author,
                $this->chapterCount,
                $this->readingFormat
            );
        }

        /**
         * [CONTOH PILAR OOP: POLYMORPHISM (BANYAK BENTUK)]
         * Nama method sama dengan di Anime ('consume()'), tetapi perilakunya
         * berbeda: untuk Manga adalah membuka lembar bab e-book digital.
         */
        public function consume(): string
        {
            return "📖 Membuka lembar bab pertama '{$this->title}' karya {$this->author} di {$this->readingFormat}...";
        }
    }

    /**
     * 4. CLASS: User
     * Merepresentasikan pengguna platform dan manajemen watchlist pribadi.
     */
    class User
    {
        private string $userId;
        private string $username;
        private string $email;
        private string $membershipTier;

        /**
         * @var Media[]
         */
        private array $collection = [];

        public function __construct(
            string $userId,
            string $username,
            string $email,
            string $membershipTier = "Premium Green"
        ) {
            $this->userId = $userId;
            $this->username = $username;
            $this->email = $email;
            $this->membershipTier = $membershipTier;
        }

        public function getUserId(): string
        {
            return $this->userId;
        }

        public function getUsername(): string
        {
            return $this->username;
        }

        public function getEmail(): string
        {
            return $this->email;
        }

        public function getMembershipTier(): string
        {
            return $this->membershipTier;
        }

        // Validasi penambahan media ke koleksi pengguna (mencegah duplikat)
        public function addToCollection(Media $media): bool
        {
            if ($this->hasMedia($media->getId())) {
                return false;
            }

            $this->collection[$media->getId()] = $media;
            return true;
        }

        public function removeFromCollection(string $mediaId): bool
        {
            if (isset($this->collection[$mediaId])) {
                unset($this->collection[$mediaId]);
                return true;
            }
            return false;
        }

        public function hasMedia(string $mediaId): bool
        {
            return isset($this->collection[$mediaId]);
        }

        public function getCollection(): array
        {
            return array_values($this->collection);
        }

        public function getCollectionCount(): int
        {
            return count($this->collection);
        }
    }
}

// ==============================================================================
// BLOK 2: NAMESPACE FlipPlay\Services
// Berisi service engine pengelola katalog dan pencarian media
// ==============================================================================
namespace FlipPlay\Services {

    // Import class Media dari namespace Models
    use FlipPlay\Models\Media;

    /**
     * 5. CLASS SERVICE: FlipPlayLibrary
     * Mengelola penyimpanan katalog dan operasi pencarian/filter.
     */
    class FlipPlayLibrary
    {
        private string $libraryName;

        /**
         * @var Media[]
         */
        private array $catalog = [];

        public function __construct(string $libraryName = "FlipPlay Media Center - Green Editorial")
        {
            $this->libraryName = $libraryName;
        }

        public function getLibraryName(): string
        {
            return $this->libraryName;
        }

        public function addMedia(Media $media): void
        {
            $this->catalog[$media->getId()] = $media;
        }

        public function getAllMedia(): array
        {
            return array_values($this->catalog);
        }

        public function countMedia(): int
        {
            return count($this->catalog);
        }

        public function findMediaByTitle(string $keyword): array
        {
            $keyword = trim(strtolower($keyword));
            if ($keyword === '') {
                return [];
            }

            $results = [];
            foreach ($this->catalog as $media) {
                if (str_contains(strtolower($media->getTitle()), $keyword)) {
                    $results[] = $media;
                }
            }

            return $results;
        }

        public function getMediaById(string $id): ?Media
        {
            return $this->catalog[$id] ?? null;
        }

        public function filterByType(string $typeKeyword): array
        {
            $typeKeyword = strtolower($typeKeyword);
            $results = [];

            foreach ($this->catalog as $media) {
                if (str_contains(strtolower($media->getType()), $typeKeyword)) {
                    $results[] = $media;
                }
            }

            return $results;
        }
    }
}

// ==============================================================================
// BLOK 3: GLOBAL NAMESPACE (ENTRY POINT SIMULASI CLI)
// Memanggil class dari kedua namespace menggunakan kata kunci 'use'
// ==============================================================================
namespace {

    // Import seluruh class yang dibutuhkan dari kedua namespace
    use FlipPlay\Models\Media;
    use FlipPlay\Models\Anime;
    use FlipPlay\Models\Manga;
    use FlipPlay\Models\User;
    use FlipPlay\Services\FlipPlayLibrary;

    // Helper formatting tampilan CLI
    function cetakGaris(int $panjang = 72, string $char = "="): void {
        echo str_repeat($char, $panjang) . PHP_EOL;
    }

    function cetakJudul(string $judul): void {
        echo PHP_EOL;
        cetakGaris(72, "=");
        echo "  " . strtoupper($judul) . PHP_EOL;
        cetakGaris(72, "=");
    }

    function cetakSubJudul(string $sub): void {
        echo PHP_EOL . "--- [ " . $sub . " ] ---" . PHP_EOL;
    }

    // Helper untuk membaca input interaktif dari user di terminal
    function bacaInput(string $pesan): string {
        echo $pesan;
        $handle = fopen("php://stdin", "r");
        $input = fgets($handle);
        return trim((string)$input);
    }

    // Helper untuk pause sebelum kembali ke menu
    function jedaEnter(): void {
        echo PHP_EOL;
        echo "Tekan [ENTER] untuk kembali ke Menu Utama...";
        $handle = fopen("php://stdin", "r");
        fgets($handle);
    }

    // ==========================================================================
    // AWAL EKSEKUSI SIMULASI CLI (INTERAKTIF 2 ARAH)
    // ==========================================================================

    // 1. Inisialisasi Service Library FlipPlay
    $library = new FlipPlayLibrary("FlipPlay Green Editorial Media Hub");

    // Default Seed Data
    $library->addMedia(new Anime("ANM-001", "Hutan Cahaya", "Fantasy, Adventure, Nature", 8.9, 2024, 24, "Kyoto Animation", "4K Ultra HD"));
    $library->addMedia(new Anime("ANM-002", "Di Balik Jendela", "Drama, Slice of Life, Mystery", 8.5, 2023, 12, "CloverWorks", "1080p FHD"));
    $library->addMedia(new Anime("ANM-003", "Frieren: Beyond Journey's End", "Fantasy, Adventure, Drama", 9.3, 2023, 28, "Madhouse", "1080p FHD"));
    $library->addMedia(new Manga("MNG-101", "Peta Pulau Rahasia", "Adventure, Mystery, Shounen", 9.1, 2022, 110, "Eiichiro Oda / Shueisha", "FlipReader Webtoon & E-Book"));
    $library->addMedia(new Manga("MNG-102", "Perpustakaan Senja", "Supernatural, Psychological, Mystery", 8.7, 2021, 65, "Kaori Yuki", "FlipReader Digital Tankobon"));
    $library->addMedia(new Manga("MNG-103", "Sousou no Frieren (Manga Edition)", "Fantasy, Adventure", 9.0, 2020, 130, "Kanehito Yamada & Tsukasa Abe", "Digital Chapter Edition"));

    // 2. Inisialisasi User Demo
    $user = new User(
        userId: "USR-2026-001",
        username: "Budi Pratama",
        email: "budi.pratama@webmail.umm.ac.id",
        membershipTier: "FlipPlay Premium Green"
    );
    // Masukkan 2 media default ke watchlist user
    $user->addToCollection($library->getMediaById("ANM-001"));
    $user->addToCollection($library->getMediaById("MNG-101"));

    // LOOP MENU INTERAKTIF
    while (true) {
        echo PHP_EOL;
        cetakGaris(72, "#");
        echo "#                                                                      #" . PHP_EOL;
        echo "#          FLIPPLAY BACKEND ENGINE - TERMINAL INTERACTIVE HUB          #" . PHP_EOL;
        echo "#                  Edisi: Green Editorial (Modul 3 PHP OOP)            #" . PHP_EOL;
        echo "#                                                                      #" . PHP_EOL;
        cetakGaris(72, "#");
        echo " Selamat Datang, {$user->getUsername()}! [Paket: {$user->getMembershipTier()}]" . PHP_EOL;
        echo " Katalog Library: {$library->getLibraryName()} ({$library->countMedia()} Judul)" . PHP_EOL;
        cetakGaris(72, "-");
        echo " [1] Tampilkan Seluruh Katalog Media (Anime & Manga)" . PHP_EOL;
        echo " [2] Cari Media Berdasarkan Kata Kunci Judul" . PHP_EOL;
        echo " [3] Putar Video / Baca Lembar Media (Polymorphism: consume())" . PHP_EOL;
        echo " [4] Tambah Media Baru ke Katalog (Input Interaktif Admin)" . PHP_EOL;
        echo " [5] Kelola Watchlist Pribadi Pengguna (Lihat / Tambah Media)" . PHP_EOL;
        echo " [6] Jalankan Otomatis Seluruh 5 Skenario Simulasi Modul 3" . PHP_EOL;
        echo " [0] Keluar dari Program" . PHP_EOL;
        cetakGaris(72, "-");

        $pilihan = bacaInput("Pilih menu [0-6] > ");

        switch ($pilihan) {
            // ------------------------------------------------------------------
            // MENU 1: TAMPILKAN KATALOG
            // ------------------------------------------------------------------
            case "1":
                cetakJudul("1. Katalog Seluruh Media Tersedia di FlipPlay");
                printf("%-8s | %-32s | %-16s | %-6s | %-4s\n", "ID", "Judul Media", "Kategori", "Rating", "Rilis");
                cetakGaris(72, "-");

                foreach ($library->getAllMedia() as $media) {
                    $kategoriRingkas = ($media instanceof Anime) ? "Anime (Video)" : "Manga (Reading)";
                    printf(
                        "%-8s | %-32s | %-16s | ⭐ %-4.1f | %-4d\n",
                        $media->getId(),
                        mb_strimwidth($media->getTitle(), 0, 32, "..."),
                        $kategoriRingkas,
                        $media->getRating(),
                        $media->getReleaseYear()
                    );
                }
                jedaEnter();
                break;

            // ------------------------------------------------------------------
            // MENU 2: PENCARIAN MEDIA
            // ------------------------------------------------------------------
            case "2":
                cetakJudul("2. Pencarian Media Berdasarkan Judul");
                $keyword = bacaInput("Masukkan kata kunci pencarian (contoh: Frieren, Hutan, Senja) : ");

                $hasil = $library->findMediaByTitle($keyword);
                cetakSubJudul("Hasil Pencarian: \"{$keyword}\"");
                if (empty($hasil)) {
                    echo "  [i] Maaf, tidak ditemukan media dengan kata kunci '{$keyword}'." . PHP_EOL;
                } else {
                    echo "  Ditemukan " . count($hasil) . " media:" . PHP_EOL;
                    foreach ($hasil as $item) {
                        printf("    -> [%s] %s (%s | Skor: ⭐ %.1f)\n", $item->getId(), $item->getTitle(), $item->getType(), $item->getRating());
                    }
                }
                jedaEnter();
                break;

            // ------------------------------------------------------------------
            // MENU 3: POLYMORPHISM DEMO (CONSUME MEDIA)
            // ------------------------------------------------------------------
            case "3":
                cetakJudul("3. Uji Coba Polymorphism: Nikmati Konten (consume())");
                echo "Daftar Media Tersedia:" . PHP_EOL;
                foreach ($library->getAllMedia() as $m) {
                    echo "  • [{$m->getId()}] {$m->getTitle()} ({$m->getType()})" . PHP_EOL;
                }
                echo PHP_EOL;
                $targetId = strtoupper(bacaInput("Masukkan ID Media yang ingin dinikmati (contoh: ANM-001 atau MNG-101): "));
                $pilihanMedia = $library->getMediaById($targetId);

                if ($pilihanMedia !== null) {
                    cetakSubJudul("Detail Informasi Media ({$pilihanMedia->getType()})");
                    echo $pilihanMedia->getDetailInfo() . PHP_EOL . PHP_EOL;
                    echo "--- Aksi Interaktif (Polymorphism) ---" . PHP_EOL;
                    echo "  " . $pilihanMedia->consume() . PHP_EOL;
                } else {
                    echo "  [!] Media dengan ID '{$targetId}' tidak ditemukan di katalog." . PHP_EOL;
                }
                jedaEnter();
                break;

            // ------------------------------------------------------------------
            // MENU 4: TAMBAH MEDIA INTERAKTIF OLEH USER
            // ------------------------------------------------------------------
            case "4":
                cetakJudul("4. Input Media Baru ke Katalog (Admin Mode)");
                echo "Pilih Tipe Media yang ingin ditambahkan:" . PHP_EOL;
                echo "  [1] Anime (Video Streaming)" . PHP_EOL;
                echo "  [2] Manga (Digital Reading)" . PHP_EOL;
                $tipeInput = bacaInput("Pilihan [1/2] > ");

                $idMedia = bacaInput("Masukkan ID Media (misal ANM-004 / MNG-104) : ");
                $judulMedia = bacaInput("Masukkan Judul Media                           : ");
                $genreMedia = bacaInput("Masukkan Genre (misal: Action, Fantasy)         : ");
                $ratingMedia = (float)bacaInput("Masukkan Rating (0.0 - 10.0)                    : ");
                $tahunMedia = (int)bacaInput("Masukkan Tahun Rilis (misal: 2024)              : ");

                if ($tipeInput === "1") {
                    $episode = (int)bacaInput("Jumlah Episode (angka)                          : ");
                    $studio = bacaInput("Nama Studio Animasi                             : ");
                    $kualitas = bacaInput("Kualitas Video (Default: 1080p FHD)             : ");
                    if (empty($kualitas)) $kualitas = "1080p FHD";

                    $objekBaru = new Anime($idMedia, $judulMedia, $genreMedia, $ratingMedia, $tahunMedia, $episode, $studio, $kualitas);
                    $library->addMedia($objekBaru);
                    echo PHP_EOL . "  [✓] Sukses! Anime '{$judulMedia}' berhasil dimasukkan ke katalog." . PHP_EOL;
                } else {
                    $chapter = (int)bacaInput("Jumlah Chapter (angka)                          : ");
                    $author = bacaInput("Penulis / Mangaka                               : ");
                    $format = bacaInput("Format Baca (Default: FlipReader E-Book)        : ");
                    if (empty($format)) $format = "FlipReader E-Book";

                    $objekBaru = new Manga($idMedia, $judulMedia, $genreMedia, $ratingMedia, $tahunMedia, $chapter, $author, $format);
                    $library->addMedia($objekBaru);
                    echo PHP_EOL . "  [✓] Sukses! Manga '{$judulMedia}' berhasil dimasukkan ke katalog." . PHP_EOL;
                }
                jedaEnter();
                break;

            // ------------------------------------------------------------------
            // MENU 5: KELOLA WATCHLIST PENGGUNA
            // ------------------------------------------------------------------
            case "5":
                cetakJudul("5. Manajemen Koleksi Pribadi Pengguna (Watchlist)");
                echo "Data Pengguna: {$user->getUsername()} ({$user->getEmail()}) - Paket {$user->getMembershipTier()}" . PHP_EOL;
                cetakSubJudul("Daftar Koleksi Anda Saat Ini ({$user->getCollectionCount()} Item)");

                $koleksi = $user->getCollection();
                if (empty($koleksi)) {
                    echo "  [i] Koleksi Anda masih kosong." . PHP_EOL;
                } else {
                    printf("%-3s | %-8s | %-30s | %-15s | %-6s\n", "No", "ID", "Judul", "Format", "Rating");
                    cetakGaris(72, "-");
                    foreach ($koleksi as $idx => $item) {
                        $format = ($item instanceof Anime) ? "Video Stream" : "Digital Read";
                        printf(
                            "%-3d | %-8s | %-30s | %-15s | ⭐ %.1f\n",
                            $idx + 1,
                            $item->getId(),
                            mb_strimwidth($item->getTitle(), 0, 30, "..."),
                            $format,
                            $item->getRating()
                        );
                    }
                }

                echo PHP_EOL . "Aksi Koleksi:" . PHP_EOL;
                echo "  [1] Tambah Media dari Katalog ke Watchlist Saya" . PHP_EOL;
                echo "  [2] Hapus Media dari Watchlist" . PHP_EOL;
                echo "  [0] Kembali" . PHP_EOL;
                $aksiUser = bacaInput("Pilihan Aksi [0-2] > ");

                if ($aksiUser === "1") {
                    $idTarget = strtoupper(bacaInput("Masukkan ID Media yang ingin disimpan ke koleksi: "));
                    $mediaDitemukan = $library->getMediaById($idTarget);
                    if ($mediaDitemukan !== null) {
                        $sukses = $user->addToCollection($mediaDitemukan);
                        if ($sukses) {
                            echo "  [✓] Berhasil! '{$mediaDitemukan->getTitle()}' telah ditambahkan ke koleksi Anda." . PHP_EOL;
                        } else {
                            echo "  [!] Gagal: '{$mediaDitemukan->getTitle()}' SUDAH ADA di dalam koleksi Anda (Validasi Duplikasi Berfungsi!)." . PHP_EOL;
                        }
                    } else {
                        echo "  [!] Media dengan ID '{$idTarget}' tidak ada di katalog." . PHP_EOL;
                    }
                } elseif ($aksiUser === "2") {
                    $idHapus = strtoupper(bacaInput("Masukkan ID Media yang ingin dihapus dari koleksi: "));
                    if ($user->removeFromCollection($idHapus)) {
                        echo "  [✓] Media '{$idHapus}' berhasil dihapus dari koleksi Anda." . PHP_EOL;
                    } else {
                        echo "  [!] Media '{$idHapus}' tidak ditemukan dalam koleksi Anda." . PHP_EOL;
                    }
                }
                jedaEnter();
                break;

            // ------------------------------------------------------------------
            // MENU 6: SIMULASI LENGKAP OTOMATIS (SKENARIO MODUL 3)
            // ------------------------------------------------------------------
            case "6":
                cetakJudul("6. Menjalankan 5 Skenario Otomatis (Demo Lengkap Modul 3)");
                
                // Skenario 1
                cetakSubJudul("Skenario 1: Input Media ke Library");
                echo "Menginisialisasi katalog dan menghitung total media..." . PHP_EOL;
                echo "Total media di perpustakaan: " . $library->countMedia() . " item." . PHP_EOL;

                // Skenario 2
                cetakSubJudul("Skenario 2: Menampilkan Katalog");
                foreach ($library->getAllMedia() as $m) {
                    printf("  -> [%s] %-30s | %s\n", $m->getId(), $m->getTitle(), $m->getType());
                }

                // Skenario 3
                cetakSubJudul("Skenario 3: Pencarian Kata Kunci 'Frieren'");
                $cari = $library->findMediaByTitle("Frieren");
                foreach ($cari as $c) {
                    echo "  Ditemukan: [{$c->getId()}] {$c->getTitle()} (Rating: {$c->getRating()})" . PHP_EOL;
                }

                // Skenario 4
                cetakSubJudul("Skenario 4: Polymorphism Test (consume())");
                echo "Anime : " . $library->getMediaById("ANM-001")->consume() . PHP_EOL;
                echo "Manga : " . $library->getMediaById("MNG-101")->consume() . PHP_EOL;

                // Skenario 5
                cetakSubJudul("Skenario 5: Simulasi Validasi Watchlist");
                echo "Mencoba menambahkan lagi 'ANM-001' yang sudah ada di koleksi Budi..." . PHP_EOL;
                $cobaLagi = $user->addToCollection($library->getMediaById("ANM-001"));
                if (!$cobaLagi) {
                    echo "  [!] Uji Validasi Berhasil: Duplikat ditolak oleh sistem!" . PHP_EOL;
                }

                cetakGaris(72, "=");
                echo "  RINGKASAN PEMENUHAN RUBRIK PENILAIAN OOP MODUL 3:" . PHP_EOL;
                echo "  1. Minimal 3 Class           : Terpenuhi (Media, Anime, Manga, User, FlipPlayLibrary)" . PHP_EOL;
                echo "  2. Constructor (__construct) : Terpenuhi" . PHP_EOL;
                echo "  3. Property & Method         : Terpenuhi" . PHP_EOL;
                echo "  4. Access Modifier           : Terpenuhi (private, protected, public)" . PHP_EOL;
                echo "  5. Inheritance & Polymorphism: Terpenuhi (extends & consume() override)" . PHP_EOL;
                echo "  6. Type Hinting & Return Type: Terpenuhi" . PHP_EOL;
                echo "  7. Namespace                 : Terpenuhi (FlipPlay\\Models & FlipPlay\\Services)" . PHP_EOL;
                echo "  8. Entry Point (index.php)   : Terpenuhi" . PHP_EOL;
                cetakGaris(72, "=");
                jedaEnter();
                break;

            // ------------------------------------------------------------------
            // MENU 0: KELUAR
            // ------------------------------------------------------------------
            case "0":
                echo PHP_EOL . "Terima kasih telah menggunakan FlipPlay Backend Engine Simulation. Sampai jumpa!" . PHP_EOL . PHP_EOL;
                exit(0);

            default:
                echo PHP_EOL . "  [!] Pilihan tidak valid. Silakan pilih angka antara 0 sampai 6." . PHP_EOL;
                jedaEnter();
                break;
        }
    }
}
