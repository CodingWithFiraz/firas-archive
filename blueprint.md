# Blueprint: Museum-Style Web Gallery (Tugas 1 – Tugas 10)

## 1. Konsep & Identitas Visual
Website galeri kuratorial yang merangkum seluruh proyek tugas kuliah (`tugas_1` s.d. `tugas_10`) dengan pendekatan **Old Museum Editorial**—menggabungkan tekstur dinding museum klasik, palet warna hangat bernuansa antik, serta tata letak grid modern yang tegas dan kontras[cite: 2, 3].

### Color Palette (High-Contrast Antique Museum)
- **Primary Canvas (Antique Plaster Cream):** `#F3EFE6`
- **Secondary Surface (Warm Parchment):** `#EAE3D5`
- **Hero & Dark Accent (Obsidian Charcoal):** `#191816`
- **Primary Typography (Deep Sepia Ink):** `#1F1C18`
- **Muted Metadata Text (Aged Slate):** `#5E584F`
- **Curatorial Accent (Antique Bronze / Ochre):** `#8C6A3F`
- **Architectural Hairline Border:** `#D6CEC0`

### Tekstur & Tipografi
- **Wall Texture:** Overlay SVG `feTurbulence` halus (`opacity: 0.035`, `pointer-events: none`) di atas `#F3EFE6` untuk menciptakan kesan dinding plester galeri kuno tanpa membebani performa.
- **Heading Font:** `Cormorant Garamond` (Serif klasik, huruf kapital renggang untuk judul pameran & nama galeri)[cite: 2].
- **Body & UI Font:** `Plus Jakarta Sans` atau `Inter` (Sans-serif bersih untuk deskripsi karya, metadata nomor tugas, dan navigasi)[cite: 2].

---

## 2. Struktur Tata Letak (Mengacu Referensi Layout)
Halaman utama dibangun di root directory sebagai `index.php` (selaras dengan struktur PHP yang sudah ada di workspace)[cite: 3]:

1. **Top Navigation Bar (Minimalist Museum Header)**
   - Background `#191816`, teks `#F3EFE6`, garis bawah tipis `1px solid rgba(243,239,230,0.12)`.
   - Kiri: Monogram / Judul Galeri. Kanan: Anchor link (`Exhibitions`, `About Me`, `Archive`).
2. **Hero Section & Auto-Scrolling Thumbnail Carousel**
   - Background `#191816` penuh dengan judul serif besar di tengah atas (`ARCHIVE OF WORKS` / subjudul tugas kuliah)[cite: 2].
   - **Auto Carousel:** Strip horizontal berisi thumbnail seluruh tugas (`tugas_1` – `tugas_10`) dengan variasi tinggi/rasio bingkai bergaya kurasi lukisan museum (seperti referensi)[cite: 2]. Bergerak otomatis secara halus (*smooth infinite marquee/carousel*), berhenti saat di-*hover*, dan dapat diklik langsung menuju halaman tugas.
3. **Section `EXHIBITIONS / KARYA` (Menggantikan posisi "YOUR VISIT")**
   - Header section: Judul serif `EXHIBITIONS` di kiri dan label indeks `COLLECTION 01—10` di kanan[cite: 2].
   - **Grid Card Karya:** Deretan kartu pameran berjajar horizontal/responsif dengan rasio thumbnail bervariasi (portrait & landscape museum framing) tanpa sudut membulat berlebihan (`rounded-none` atau `2px`)[cite: 2].
   - Setiap kartu berisi: Thumbnail karya, label mikro uppercase (`TUGAS 01` — kategori/teknologi), judul proyek, dan deskripsi singkat 2 baris[cite: 2]. Klik kartu langsung membuka file tugas terkait.
4. **Section `ABOUT ME` (Mengacu blok "CURRENT EXHIBITION")**
   - Layout asimetris 2 kolom dengan garis pembatas tipis di atasnya[cite: 2].
   - **Kiri (45%):** Bingkai foto profil/potret pembuat (menggunakan foto dari `uploads/` atau placeholder yang siap diganti).
   - **Kanan (55%):** Label mikro (`CURATOR & DEVELOPER`), Heading nama lengkap, subjudul periode/program studi, serta paragraf deskripsi profil diri dan perjalanan eksplorasi pengembangan web[cite: 2].
