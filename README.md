# Website Company Profile & Katalog Produk — PT SEMARANG MAKMUR

Website company profile dan katalog produk B2B untuk **PT SEMARANG MAKMUR** (*Pabrik Seng Plat, Gelombang dan Gulungan*, melayani sejak 1971 di Semarang Barat).

Dibangun ulang dari nol menggunakan arsitektur **Frontend-Only (Laravel + Blade + Tailwind CSS + Alpine.js)** — **tanpa database, tanpa model, tanpa migrasi, tanpa seeder, tanpa autentikasi, tanpa admin panel, dan tanpa penyimpanan data di server**.

Seluruh konten (identitas perusahaan, kontak, produk, layanan, testimoni, FAQ, dan artikel) terpusat di satu file PHP: [`config/site.php`](config/site.php).

---

## Fitur Utama

- **6 Halaman Lengkap + Detail Dinamis via Slug**:
  - `/` — Beranda (Hero full-screen, strip angka count-up otomatis sejak 1971, 3 produk utama, keunggulan B2B, alur pemesanan 4 langkah, jangkauan pengiriman, testimoni, FAQ accordion, pratinjau artikel, CTA besar)
  - `/tentang-kami` — Profil perusahaan, sejarah sejak 1971, visi & misi, nilai perusahaan, galeri fasilitas & produksi, serta standar kualitas `[ISI]`
  - `/produk` — Katalog produk dengan filter kategori instan memakai Alpine.js (Seng Plat, Seng Gelombang, Seng Gulungan) tanpa reload halaman
  - `/produk/{slug}` — Detail produk lengkap dengan galeri gambar interaktif, kegunaan, tabel spesifikasi, tombol **"Tanya Produk Ini via WhatsApp"** dengan nama produk otomatis, dan produk terkait
  - `/layanan` — Penjualan partai besar & eceran, pemotongan sesuai ukuran, pengiriman & pengambilan pabrik, konsultasi kebutuhan material, serta FAQ
  - `/artikel` & `/artikel/{slug}` — Daftar dan detail 3 artikel edukasi B2B dari array statis
  - `/kontak` — Formulir penawaran dengan validasi sisi klien (Alpine.js) yang menyusun pesan otomatis menuju `wa.me` atau alternatif `mailto:` (tanpa kirim ke server), informasi kontak asli, dan embed Google Maps lokasi pabrik
  - `/sitemap.xml` — Sitemap XML statis yang dihasilkan otomatis dari daftar halaman, produk, dan artikel
- **Komponen Blade Reusable** (`resources/views/components/`):
  - `layouts/app.blade.php` (SEO unik per halaman, Open Graph, Schema.org `LocalBusiness`, + `Product` & `Article` JSON-LD)
  - `navbar.blade.php` (sticky transparan di atas hero lalu solid saat scroll, menu mobile fullscreen)
  - `footer.blade.php`
  - `logo.blade.php`
  - `page-hero.blade.php`
  - `section-header.blade.php`
  - `product-card.blade.php`
  - `cta-banner.blade.php`
  - `contact-form.blade.php`
  - `floating-actions.blade.php` (tombol WhatsApp & Telepon floating)

---

## Cara Menjalankan Proyek (Tanpa Migrate)

### Prasyarat
- PHP `>= 8.1`
- Composer
- Node.js `>= 18` & npm (hanya dibutuhkan bila mengubah CSS/JS; aset hasil build sudah tersedia di `public/build/`)

### Langkah Menjalankan

1. Masuk ke direktori proyek:
   ```bash
   cd semarang-makmur
   ```

2. *(Jika baru clone/copy tanpa folder `vendor`)* install dependensi PHP dan buat file `.env`:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

3. *(Jika ingin mengedit Tailwind CSS / Alpine.js)* install dependensi frontend dan build aset:
   ```bash
   npm install
   npm run build
   ```
   Untuk mode pengembangan dengan hot-reload:
   ```bash
   npm run dev
   ```

4. Jalankan server lokal Laravel (**TIDAK perlu `php artisan migrate`**):
   ```bash
   php artisan serve
   ```

5. Buka browser di:
   ```
   http://127.0.0.1:8000
   ```

---

## Cara Mengedit Konten

Buka satu file terpusat: **`config/site.php`**.
Seluruh teks, kontak, produk, spesifikasi, layanan, testimoni, FAQ, dan artikel dapat diubah langsung di file tersebut tanpa menyentuh database.

Setelah mengubah `config/site.php` di lingkungan produksi (jika config di-cache), jalankan:
```bash
php artisan config:clear
```

---

## Daftar Placeholder `[ISI]` & `TODO` yang Harus Diganti

Seluruh data perusahaan asli (Nama, Tagline, Alamat Jl. Simongan No. 102, Telepon `+62 24 7604285`, Jam Kerja Senin–Jumat 08.00–17.00, Tahun Berdiri 1971) sudah terisi.

Data lain yang belum diketahui sengaja ditandai **`[ISI]`** dan komentar **`TODO:`** tanpa mengarang angka, sertifikat, atau nama klien. Berikut daftar lengkap yang wajib dilengkapi sebelum go-live:

