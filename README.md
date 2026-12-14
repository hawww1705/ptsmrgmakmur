# Website Company Profile & Katalog Produk — PT SEMARANG MAKMUR

Website company profile dan katalog produk B2B untuk **PT SEMARANG MAKMUR** (*Pabrik Seng Plat, Gelombang dan Gulungan*, melayani sejak 1971 di Semarang Barat).

Dibangun menggunakan **React + Vite + React Router + Tailwind CSS** (murni frontend-only — **tanpa backend, tanpa database, tanpa autentikasi, tanpa API, dan tanpa penyimpanan data di server**).

Seluruh konten (identitas perusahaan, kontak, produk, layanan, testimoni, FAQ, dan artikel) terpusat di satu file konfigurasi: [`src/data/site.js`](src/data/site.js).

---

## Fitur Utama

- **6 Halaman Lengkap + Detail Dinamis via Slug**:
  - `/` — Beranda (Hero full-screen, strip angka count-up otomatis sejak 1971, 3 kartu produk utama, keunggulan B2B, alur pemesanan 4 langkah, jangkauan pengiriman, testimoni, FAQ accordion, pratinjau artikel, CTA besar)
  - `/tentang-kami` — Profil perusahaan, sejarah sejak 1971, visi & misi, nilai perusahaan, galeri fasilitas & produksi, serta standar kualitas `[ISI]`
  - `/produk` — Katalog produk dengan filter kategori instan tanpa reload (Seng Plat, Seng Gelombang, Seng Gulungan)
  - `/produk/:slug` — Detail produk dengan galeri gambar interaktif, kegunaan, tabel spesifikasi, tombol **"Tanya Produk Ini via WhatsApp"** yang membawa nama produk otomatis, dan produk terkait
  - `/layanan` — Penjualan partai besar & eceran, pemotongan sesuai ukuran, pengiriman & pengambilan pabrik, konsultasi kebutuhan material, serta FAQ
  - `/artikel` & `/artikel/:slug` — Daftar dan detail 3 artikel edukasi B2B dari data statis
  - `/kontak` — Formulir penawaran dengan validasi sisi klien yang menyusun pesan otomatis menuju `wa.me` atau alternatif `mailto:` (tanpa kirim ke server), informasi kontak asli, dan embed Google Maps lokasi pabrik
  - `/sitemap.xml` & `/robots.txt` — Sitemap statis & SEO metadata unik per halaman (Open Graph + Schema.org `LocalBusiness`, `Product`, `Article`)
- **Komponen React Reusable** (`src/components/`): `Layout`, `SeoHead`, `Navbar`, `Footer`, `Logo`, `PageHero`, `SectionHeader`, `ProductCard`, `CtaBanner`, `ContactForm`, `FloatingActions`, `StatCounter`, `FaqAccordion`, `Reveal`.

---

## Cara Menjalankan Proyek

### Prasyarat
- Node.js `>= 18` & npm

### Langkah Menjalankan Lokal

1. Masuk ke direktori proyek:
   ```bash
   cd semarang-makmur
   ```

2. Install dependensi:
   ```bash
   npm install
   ```

3. Jalankan server pengembangan (port default `5173`):
   ```bash
   npm run dev
   ```

4. Build untuk produksi (menghasilkan folder statis `dist/` yang siap deploy ke Vercel, Netlify, Cloudflare Pages, atau hosting statis):
   ```bash
   npm run build
   npm run preview
   ```

---

## Cara Mengedit Konten

Buka satu file terpusat: **`src/data/site.js`**.
Seluruh teks, kontak, produk, spesifikasi, layanan, testimoni, FAQ, dan artikel dapat diubah langsung di file tersebut tanpa database.

---

## Daftar Placeholder `[ISI]` & `TODO` yang Harus Diganti

Seluruh data perusahaan asli (Nama, Tagline, Alamat Jl. Simongan No. 102, Telepon `+62 24 7604285`, Jam Kerja Senin–Jumat 08.00–17.00, Tahun Berdiri 1971) sudah terisi.

Data lain yang belum diketahui sengaja ditandai **`[ISI]`** dan komentar **`TODO:`** tanpa mengarang angka, sertifikat, atau nama klien:

| No | Bagian / Item | Lokasi di `src/data/site.js` (atau file terkait) | Keterangan Pengisian |
|----|---------------|--------------------------------------------------|----------------------|
| 1 | **Nomor WhatsApp (Link `wa.me`)** | `contact.whatsappNumber` | Format angka internasional tanpa `+`/spasi, contoh: `'6281234567890'` |
| 2 | **Tampilan Nomor WhatsApp** | `contact.whatsappDisplay` | Format tampilan di halaman Kontak, contoh: `'+62 812-3456-7890'` |
| 3 | **Email Resmi Perusahaan** | `contact.email` | Contoh: `'sales@semarangmakmur.co.id'` (dipakai di Footer, Kontak, `mailto:`, dan Schema.org) |
| 4 | **Tautan Media Sosial** | `contact.social.instagram`, `facebook`, `linkedin`, `youtube` | Isi URL profil resmi perusahaan |
| 5 | **Logo Resmi Perusahaan** | `company.logoPath` + simpan file di `public/images/logo.png` | Saat ini menggunakan monogram SVG sementara di `src/components/Logo.jsx` |
| 6 | **Favicon Resmi** | `index.html` | Ganti SVG favicon sementara dengan favicon resmi perusahaan |
| 7 | **Pin Google Maps Resmi** | `contact.mapsEmbedUrl` *(opsional)* | Sudah menargetkan alamat asli Jl. Simongan No. 102; opsional ganti ke pin Google Business Profile resmi |
| 8 | **Foto Hero & Open Graph** | `hero.image`, `company.seo.ogImage`, & `index.html` | Ganti foto placeholder Unsplash dengan foto asli pabrik/gulungan seng PT SEMARANG MAKMUR |
| 9 | **Kapasitas Produksi** | `stats[1].value` & `stats[1].unit` | Ganti `'[ISI]'` dengan angka (`number`) kapasitas produksi aktual agar count-up aktif otomatis |
| 10 | **Jumlah Pelanggan / Mitra B2B** | `stats[2].value` & `stats[2].unit` | Ganti `'[ISI]'` dengan angka (`number`) jumlah toko/kontraktor mitra aktual |
| 11 | **Foto & Spesifikasi Produk** | `products[*].image`, `gallery`, dan `specs` (`Ketebalan`, `Lebar`, `Panjang`, `Warna / Finishing`, dll) | Ganti semua `'[ISI]'` dan foto Unsplash dengan data teknis & foto asli Seng Plat, Seng Gelombang, dan Seng Gulungan |
| 12 | **Keunggulan Perusahaan** | `whyChooseUs[*]` | Sesuaikan dengan kebijakan harga, stok, pengiriman, dan MOQ aktual |
| 13 | **Area Jangkauan Pengiriman** | `shippingCoverage.regions[*]` & `shippingCoverage.image` | Lengkapi daftar kota layanan, estimasi kirim (`leadTime`), dan ganti foto armada |
| 14 | **Profil, Timeline Sejarah & Visi Misi** | `about.introParagraphs`, `about.timeline`, `about.vision`, `about.missions` | Lengkapi paragraf profil, tonggak sejarah setelah 1971, dan visi misi resmi |
| 15 | **Galeri Fasilitas Pabrik** | `about.facilities[*]` | Ganti 4 foto Unsplash dengan dokumentasi asli pabrik, mesin, QC, dan gudang |
| 16 | **Standar Kualitas & Sertifikasi** | `about.qualityStandards[*]` | Ganti `'[ISI]'` dengan nomor SNI / ISO / prosedur inspeksi mutu aktual |
| 17 | **Detail Layanan & FAQ** | `services[*]` & `faqs[*]` | Konfirmasi ketersediaan potong custom, MOQ, ongkir, dan ganti 4 foto Unsplash |
| 18 | **Testimoni & Nama Klien** | `testimonials[*]` | Ganti 3 slot testimoni `'[ISI]'` dengan kutipan dan nama pelanggan asli |
| 19 | **Foto Artikel Blog** | `articles[*].image` | Ganti 3 foto Unsplash artikel dengan foto dokumentasi asli (opsional) |

---

## Struktur Direktori

```text
semarang-makmur/
├── index.html
├── public/
│   ├── _redirects                 # SPA fallback untuk Netlify
│   ├── robots.txt
│   └── sitemap.xml
├── src/
│   ├── components/                # Komponen React reusable
│   ├── data/site.js               # SATU FILE TERPUSAT untuk konfigurasi & konten
│   ├── pages/                     # Halaman Home, About, Products, Services, Articles, Contact, 404
│   ├── utils/site.js              # Helper tahun pengalaman 1971, link WA/email, lookup slug
│   ├── App.jsx                    # Routing React Router
│   ├── index.css                  # Tailwind CSS & utilitas UI industrial bersih
│   └── main.jsx
├── vercel.json                    # SPA rewrite untuk Vercel
└── README.md
```