5. **Wide Scenic Painting Footer**
   - Tinggi minimal `420px` dengan background lukisan pemandangan klasik (gaya *Romanticism landscape* resolusi tinggi).
   - **Kontras Terjamin:** Menggunakan lapisan gradient gelap berlapis (`linear-gradient(180deg, rgba(25,24,22,0.55) 0%, rgba(25,24,22,0.92) 100%)`) sehingga seluruh teks `#F3EFE6` dan aksen `#D4B483` terbaca tajam tanpa bertabrakan dengan detail lukisan.
   - Berisi pernyataan penutup kuratorial, navigasi cepat daftar tugas, dan informasi hak cipta.

---

## 3. Peta Routing Folder Tugas & Injeksi Tombol Back

### Daftar Target File Berdasarkan Struktur Workspace
*Catatan: Folder `tugas_6` tidak ditemukan di workspace[cite: 3]; jika tidak ada, tampilkan kartu berstatus "Arsip Dalam Proses" atau sesuaikan indeks agar tidak menghasilkan error 404.*

| No | Folder | File Entry Tujuan | Keterangan |
| :--- | :--- | :--- | :--- |
| 01 | `tugas_1/` | `tugas_1/index.php` | Modul PHP 1[cite: 3] |
| 02 | `tugas_2/` | `tugas_2/index.php` | Modul PHP 2 (terdapat juga `latihan2.html`)[cite: 3] |
| 03 | `tugas_3/` | `tugas_3/index.php` | Modul PHP 3[cite: 3] |
| 04 | `tugas_4/` | `tugas_4/index.php` | Modul PHP 4[cite: 3] |
| 05 | `tugas_5/` | `tugas_5/index.php` | Modul PHP 5[cite: 3] |
| 06 | `tugas_6/` | *(Cek ketersediaan)* | Lewati/tandai non-aktif jika folder tidak ada[cite: 3] |
| 07 | `tugas_7/` | `tugas_7/index.php` | Modul PHP 7 (terhubung `api.php`)[cite: 3] |
| 08 | `tugas_8/` | `tugas_8/under-earth-snake.html` | Game Web Snake[cite: 3] |
| 09 | `tugas_9/` | `tugas_9/tts-koran.html` | Teka-Teki Silang Koran[cite: 3] |
| 10 | `tugas_10/` | `tugas_10/tetris_klasik_web.html` | Game Web Tetris Klasik[cite: 3] |

### Spesifikasi Tombol Back pada Setiap Halaman Tugas
- Disuntikkan tepat setelah tag pembuka `<body>` pada setiap file entry di atas tanpa mengubah logika PHP, HTML, maupun JavaScript yang sudah berjalan.
- **Posisi & Gaya:** `position: fixed; top: 16px; left: 16px; z-index: 99999;` berbentuk lencana museum minimalis (`background: #191816; color: #F3EFE6; border: 1px solid #8C6A3F; padding: 8px 14px; font-size: 12px; letter-spacing: 0.08em; text-decoration: none;`) mengarah ke `../index.php`.
- **Isolasi Style:** Gunakan inline CSS atau class unik (`#museum-gallery-back-btn`) dengan `!important` seperlunya agar tidak tertimpa CSS bawaan game/tugas (`canvas`, `reset.css`, dll.).

---

## 4. Kriteria Verifikasi Akhir
1. Tidak ada link mati (`404`) dari kartu galeri maupun carousel ke seluruh file tugas.
2. Seluruh thumbnail tampil utuh (gunakan gambar lokal di `assets/thumbnails/` berupa ilustrasi/preview SVG/PNG buatan lokal jika screenshot belum tersedia agar tidak bergantung URL eksternal yang rawan putus).
3. Tombol `← Kembali ke Galeri` muncul di pojok kiri atas semua halaman tugas dan berfungsi kembali ke root `index.php` tanpa merusak layout game/aplikasi tugas.
4. Validasi sintaks PHP & HTML bersih tanpa error.