| No | Bagian / Item | Lokasi di `config/site.php` (atau file terkait) | Keterangan Pengisian |
|----|---------------|--------------------------------------------------|----------------------|
| 1 | **Nomor WhatsApp (Link `wa.me`)** | `contact.whatsapp_number` | Format angka internasional tanpa `+`/spasi, contoh: `6281234567890` |
| 2 | **Tampilan Nomor WhatsApp** | `contact.whatsapp_display` | Format tampilan di halaman Kontak, contoh: `+62 812-3456-7890` |
| 3 | **Email Resmi Perusahaan** | `contact.email` | Contoh: `sales@semarangmakmur.co.id` (digunakan di Footer, Kontak, `mailto:`, dan Schema.org) |
| 4 | **Tautan Media Sosial** | `contact.social.instagram`, `facebook`, `linkedin`, `youtube` | Isi URL profil resmi perusahaan |
| 5 | **Logo Resmi Perusahaan** | `company.logo_path` + simpan file di `public/images/logo.png` | Saat ini menggunakan monogram SVG industrial sementara di `components/logo.blade.php` |
| 6 | **Favicon Resmi** | `resources/views/components/layouts/app.blade.php` | Ganti SVG favicon sementara dengan favicon resmi perusahaan |
| 7 | **Pin Google Maps Resmi** | `contact.maps_embed_url` *(opsional)* | Saat ini sudah menargetkan alamat asli Jl. Simongan No. 102; opsional ganti ke embed pin Google Business Profile resmi |
| 8 | **Foto Hero & Open Graph** | `hero.image` & `company.seo.og_image` | Ganti foto placeholder Unsplash dengan foto asli pabrik/gulungan seng PT SEMARANG MAKMUR |
| 9 | **Kapasitas Produksi** | `stats[1].value` & `stats[1].unit` | Ganti `[ISI]` dengan angka kapasitas produksi aktual (ubah ke integer agar animasi count-up aktif otomatis) |
| 10 | **Jumlah Pelanggan / Mitra B2B** | `stats[2].value` & `stats[2].unit` | Ganti `[ISI]` dengan jumlah toko/kontraktor mitra aktual (integer untuk count-up) |
| 11 | **Foto & Spesifikasi Produk** | `products[*].image`, `gallery`, dan `specs` (`Ketebalan`, `Lebar`, `Panjang`, `Warna / Finishing`, `Lapisan Pelindung`, `Berat`, `Standar Mutu`, dll) | Ganti semua `[ISI]` dan foto Unsplash dengan data teknis & foto asli Seng Plat, Seng Gelombang, dan Seng Gulungan (hapus/sesuaikan 3 item varian jika hanya ingin menampilkan 3 produk inti) |
| 12 | **Keunggulan Perusahaan** | `why_choose_us[*]` | Sesuaikan keterangan skema harga, stok, pengiriman, dan MOQ dengan kebijakan aktual |
| 13 | **Area Jangkauan Pengiriman** | `shipping_coverage.regions[*]` & `shipping_coverage.image` | Lengkapi daftar kota layanan, estimasi waktu kirim (`lead_time`), dan ganti foto armada |
| 14 | **Profil, Timeline Sejarah & Visi Misi** | `about.intro_paragraphs`, `about.timeline`, `about.vision`, `about.missions` | Lengkapi paragraf profil, tonggak tahun sejarah setelah 1971, dan rumusan visi misi resmi |
| 15 | **Galeri Fasilitas Pabrik** | `about.facilities[*].image` & `caption` | Ganti 4 foto Unsplash dengan dokumentasi asli area coil, mesin roll forming, QC, dan gudang pabrik |
| 16 | **Standar Kualitas & Sertifikasi** | `about.quality_standards[*]` | Ganti `[ISI]` dengan nomor SNI / ISO / prosedur inspeksi mutu aktual (hapus baris yang tidak berlaku) |
| 17 | **Detail Layanan & FAQ** | `services[*]` & `faqs[*]` | Konfirmasi ketersediaan potong custom, ketentuan MOQ, ongkos kirim, dan ganti 4 foto Unsplash |
| 18 | **Testimoni & Nama Klien** | `testimonials[*]` | Ganti 3 slot testimoni `[ISI]` dengan kutipan dan nama/perusahaan pelanggan asli |
| 19 | **Foto Artikel Blog** | `articles[*].image` | Ganti 3 foto Unsplash pada artikel dengan foto dokumentasi asli (opsional) |

---

## Struktur Direktori Penting

```text
semarang-makmur/
├── app/
│   ├── Http/Controllers/PageController.php   # Render halaman Blade & sitemap.xml (GET only)
│   └── Support/Site.php                      # Helper statis (hitung tahun sejak 1971, link WA, lookup slug)
├── config/
│   └── site.php                              # SATU FILE TERPUSAT untuk seluruh konfigurasi & konten
├── public/
│   ├── build/                                # Aset produksi Tailwind CSS & Alpine.js (hasil Vite build)
│   └── robots.txt
├── resources/
│   ├── css/app.css                           # Palet warna industrial, tipografi & utilitas UI
│   ├── js/app.js                             # Alpine.js (navbar, count-up, filter produk, form WA/email)
│   └── views/
│       ├── components/                       # Komponen Blade reusable (layout, navbar, footer, kartu, form, CTA)
│       ├── errors/404.blade.php
│       └── pages/                            # Halaman home, about, products, services, articles, contact, sitemap
├── routes/
│   └── web.php                               # Route GET-only (tanpa routes/api.php)
└── README.md
```
