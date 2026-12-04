# Panduan Praktikum & Cheat Sheet Demo Modul 3: PHP OOP (FlipPlay Engine)

Dokumen ini berisi rangkuman materi esensial dari **Modul 3 Pemrograman Web (Laboratorium Informatika UMM)** beserta bank pertanyaan yang paling sering ditanyakan oleh Asisten Lab saat sesi demo praktikum.

---

## 📑 Daftar Isi
1. [Cara Menjalankan Program](#1-cara-menjalankan-program)
2. [Materi Esensial & Konsep OOP PHP](#2-materi-esensial--konsep-oop-php)
3. [Daftar 10 Pertanyaan yang Pasti Ditanya Asisten & Jawabannya](#3-daftar-10-pertanyaan-yang-pasti-ditanya-asisten--jawabannya)
4. [Peta Letak Kode di index.php](#4-peta-letak-kode-di-indexphp)

---

## 1. Cara Menjalankan Program
C:\laragon\bin\php\php-8.2.34-nts-Win32-vs16-x64\php.exe artisan serve

### A. Backend PHP (Simulasi CLI Modul 3)
Cukup jalankan di terminal terminal VS Code:
```bash
php index.php
```

### B. Frontend Website (Aplikasi FlipPlay Web)
Buka file `public/index.html` langsung di browser atau gunakan ekstensi VS Code *Live Server*.

---

## 2. Materi Esensial & Konsep OOP PHP

### A. Mengapa Beralih dari Prosedural ke OOP? (Halaman 9–10 Modul)
* **Keterbatasan Prosedural:** Kode ditulis sebagai fungsi-fungsi lepas. Ketika aplikasi membesar, terjadi penumpukan ratusan fungsi acak yang berisiko mengalami *name collision* (nama fungsi bentrok), data tidak aman karena tersebar secara global, dan alur program sulit dipetakan serta sulit di-*maintain*.
* **Solusi OOP:** Mengorganisasi data (*property*) dan perilaku (*method*) ke dalam satu kesatuan unit terstruktur yang disebut **Objek**.

### B. 4 Pilar Utama OOP (Tabel 2.1 Modul Halaman 10)
1. **Encapsulation (Enkapsulasi):** Membungkus data (*property*) dan perilaku (*method*) dalam satu class serta membatasi akses langsung dari luar menggunakan access modifier.
2. **Inheritance (Pewarisan):** Kemampuan sebuah child class mewarisi property dan method dari parent class sehingga tidak terjadi duplikasi kode (*reusability*).
3. **Polymorphism (Banyak Bentuk):** Kemampuan method dengan nama yang sama pada class yang berbeda untuk merespons dengan perilaku/output yang berbeda.
4. **Abstraction (Abstraksi):** Menyembunyikan detail implementasi internal yang rumit dan hanya mengekspos antarmuka fungsi esensialnya saja (menggunakan `abstract class` atau `interface`).

### C. Access Modifier (Tabel 2.2 Modul Halaman 14)
* **`public`**: Property/method dapat diakses dari mana saja (dalam class, class turunan, maupun langsung dari luar objek).
* **`protected`**: Hanya dapat diakses di dalam class itu sendiri dan class turunannya (child class).
* **`private`**: Hanya dapat diakses di dalam class tempat ia dideklarasikan saja.

### D. Operator Objek: `->` vs `::` (Halaman 12 Modul)
* **`->` (Object Operator):** Digunakan untuk mengakses property atau method milik **instance objek tertentu**, contoh: `$this->title` atau `$user->getUsername()`.
* **`::` (Scope Resolution Operator):** Digunakan untuk mengakses sesuatu yang melekat pada **class itu sendiri**, seperti memanggil method parent (`parent::__construct()`), konstanta class (`self::MAX_VAL`), atau static method (`ClassName::method()`).

### E. Type Hinting & Return Type (Halaman 20–21 Modul)
Fitur PHP 8 untuk mendeklarasikan tipe data parameter dan nilai balik fungsi secara eksplisit:
* **Type Hinting (Parameter):** `function addMedia(Media $media)` $\rightarrow$ Hanya menerima objek instansiasi turunan class `Media`.
* **Return Type (Kembalian):** `: string`, `: bool`, `: int`, `: void` $\rightarrow$ Menjamin tipe data nilai balik selalu tepat dan terhindar dari bug logika.

---

## 3. Daftar 10 Pertanyaan yang Pasti Ditanya Asisten & Jawabannya

Berikut bocoran pertanyaan yang sering diajukan saat demo pemahaman (bobot nilai 10%):

### Q1: "Coba jelaskan alur sistem backend engine yang kamu buat!"
> **Jawaban:**  
> "Saya membangun engine backend untuk platform streaming & reading **FlipPlay**. Terdapat `abstract class Media` sebagai cetak biru dasar yang diturunkan ke `Anime` dan `Manga`. Objek media tersebut dikelola oleh class service `FlipPlayLibrary` untuk keperluan katalog dan pencarian. Selain itu, ada class `User` yang memiliki koleksi pribadi (watchlist/reading list) dengan validasi agar user tidak menyimpan media yang sama dua kali."

---

### Q2: "Kenapa class Media dibuat sebagai Abstract Class, bukan class biasa?"
> **Jawaban:**  
> "Karena di dunia nyata, entitas *Media* bersifat abstrak. Di platform FlipPlay, user tidak menonton 'Media', melainkan menonton 'Anime' atau membaca 'Manga'. Dengan membuat `Media` sebagai abstract class, class tersebut tidak bisa diinstansiasi langsung (`new Media()` dilarang oleh PHP) dan memaksa setiap child class untuk mengimplementasikan method abstrak `getType()`, `getDetailInfo()`, dan `consume()`."

---

### Q3: "Apa itu Constructor dan apa fungsinya?"
> **Jawaban:**  
> "Constructor adalah method spesial (`__construct()`) yang otomatis dieksekusi pertama kali saat objek dibuat menggunakan kata kunci `new`. Fungsinya untuk menginisialisasi nilai awal properti (seperti ID, judul, rating) agar objek langsung memiliki data yang lengkap sejak awal."

---

### Q4: "Apa bedanya `$this` dengan `parent`?"
> **Jawaban:**  
> "* `$this->` merujuk ke **objek saat ini** yang sedang berjalan untuk mengakses property atau method miliknya.  
> * `parent::` digunakan oleh child class untuk memanggil method milik **class induk (parent)**, contohnya `parent::__construct()` pada class `Anime` untuk mengeksekusi constructor milik class `Media`."

---

### Q5: "Di bagian mana kamu menerapkan Polymorphism? Coba tunjukkan!"
> **Jawaban:**  
> "Polymorphism diterapkan pada method `consume()` dan `getDetailInfo()` di class `Anime` dan `Manga`.  
> Keduanya memiliki nama method yang persis sama, yaitu `consume()`. Namun saat dipanggil pada objek `Anime`, ia menghasilkan aksi memutar video `▶️`, sedangkan pada objek `Manga`, ia menghasilkan aksi membuka halaman bacaan `📖`."

---

### Q6: "Mengapa kamu menggunakan access modifier `protected` di class Media, bukan `private`?"
> **Jawaban:**  
> "Jika dideklarasikan sebagai `private`, properti seperti `$title` dan `$rating` tidak akan bisa dibaca atau diakses oleh class anak (`Anime` dan `Manga`). Dengan `protected`, data tersebut tetap terlindungi dan aman dari akses luar, namun tetap dapat diakses oleh class turunannya."

---

### Q7: "Apa keuntungan menerapkan Type Hinting dan Return Type di PHP?"
> **Jawaban:**  
> "Sebagai fitur keamanan tipe data (*strict typing*). Ini mencegah kesalahan runtime akibat perbedaan tipe data (misal: rating terisi string atau null). Kode juga menjadi *self-documenting*, sehingga programmer lain yang membaca kode langsung tahu tipe data apa yang harus dikirim dan dihasilkan."

---

### Q8: "Bagaimana cara sistem mencegah duplikasi media pada koleksi pengguna?"
> **Jawaban:**  
> "Di dalam class `User`, method `addToCollection(Media $media)` mengecek terlebih dahulu dengan memanggil `hasMedia($media->getId())`. Koleksi disimpan menggunakan *associative array* dengan kunci ID media (`$this->collection[$id]`). Jika ID sudah ada, method langsung mengembalikan `false` dan menampilkan pesan galat."

---

### Q9: "Apa perbedaan PHP Prosedural dan PHP OOP?"
> **Jawaban:**  
> "PHP Prosedural fokus pada urutan instruksi dan fungsi-fungsi terpisah dari datanya. Sedangkan PHP OOP mengelompokkan data (*property*) dan logika bisnis (*method*) ke dalam satu unit objek yang merepresentasikan entitas nyata, membuat kode lebih modular, mudah diuji, dan dapat digunakan kembali (*reusable*)."

---

### Q10: "Apa hubungan materi OOP di modul ini dengan Framework Laravel di modul berikutnya?"
> **Jawaban:**  
> "Semua konsep di modul ini merupakan fondasi dasar Laravel. Di Laravel, tabel database direpresentasikan sebagai class Model (Eloquents), routing diarahkan ke Controller (Class), dan berbagai dependensi diatur menggunakan konsep class, inheritance, dan interface."

---

## 4. Peta Letak Kode di index.php

Tunjukkan baris-baris ini saat Asisten meminta bukti implementasi:

| Konsep yang Ditanyakan | Letak Baris di `index.php` | Keterangan Kode |
| :--- | :--- | :--- |
| **Namespace `FlipPlay\Models`** | Baris 23 | Mengorganisasi class `Media`, `Anime`, `Manga`, dan `User` |
| **Abstract Parent Class** | Baris 29 | `abstract class Media` |
| **Protected Properties** | Baris 32 – 36 | `protected string $id;`, `$title`, dll. |
| **Parent Constructor** | Baris 38 – 50 | `public function __construct(...)` |
| **Abstract Methods** | Baris 79 – 81 | `abstract public function consume(): string;` |
| **Inheritance Child Class** | Baris 87 & Baris 162 | `class Anime extends Media`, `class Manga extends Media` |
| **Pemanggilan Parent Constructor** | Baris 104 & Baris 179 | `parent::__construct($id, $title, ...);` |
| **Polymorphism Override Method** | Baris 153 & Baris 228 | Implementasi unik `consume()` untuk Anime & Manga |
| **Class Entitas User & Validasi** | Baris 237 – 314 | `class User` (koleksi pribadi & pencegahan duplikat) |
| **Namespace `FlipPlay\Services`** | Baris 322 | Mengorganisasi service katalog `FlipPlayLibrary` |
| **Global Namespace & Entry Point** | Baris 406 | Mengimpor class dengan `use` dan mengeksekusi simulasi CLI |
