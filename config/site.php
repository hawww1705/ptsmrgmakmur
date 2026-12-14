<?php

/**
 * =============================================================================
 * KONFIGURASI & KONTEN TERPUSAT — PT SEMARANG MAKMUR
 * =============================================================================
 * Seluruh data perusahaan, kontak, produk, layanan, testimoni, FAQ, dan artikel
 * disimpan dalam array PHP di file ini (TANPA database / TANPA backend).
 *
 * PETUNJUK EDIT CEPAT:
 * 1. Mulai dari bagian "1. KONFIGURASI WAJIB DIISI (PLACEHOLDER [ISI])" di bawah.
 * 2. Cari kata "[ISI]" atau "TODO:" di file ini untuk melengkapi data asli
 *    pabrik (nomor WhatsApp, email, sosmed, foto, spesifikasi, sertifikasi, dll).
 * =============================================================================
 */

return [

    /*
    |--------------------------------------------------------------------------
    | 1. KONFIGURASI WAJIB DIISI (GANTI DI SATU TEMPAT)
    |--------------------------------------------------------------------------
    */
    'contact' => [
        // Data asli perusahaan
        'phone_display' => '+62 24 7604285',
        'phone_href' => '+62247604285',

        // TODO: Ganti nomor WhatsApp resmi dengan format internasional tanpa + atau spasi (contoh: 6281234567890)
        'whatsapp_number' => '[ISI]',
        // TODO: Ganti tampilan nomor WhatsApp untuk ditampilkan di halaman Kontak & Footer (contoh: +62 812-3456-7890)
        'whatsapp_display' => '[ISI]',
        // Pesan default saat pengunjung klik tombol WhatsApp umum
        'whatsapp_default_message' => 'Halo PT SEMARANG MAKMUR, saya ingin menanyakan informasi produk dan penawaran harga seng.',

        // TODO: Ganti dengan alamat email resmi perusahaan (contoh: sales@semarangmakmur.co.id)
        'email' => '[ISI]',

        // TODO: Ganti dengan tautan media sosial resmi perusahaan (kosongkan/biarkan [ISI] jika belum ada)
        'social' => [
            'instagram' => '[ISI]',
            'facebook' => '[ISI]',
            'linkedin' => '[ISI]',
            'youtube' => '[ISI]',
        ],

        // Embed Google Maps lokasi asli Jl. Simongan No. 102, Semarang Barat
        // TODO: Opsional — ganti dengan iframe embed URL pin Google Business Profile resmi PT SEMARANG MAKMUR jika tersedia
        'maps_embed_url' => 'https://maps.google.com/maps?q=Jl.%20Simongan%20No.%20102,%20Ngemplak%20Simongan,%20Semarang%20Barat,%20Kota%20Semarang,%20Jawa%20Tengah%2050148&t=&z=16&ie=UTF8&iwloc=&output=embed',
        'maps_direct_url' => 'https://www.google.com/maps/search/?api=1&query=Jl.+Simongan+No.+102,+Ngemplak+Simongan,+Semarang+Barat,+Kota+Semarang,+Jawa+Tengah+50148',
    ],

    /*
    |--------------------------------------------------------------------------
    | 2. IDENTITAS PERUSAHAAN (DATA ASLI)
    |--------------------------------------------------------------------------
    */
    'company' => [
        'name' => 'PT SEMARANG MAKMUR',
        'short_name' => 'SEMARANG MAKMUR',
        'tagline' => 'Pabrik Seng Plat, Gelombang dan Gulungan',
        'founded_year' => 1971,
        'founded_label' => 'Melayani sejak 1971',

        // TODO: Jika sudah memiliki file logo resmi (PNG/SVG), simpan di public/images/logo.png lalu isi path-nya di bawah (contoh: '/images/logo.png'). Jika null, situs menampilkan monogram SVG industrial sementara.
        'logo_path' => null,

        'address' => [
            'full' => 'Jl. Simongan No. 102, Ngemplak Simongan, Semarang Barat, Kota Semarang, Jawa Tengah 50148',
            'street' => 'Jl. Simongan No. 102, Ngemplak Simongan',
            'district' => 'Semarang Barat',
            'city' => 'Kota Semarang',
            'province' => 'Jawa Tengah',
            'postal_code' => '50148',
            'country' => 'ID',
        ],

        'working_hours' => [
            'summary' => 'Senin–Jumat 08.00–17.00 WIB, Sabtu–Minggu Tutup',
            'weekdays' => 'Senin – Jumat: 08.00 – 17.00 WIB',
            'weekend' => 'Sabtu – Minggu: Tutup',
        ],

        // SEO Default & Schema.org
        'seo' => [
            'site_url' => 'https://semarangmakmur.co.id',
            'default_title' => 'PT SEMARANG MAKMUR — Pabrik Seng Plat, Gelombang & Gulungan di Semarang',
            'default_description' => 'PT SEMARANG MAKMUR adalah pabrik seng Semarang yang melayani sejak 1971. Menyediakan seng plat, seng gelombang Semarang, dan seng gulungan langsung dari pabrik untuk toko bangunan, kontraktor, dan distributor.',
            'keywords' => 'pabrik seng Semarang, seng gelombang Semarang, seng gulungan, seng plat Semarang, supplier seng B2B Jawa Tengah, PT Semarang Makmur',
            // TODO: Ganti dengan foto asli pabrik untuk Open Graph preview media sosial (1200x630px)
            'og_image' => 'https://images.unsplash.com/photo-1697698532602-ccf880036281?auto=format&fit=crop&w=1200&q=80',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 3. HERO & ANGKA STATISTIK (BERANDA)
    |--------------------------------------------------------------------------
    */
    'hero' => [
        'eyebrow' => 'Melayani Sejak 1971 • Pabrik Seng Semarang',
        'headline' => 'Seng Plat, Gelombang & Gulungan Langsung dari Pabrik',
        'subheadline' => 'Pemasok material seng terpercaya di Semarang untuk toko bangunan, kontraktor proyek, dan distributor di seluruh Jawa Tengah maupun luar daerah.',
        // TODO: Ganti dengan foto asli pabrik/gulungan seng PT SEMARANG MAKMUR (resolusi minimal 1920x1080px)
        'image' => 'https://images.unsplash.com/photo-1697698532602-ccf880036281?auto=format&fit=crop&w=1800&q=85',
        'image_alt' => 'Area produksi pabrik seng dengan jajaran gulungan seng baja galvanis siap olah',
    ],

    'stats' => [
        [
            // Dihitung otomatis berdasarkan (tahun berjalan - 1971) oleh App\Support\Site::experienceYears()
            'type' => 'experience_years',
            'suffix' => '+',
            'unit' => 'Tahun',
            'label' => 'Pengalaman Sejak 1971',
            'note' => 'Dedikasi manufaktur material seng di Semarang',
        ],
        [
            // TODO: Ganti '[ISI]' dengan angka kapasitas produksi asli (ubah menjadi integer/angka agar animasi count-up berjalan otomatis, misal 12000)
            'type' => 'static',
            'value' => '[ISI]',
            'suffix' => '',
            'unit' => 'Ton / Tahun [ISI]',
            'label' => 'Kapasitas Produksi',
            'note' => 'TODO: Isi kapasitas produksi aktual pabrik',
        ],
        [
            // TODO: Ganti '[ISI]' dengan jumlah pelanggan / mitra B2B aktif (ubah menjadi integer agar animasi count-up berjalan otomatis)
            'type' => 'static',
            'value' => '[ISI]',
            'suffix' => '',
            'unit' => 'Mitra B2B [ISI]',
            'label' => 'Pelanggan & Toko Mitra',
            'note' => 'TODO: Isi jumlah toko bangunan & kontraktor aktif',
        ],
        [
            'type' => 'static',
            'value' => '3',
            'suffix' => '',
            'unit' => 'Lini Utama',
            'label' => 'Plat, Gelombang & Gulungan',
            'note' => 'Tersedia langsung dari pabrik Jl. Simongan 102',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 4. KEUNGGULAN ("KENAPA MEMILIH KAMI") & ALUR PEMESANAN
    |--------------------------------------------------------------------------
    | TODO: Sesuaikan poin keunggulan dengan kebijakan aktual perusahaan.
    */
    'why_choose_us' => [
        [
            'icon' => 'factory',
            'title' => 'Harga Langsung Pabrik',
            'description' => 'Pembelian langsung dari fasilitas produksi kami di Semarang tanpa perantara panjang, mendukung margin kompetitif bagi toko dan kontraktor.',
            'todo' => 'TODO: Sesuaikan skema harga grosir/kontrak jika ada',
        ],
        [
            'icon' => 'shield',
            'title' => 'Kualitas Terjaga',
            'description' => 'Proses produksi terkontrol dari bahan baku hingga lembaran siap kirim untuk menjaga konsistensi bentuk dan lapisan pelindung.',
            'todo' => 'TODO: Tambahkan detail kontrol kualitas aktual',
        ],
        [
            'icon' => 'warehouse',
            'title' => 'Stok Tersedia',
            'description' => 'Ketersediaan stok rutin untuk ukuran standar membantu menjaga kelancaran jadwal pengadaan proyek maupun pengisian gudang toko bangunan.',
            'todo' => 'TODO: Sesuaikan dengan ketersediaan stok harian/inden',
        ],
        [
            'icon' => 'truck',
            'title' => 'Pengiriman ke Berbagai Kota',
            'description' => 'Melayani pengambilan langsung di pabrik maupun koordinasi pengiriman untuk wilayah Semarang, Jawa Tengah, dan luar kota.',
            'todo' => 'TODO: Sesuaikan daftar kota dan syarat ongkir/minimal muatan',
        ],
        [
            'icon' => 'layers',
            'title' => 'Partai Kecil Maupun Besar',
            'description' => 'Fleksibel melayani kebutuhan proyek konstruksi berskala besar, suplai rutin distributor, hingga pesanan partai kecil toko material.',
            'todo' => 'TODO: Cantumkan minimum order (MOQ) aktual jika diberlakukan',
        ],
        [
            'icon' => 'history',
            'title' => 'Berpengalaman Sejak 1971',
            'description' => 'Lebih dari lima dekade beroperasi di Semarang Barat menjadi fondasi kepercayaan jangka panjang bagi mitra bisnis lintas generasi.',
            'todo' => null,
        ],
    ],

    'order_steps' => [
        [
            'step' => '01',
            'title' => 'Pilih Produk',
            'description' => 'Tentukan jenis seng yang dibutuhkan (Seng Plat, Seng Gelombang, atau Seng Gulungan) beserta perkiraan ukuran dan jumlah.',
        ],
        [
            'step' => '02',
            'title' => 'Minta Penawaran',
            'description' => 'Hubungi tim pemasaran kami melalui WhatsApp, telepon kantor, atau formulir penawaran untuk mendapatkan rincian harga pabrik.',
        ],
        [
            'step' => '03',
            'title' => 'Konfirmasi & Pembayaran',
            'description' => 'Setelah spesifikasi, jumlah pesanan, dan jadwal pengiriman disepakati, lakukan konfirmasi order dan penyelesaian pembayaran.',
        ],
        [
            'step' => '04',
            'title' => 'Pengiriman',
            'description' => 'Pesanan disiapkan di gudang pabrik Jl. Simongan No. 102 untuk dikirim ke lokasi proyek/toko atau diambil oleh armada Anda.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 5. KATALOG PRODUK (KATEGORI & DAFTAR PRODUK)
    |--------------------------------------------------------------------------
    | TODO: Ganti seluruh nilai '[ISI]' pada tabel spesifikasi (ketebalan,
    | lebar, panjang, warna/finishing, standar, berat) dan ganti foto placeholder
    | Unsplash dengan foto produk asli PT SEMARANG MAKMUR.
    */
    'product_categories' => [
        [
            'slug' => 'seng-plat',
            'name' => 'Seng Plat',
            'short_description' => 'Lembaran seng rata serbaguna untuk talang air, dak, pelapis dinding, gerobak, hingga fabrikasi industri.',
        ],
        [
            'slug' => 'seng-gelombang',
            'name' => 'Seng Gelombang',
            'short_description' => 'Lembaran seng berprofil gelombang kokoh untuk atap gudang, pabrik, kanopi, rumah, dan pagar proyek.',
        ],
        [
            'slug' => 'seng-gulungan',
            'name' => 'Seng Gulungan',
            'short_description' => 'Seng berbentuk roll/coil kontinu untuk kebutuhan talang panjang tanpa sambungan, bengkel fabrikasi, dan distributor.',
        ],
    ],

    'products' => [
        [
            'slug' => 'seng-plat',
            'name' => 'Seng Plat',
            'category_slug' => 'seng-plat',
            'category_name' => 'Seng Plat',
            'featured' => true,
            'badge' => 'Produk Utama',
            'summary' => 'Lembaran seng rata (flat sheet) berkualitas pabrik untuk kebutuhan talang, pelapisan, fabrikasi, dan konstruksi umum.',
            'description' => 'Seng Plat produksi PT SEMARANG MAKMUR hadir dalam bentuk lembaran rata yang mudah dibentuk, ditekuk, dan dipotong sesuai kebutuhan aplikasi di lapangan. Cocok sebagai pasokan utama toko bangunan, bengkel konstruksi, maupun proyek bangunan komersial dan industri.',
            // TODO: Ganti foto placeholder Unsplash dengan foto asli produk Seng Plat
            'image' => 'https://images.unsplash.com/photo-1518709414768-a88981a4515d?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Lembaran seng plat galvanis rata untuk kebutuhan fabrikasi dan konstruksi',
            'gallery' => [
                [
                    'url' => 'https://images.unsplash.com/photo-1518709414768-a88981a4515d?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Tampak permukaan lembaran seng plat rata di bengkel kerja',
                ],
                [
                    'url' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Proses pemotongan presisi lembaran plat baja dan seng',
                ],
                [
                    'url' => 'https://images.unsplash.com/photo-1513828583688-c52646db42da?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Aplikasi lembaran logam galvanis pada lingkungan industri',
                ],
            ],
            'uses' => [
                'Pembuatan talang air dan lisplang bangunan',
                'Pelapis dinding, pintu, dan partisi ruang kerja',
                'Bahan fabrikasi ducting, boks panel, dan peralatan bengkel',
                'Penutup celah sambungan atap (flashing / nok)',
                'Kebutuhan plafon dan pelindung konstruksi',
            ],
            'specs' => [
                // TODO: Lengkapi spesifikasi aktual Seng Plat PT SEMARANG MAKMUR
                'Ketebalan' => '[ISI]',
                'Lebar' => '[ISI]',
                'Panjang' => '[ISI]',
                'Warna / Finishing' => '[ISI]',
                'Lapisan Pelindung (Coating)' => '[ISI]',
                'Satuan Penjualan' => '[ISI]',
                'Standar Mutu' => '[ISI]',
            ],
        ],
        [
            'slug' => 'seng-gelombang',
            'name' => 'Seng Gelombang',
            'category_slug' => 'seng-gelombang',
            'category_name' => 'Seng Gelombang',
            'featured' => true,
            'badge' => 'Produk Utama',
            'summary' => 'Lembaran seng berprofil gelombang untuk atap dan dinding bangunan dengan daya alir air hujan optimal dan pemasangan cepat.',
            'description' => 'Seng Gelombang PT SEMARANG MAKMUR dirancang dengan profil lekukan teratur yang memberikan kekakuan struktural lebih baik dibanding lembaran datar. Solusi praktis dan ekonomis untuk penutup atap gudang, pabrik, kandang, pagar pengaman proyek, serta bangunan residensial dan komersial di Semarang dan sekitarnya.',
            // TODO: Ganti foto placeholder Unsplash dengan foto asli produk Seng Gelombang
            'image' => 'https://images.unsplash.com/photo-1602193230480-7840a38eb0c3?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Detail profil lembaran seng gelombang galvanis produksi pabrik seng Semarang',
            'gallery' => [
                [
                    'url' => 'https://images.unsplash.com/photo-1602193230480-7840a38eb0c3?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Pemasangan atap lembaran seng gelombang pada struktur bangunan modern',
                ],
                [
                    'url' => 'https://images.unsplash.com/photo-1746653775617-ac35c15bbb12?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Tekstur dan profil gelombang rapi pada lembaran seng gelombang',
                ],
                [
                    'url' => 'https://images.unsplash.com/photo-1791732779180-be5d131f6aeb?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Aplikasi panel seng gelombang untuk dinding gudang industri',
                ],
            ],
            'uses' => [
                'Atap gudang, pabrik, dan workshop industri',
                'Atap rumah tinggal, kanopi, dan garasi',
                'Dinding partisi dan cladding bangunan proyek',
                'Pagar pengaman keliling area proyek konstruksi',
                'Atap bangunan peternakan, pasar, dan fasilitas umum',
            ],
            'specs' => [
                // TODO: Lengkapi spesifikasi aktual Seng Gelombang PT SEMARANG MAKMUR
                'Ketebalan' => '[ISI]',
                'Lebar Efektif / Total' => '[ISI]',
                'Panjang Lembaran' => '[ISI]',
                'Tipe / Jumlah Gelombang' => '[ISI]',
                'Warna / Finishing' => '[ISI]',
                'Satuan Penjualan' => '[ISI]',
                'Standar Mutu' => '[ISI]',
            ],
        ],
        [
            'slug' => 'seng-gulungan',
            'name' => 'Seng Gulungan',
            'category_slug' => 'seng-gulungan',
            'category_name' => 'Seng Gulungan',
            'featured' => true,
            'badge' => 'Produk Utama',
            'summary' => 'Seng berbentuk gulungan (roll / coil) untuk kebutuhan panjang kontinu, talang minim sambungan, dan pasokan industri.',
            'description' => 'Seng Gulungan (Coil / Roll) PT SEMARANG MAKMUR memberikan keleluasaan panjang pemotongan bagi kontraktor, pengrajin talang, manufaktur lanjutan, serta toko bangunan yang menjual seng secara meteran. Bentuk gulungan juga memudahkan penyimpanan gudang dan efisiensi pengangkutan partai besar.',
            // TODO: Ganti foto placeholder Unsplash dengan foto asli produk Seng Gulungan
            'image' => 'https://images.unsplash.com/photo-1697698532602-ccf880036281?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Jajaran seng gulungan atau steel coil galvanis siap distribusi dari gudang pabrik',
            'gallery' => [
                [
                    'url' => 'https://images.unsplash.com/photo-1697698532602-ccf880036281?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Deretan roll seng gulungan berdiameter seragam untuk suplai B2B',
                ],
                [
                    'url' => 'https://images.unsplash.com/photo-1587293852726-70cdb56c2866?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Stok gulungan dan material bangunan di area gudang pabrik',
                ],
                [
                    'url' => 'https://images.unsplash.com/photo-1581092335397-9583eb92d232?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Proses pengerjaan dan pengolahan logam industri',
                ],
            ],
            'uses' => [
                'Talang jurai dan talang air panjang tanpa banyak sambungan',
                'Penjualan eceran meteran di toko bahan bangunan',
                'Bahan baku industri roll forming dan pemotongan custom',
                'Pelapisan insulasi pipa, cerobong, dan ducting',
                'Kebutuhan penutup dinding dan pagar sementara proyek panjang',
            ],
            'specs' => [
                // TODO: Lengkapi spesifikasi aktual Seng Gulungan PT SEMARANG MAKMUR
                'Ketebalan' => '[ISI]',
                'Lebar Roll' => '[ISI]',
                'Panjang per Roll' => '[ISI]',
                'Berat per Roll / Coil' => '[ISI]',
                'Warna / Finishing' => '[ISI]',
                'Diameter Dalam (ID)' => '[ISI]',
                'Standar Mutu' => '[ISI]',
            ],
        ],
        [
            'slug' => 'seng-plat-talang-dan-fabrikasi',
            'name' => 'Seng Plat Talang & Fabrikasi',
            'category_slug' => 'seng-plat',
            'category_name' => 'Seng Plat',
            'featured' => false,
            'badge' => 'Varian Aplikasi',
            'summary' => 'Varian seng plat khusus aplikasi penekukan talang, flashing atap, serta pengerjaan bengkel lembaran logam.',
            'description' => 'Dirancang untuk memudahkan pengerjaan pemotongan dan pembengkokan di bengkel konstruksi maupun proyek lapangan. Hubungi tim kami untuk menyesuaikan ukuran lembaran yang tersedia di pabrik sesuai kebutuhan pekerjaan Anda.',
            // TODO: Ganti foto placeholder Unsplash dengan foto asli produk
            'image' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Pengerjaan fabrikasi dan pemotongan seng plat untuk talang serta konstruksi',
            'gallery' => [
                [
                    'url' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Proses pemotongan presisi seng plat untuk aplikasi fabrikasi',
                ],
                [
                    'url' => 'https://images.unsplash.com/photo-1518709414768-a88981a4515d?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Lembaran plat logam siap tekuk di area kerja',
                ],
            ],
            'uses' => [
                'Talang air rumah, ruko, dan bangunan gudang',
                'Nok atap, flashing dinding, dan lisplang',
                'Pembuatan gerobak, meja kerja logam, dan kotak penyimpanan',
                'Pelapisan area lembab dan partisi ringan',
            ],
            'specs' => [
                // TODO: Lengkapi spesifikasi aktual atau hapus item varian ini jika hanya menggunakan 3 produk utama
                'Ketebalan' => '[ISI]',
                'Lebar' => '[ISI]',
                'Panjang' => '[ISI]',
                'Warna / Finishing' => '[ISI]',
                'Keterangan Custom' => '[ISI]',
            ],
        ],
        [
            'slug' => 'seng-gelombang-atap-dan-dinding-proyek',
            'name' => 'Seng Gelombang Atap & Dinding Proyek',
            'category_slug' => 'seng-gelombang',
            'category_name' => 'Seng Gelombang',
            'featured' => false,
            'badge' => 'Varian Aplikasi',
            'summary' => 'Pilihan seng gelombang untuk kebutuhan bentang atap pabrik, gudang logistik, dan dinding pagar proyek B2B.',
            'description' => 'Diperuntukkan bagi kontraktor dan pengembang kawasan industri yang membutuhkan suplai seng gelombang seragam dalam volume proyek. Konfirmasikan ketersediaan tipe gelombang, panjang lembaran, dan opsi finishing langsung kepada tim penjualan kami.',
            // TODO: Ganti foto placeholder Unsplash dengan foto asli produk
            'image' => 'https://images.unsplash.com/photo-1746653775617-ac35c15bbb12?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Lembaran seng gelombang berprofil tegas untuk dinding dan atap bangunan proyek',
            'gallery' => [
                [
                    'url' => 'https://images.unsplash.com/photo-1746653775617-ac35c15bbb12?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Profil panel seng gelombang untuk dinding dan penutup bangunan',
                ],
                [
                    'url' => 'https://images.unsplash.com/photo-1602193230480-7840a38eb0c3?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Pemasangan atap seng pada bangunan bentang lebar',
                ],
            ],
            'uses' => [
                'Penutup atap gudang penyimpanan dan pabrik manufaktur',
                'Dinding penutup (cladding) hanggar dan bangunan komersial',
                'Pagar pembatas keliling proyek infrastruktur',
                'Bangunan sementara / direksi keet proyek',
            ],
            'specs' => [
                // TODO: Lengkapi spesifikasi aktual atau hapus item varian ini jika tidak diperlukan
                'Ketebalan' => '[ISI]',
                'Lebar Efektif / Total' => '[ISI]',
                'Panjang' => '[ISI]',
                'Warna / Finishing' => '[ISI]',
                'Minimum Pemesanan Proyek' => '[ISI]',
            ],
        ],
        [
            'slug' => 'seng-gulungan-roll-industri',
            'name' => 'Seng Gulungan Roll Industri & Toko',
            'category_slug' => 'seng-gulungan',
            'category_name' => 'Seng Gulungan',
            'featured' => false,
            'badge' => 'Varian Aplikasi',
            'summary' => 'Pasokan seng gulungan untuk mitra distributor, toko besi/bangunan, serta lini pemotongan lanjutan.',
            'description' => 'Memudahkan toko bangunan menyediakan seng meteran maupun memenuhi kebutuhan bahan baku bengkel dan kontraktor mekanikal. Tersedia koordinasi pengambilan pabrik maupun pengiriman terjadwal.',
            // TODO: Ganti foto placeholder Unsplash dengan foto asli produk
            'image' => 'https://images.unsplash.com/photo-1581092335397-9583eb92d232?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Deretan gulungan seng galvanis siap olah di jalur mesin pabrik',
            'gallery' => [
                [
                    'url' => 'https://images.unsplash.com/photo-1581092335397-9583eb92d232?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Pengolahan material logam di lini mesin industri',
                ],
                [
                    'url' => 'https://images.unsplash.com/photo-1697698532602-ccf880036281?auto=format&fit=crop&w=1200&q=80',
                    'alt' => 'Tumpukan coil seng untuk suplai distributor dan pabrikasi',
                ],
            ],
            'uses' => [
                'Stok seng meteran untuk toko bahan bangunan',
                'Bahan baku mesin roll forming dan slitting',
                'Pekerjaan isolasi termal dan pembungkus pipa industri',
                'Pembuatan talang khusus proyek tanpa sambungan',
            ],
            'specs' => [
                // TODO: Lengkapi spesifikasi aktual
                'Ketebalan' => '[ISI]',
                'Lebar Roll' => '[ISI]',
                'Panjang per Roll' => '[ISI]',
                'Warna / Finishing' => '[ISI]',
                'Berat Kemasan' => '[ISI]',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 6. AREA JANGKAUAN PENGIRIMAN
    |--------------------------------------------------------------------------
    | TODO: Sesuaikan daftar kota/wilayah pengiriman dengan jangkauan riil pabrik.
    */
    'shipping_coverage' => [
        'headline' => 'Jangkauan Pengiriman dari Pabrik Semarang',
        'subtitle' => 'Berlokasi strategis di Semarang Barat untuk mendukung distribusi material seng ke kota-kota utama di Jawa Tengah dan wilayah lainnya.',
        // TODO: Ganti foto armada/logistik placeholder dengan foto armada atau area bongkar muat asli PT SEMARANG MAKMUR
        'image' => 'https://images.unsplash.com/photo-1565793298595-6a879b1d9492?auto=format&fit=crop&w=1200&q=80',
        'image_alt' => 'Ilustrasi armada pengiriman logistik untuk distribusi material bangunan antar kota',
        'hub' => 'Semarang Barat (Jl. Simongan No. 102)',
        'regions' => [
            [
                'zone' => 'Semarang Raya & Sekitarnya',
                'cities' => 'Kota Semarang, Ungaran, Kendal, Demak, Salatiga — [ISI: sesuaikan cakupan lokal]',
                'lead_time' => '[ISI]',
            ],
            [
                'zone' => 'Jawa Tengah & DIY',
                'cities' => '[ISI: misal Kudus, Pati, Solo, Magelang, Pekalongan, Tegal, Yogyakarta]',
                'lead_time' => '[ISI]',
            ],
            [
                'zone' => 'Luar Provinsi / Ekspedisi',
                'cities' => '[ISI: misal Jawa Timur, Jawa Barat, atau koordinasi ekspedisi antar pulau]',
                'lead_time' => '[ISI]',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 7. TENTANG KAMI (PROFIL, SEJARAH, VISI MISI, NILAI, FASILITAS, KUALITAS)
    |--------------------------------------------------------------------------
    */
    'about' => [
        'intro_paragraphs' => [
            'PT SEMARANG MAKMUR adalah perusahaan manufaktur dan penyedia produk seng plat, seng gelombang, serta seng gulungan yang berbasis di Kota Semarang, Jawa Tengah. Berdiri sejak tahun 1971 di Jl. Simongan No. 102, Ngemplak Simongan, Semarang Barat, kami terus berkomitmen menjadi mitra pasokan material bangunan yang andal bagi toko bangunan, kontraktor, distributor, dan proyek konstruksi.',
            // TODO: Tambahkan paragraf profil resmi perusahaan (latar belakang pendirian, perkembangan kapasitas, dan keunggulan utama pabrik)
            '[ISI] Tambahkan uraian singkat perjalanan perusahaan, keunggulan fasilitas pabrik, serta komitmen layanan jangka panjang PT SEMARANG MAKMUR kepada mitra bisnis di Indonesia.',
        ],

        // Timeline sejarah sejak 1971 — TODO: Lengkapi tahun dan pencapaian riil perusahaan
        'timeline' => [
            [
                'year' => '1971',
                'title' => 'Awal Berdirinya PT SEMARANG MAKMUR',
                'description' => 'Memulai kiprah industri pengolahan lembaran seng di Kota Semarang untuk memenuhi kebutuhan bahan bangunan masyarakat dan mitra dagang lokal.',
            ],
            [
                'year' => '[ISI]',
                'title' => 'Pengembangan Lini Produksi [ISI]',
                'description' => 'TODO: Isi tonggak sejarah penambahan mesin roll forming, perluasan area pabrik, atau variasi produk seng gelombang dan gulungan.',
            ],
            [
                'year' => '[ISI]',
                'title' => 'Perluasan Jaringan Distribusi [ISI]',
                'description' => 'TODO: Isi pencapaian perluasan jaringan toko mitra, distributor, atau proyek di Jawa Tengah dan luar daerah.',
            ],
            [
                'year' => 'Kini',
                'title' => 'Modernisasi Layanan B2B Berkelanjutan',
                'description' => 'Terus menjaga konsistensi suplai seng plat, seng gelombang, dan seng gulungan langsung dari pabrik di Jl. Simongan No. 102, Semarang Barat.',
            ],
        ],

        'vision' => '[ISI] Menjadi pabrik seng plat, gelombang, dan gulungan terpercaya di Jawa Tengah dan Indonesia yang mengutamakan konsistensi mutu serta ketepatan layanan bagi seluruh mitra bisnis.',

        'missions' => [
            'Menyediakan produk seng plat, seng gelombang, dan seng gulungan langsung dari pabrik dengan kualitas yang terjaga.',
            'Membangun kemitraan jangka panjang dengan toko bangunan, kontraktor, dan distributor melalui pelayanan yang responsif dan transparan.',
            '[ISI] Tambahkan misi perusahaan terkait pengembangan teknologi produksi, SDM, atau jangkauan distribusi.',
        ],

        'values' => [
            [
                'code' => '01',
                'title' => 'Integritas & Kepercayaan',
                'description' => 'Menjaga kejujuran spesifikasi, transparansi penawaran, dan komitmen kerja sama sejak 1971.',
            ],
            [
                'code' => '02',
                'title' => 'Konsistensi Mutu',
                'description' => 'Mengutamakan kerapian hasil produksi dan pengecekan material sebelum diserahkan kepada pelanggan.',
            ],
            [
                'code' => '03',
                'title' => 'Ketepatan Layanan',
                'description' => 'Bekerja sigap mendukung kelancaran stok toko bangunan dan tenggat waktu pengerjaan proyek konstruksi.',
            ],
            [
                'code' => '04',
                'title' => 'Kemitraan Jangka Panjang',
                'description' => 'Tumbuh bersama pelanggan lintas generasi melalui komunikasi yang mudah dan solusi material yang tepat guna.',
            ],
        ],

        // Galeri Fasilitas Pabrik & Proses Produksi
        // TODO: Ganti seluruh foto Unsplash dengan dokumentasi asli pabrik, mesin, dan gudang PT SEMARANG MAKMUR
        'facilities' => [
            [
                'title' => 'Area Penyimpanan Coil Bahan Baku',
                'caption' => 'Penyimpanan gulungan bahan baku secara tertata untuk menjaga kelancaran proses produksi harian. (TODO: Ganti foto asli pabrik)',
                'image' => 'https://images.unsplash.com/photo-1697698532602-ccf880036281?auto=format&fit=crop&w=1200&q=80',
                'alt' => 'Deretan gulungan bahan baku seng baja di dalam area pabrik',
            ],
            [
                'title' => 'Lini Mesin Roll Forming & Pemotongan',
                'caption' => 'Proses pembentukan profil gelombang dan pemotongan lembaran dengan presisi ukuran. (TODO: Ganti foto mesin asli)',
                'image' => 'https://images.unsplash.com/photo-1581092335397-9583eb92d232?auto=format&fit=crop&w=1200&q=80',
                'alt' => 'Jalur mesin industri untuk pembentukan dan pemotongan lembaran seng',
            ],
            [
                'title' => 'Pengendalian Proses & Inspeksi',
                'caption' => 'Pemeriksaan visual dan dimensi pada lembaran plat maupun gelombang sebelum pengemasan. (TODO: Ganti foto QC asli)',
                'image' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=80',
                'alt' => 'Proses pengerjaan dan pengecekan lembaran logam secara presisi',
            ],
            [
                'title' => 'Gudang Stok & Area Muat Barang',
                'caption' => 'Penataan stok siap kirim untuk mendukung pengambilan langsung maupun distribusi antar kota. (TODO: Ganti foto gudang asli)',
                'image' => 'https://images.unsplash.com/photo-1587293852726-70cdb56c2866?auto=format&fit=crop&w=1200&q=80',
                'alt' => 'Area gudang penyimpanan stok material bangunan yang rapi dan terlindung',
            ],
        ],

        // Standar Kualitas & Sertifikasi — JANGAN mengarang nomor sertifikat!
        'quality_standards' => [
            [
                'label' => 'Standar Produk / SNI',
                'value' => '[ISI]',
                'description' => 'TODO: Cantumkan nomor sertifikasi SNI atau standar produk resmi apabila berlaku pada lini produk pabrik.',
            ],
            [
                'label' => 'Sistem Manajemen Mutu',
                'value' => '[ISI]',
                'description' => 'TODO: Cantumkan sertifikasi ISO atau sistem pengendalian mutu internal yang diterapkan perusahaan.',
            ],
            [
                'label' => 'Kontrol Ketebalan & Dimensi',
                'value' => '[ISI]',
                'description' => 'TODO: Jelaskan prosedur pengecekan ketebalan, panjang, dan kualitas lapisan seng sebelum pengiriman.',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 8. LAYANAN (HALAMAN /layanan)
    |--------------------------------------------------------------------------
    | TODO: Sesuaikan setiap layanan dengan layanan operasional aktual pabrik.
    */
    'services' => [
        [
            'number' => '01',
            'title' => 'Penjualan Partai Besar & Eceran',
            'badge' => 'Grosir • Distributor • Toko',
            'description' => 'Melayani pengadaan skala besar untuk distributor, kontraktor proyek gudang/pabrik, serta pembelian rutin maupun eceran untuk toko bahan bangunan.',
            'highlights' => [
                'Harga kompetitif langsung dari pabrik di Semarang',
                'Dukungan pengadaan proyek bertahap sesuai jadwal kerja',
                'Minimum order (MOQ) & syarat transaksi: [ISI]',
            ],
            // TODO: Ganti foto placeholder Unsplash dengan dokumentasi asli
            'image' => 'https://images.unsplash.com/photo-1587293852726-70cdb56c2866?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Stok material bangunan siap pasok untuk penjualan partai besar dan eceran',
            'todo' => 'TODO: Sesuaikan syarat pembelian partai besar & eceran aktual',
        ],
        [
            'number' => '02',
            'title' => 'Pemotongan Sesuai Ukuran (Custom Cutting)',
            'badge' => 'Shearing • Slitting • Custom Length',
            'description' => 'Membantu menyiapkan lembaran seng plat, seng gelombang, atau gulungan dengan panjang potong sesuai spesifikasi proyek untuk meminimalkan sisa bahan di lapangan.',
            'highlights' => [
                'Mengurangi waktu pengerjaan dan potongan terbuang di lokasi proyek',
                'Rentang ukuran potong yang dilayani: [ISI]',
                'Estimasi waktu pengerjaan pesanan khusus: [ISI]',
            ],
            // TODO: Ganti foto placeholder Unsplash dengan foto mesin potong pabrik asli
            'image' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Layanan pemotongan lembaran baja dan seng sesuai kebutuhan ukuran proyek',
            'todo' => 'TODO: Konfirmasi apakah layanan potong custom tersedia dan batas ukurannya',
        ],
        [
            'number' => '03',
            'title' => 'Pengiriman & Pengambilan di Pabrik',
            'badge' => 'Semarang • Jawa Tengah • Ekspedisi',
            'description' => 'Koordinasi pengiriman pesanan ke toko bangunan dan lokasi proyek di Semarang serta luar kota, atau layanan muat langsung untuk armada milik pelanggan di pabrik Jl. Simongan No. 102.',
            'highlights' => [
                'Akses muat di lokasi pabrik Semarang Barat (Senin–Jumat 08.00–17.00 WIB)',
                'Koordinasi pengiriman armada pabrik / ekspedisi rekanan: [ISI]',
                'Ketentuan ongkos kirim & kapasitas muatan: [ISI]',
            ],
            // TODO: Ganti foto placeholder Unsplash dengan foto pengiriman asli
            'image' => 'https://images.unsplash.com/photo-1565793298595-6a879b1d9492?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Armada truk logistik siap mendistribusikan pesanan material seng',
            'todo' => 'TODO: Sesuaikan ketentuan armada pengiriman dan wilayah layanan',
        ],
        [
            'number' => '04',
            'title' => 'Konsultasi Kebutuhan Material',
            'badge' => 'Dukungan Teknis B2B',
            'description' => 'Tim kami siap membantu Anda memilih jenis seng (plat, gelombang, atau gulungan) dan memperkirakan jumlah kebutuhan lembaran sesuai fungsi bangunan serta anggaran proyek.',
            'highlights' => [
                'Rekomendasi jenis profil untuk atap, dinding, pagar, atau talang',
                'Bantuan estimasi kebutuhan lembaran berdasarkan luas bidang',
                'Respon cepat melalui WhatsApp atau telepon kantor pada jam operasional',
            ],
            // TODO: Ganti foto placeholder Unsplash dengan foto tim konsultasi / operasional asli
            'image' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Konsultasi teknis gambar kerja dan perhitungan kebutuhan material konstruksi',
            'todo' => 'TODO: Sesuaikan ruang lingkup konsultasi teknis yang ditawarkan',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 9. TESTIMONI (PLACEHOLDER — JANGAN MENGARANG NAMA KLIEN) & FAQ
    |--------------------------------------------------------------------------
    */
    'testimonials' => [
        [
            // TODO: Ganti dengan kutipan testimoni asli dan nama/perusahaan klien yang telah memberi izin publikasi
            'quote' => '[ISI] Tempatkan testimoni asli dari mitra toko bangunan mengenai konsistensi kualitas barang, ketersediaan stok, dan kemudahan pemesanan di PT SEMARANG MAKMUR.',
            'author' => '[ISI: Nama Pemilik / PIC]',
            'company' => '[ISI: Nama Toko Bangunan]',
            'city' => '[ISI: Kota]',
        ],
        [
            // TODO: Ganti dengan testimoni asli kontraktor proyek
            'quote' => '[ISI] Tempatkan testimoni asli dari kontraktor proyek terkait ketepatan pengiriman, harga langsung pabrik, serta kecocokan spesifikasi seng untuk proyek gudang/bangunan.',
            'author' => '[ISI: Nama PIC Proyek]',
            'company' => '[ISI: Nama Kontraktor / Perusahaan]',
            'city' => '[ISI: Kota]',
        ],
        [
            // TODO: Ganti dengan testimoni asli distributor
            'quote' => '[ISI] Tempatkan testimoni asli dari mitra distributor yang telah bekerja sama jangka panjang untuk pengadaan seng plat, seng gelombang, dan seng gulungan.',
            'author' => '[ISI: Nama Mitra]',
            'company' => '[ISI: Nama Distributor]',
            'city' => '[ISI: Kota]',
        ],
    ],

    'faqs' => [
        [
            'question' => 'Apakah PT SEMARANG MAKMUR melayani pembelian selain skala proyek besar?',
            'answer' => 'Ya, kami melayani kebutuhan distributor, kontraktor proyek, maupun toko bangunan untuk partai besar maupun kecil. Silakan hubungi tim kami untuk memastikan ketentuan minimum pemesanan [ISI] sesuai jenis produk yang dibutuhkan.',
        ],
        [
            'question' => 'Bagaimana cara mendapatkan daftar harga terbaru seng plat, gelombang, dan gulungan?',
            'answer' => 'Karena harga material logam mengikuti pergerakan pasar bahan baku dan volume pemesanan, silakan minta penawaran langsung melalui tombol WhatsApp, formulir di halaman Kontak, atau telepon kantor di +62 24 7604285 pada jam kerja.',
        ],
        [
            'question' => 'Apakah pesanan bisa diambil langsung di pabrik Semarang?',
            'answer' => 'Bisa. Setelah pesanan terkonfirmasi, pengambilan barang dapat dilakukan di lokasi pabrik kami di Jl. Simongan No. 102, Ngemplak Simongan, Semarang Barat pada hari Senin–Jumat pukul 08.00–17.00 WIB.',
        ],
        [
            'question' => 'Apakah tersedia layanan pemotongan ukuran khusus (custom)?',
            'answer' => 'Untuk permintaan ukuran atau panjang khusus, silakan konsultasikan spesifikasi yang dibutuhkan kepada tim penjualan kami terlebih dahulu agar kami dapat mengonfirmasi ketersediaan produksi dan estimasi waktu pengerjaan [ISI].',
        ],
        [
            'question' => 'Ke wilayah mana saja pengiriman produk dapat dilakukan?',
            'answer' => 'Kami melayani wilayah Semarang dan Jawa Tengah, serta koordinasi pengiriman keluar daerah melalui armada atau ekspedisi rekanan. Detail cakupan kota dan biaya pengiriman dapat dikonfirmasi saat permintaan penawaran [ISI].',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 10. ARTIKEL / BLOG EDUKASI B2B (ARRAY STATIS)
    |--------------------------------------------------------------------------
    */
    'articles' => [
        [
            'slug' => 'cara-memilih-ketebalan-seng-atap',
            'title' => 'Cara Memilih Ketebalan Seng Atap yang Tepat untuk Bangunan & Proyek',
            'category' => 'Panduan Teknis',
            'published_at' => 'Panduan Material',
            'read_time' => '5 menit baca',
            'excerpt' => 'Memilih ketebalan seng atap tidak bisa sembarangan. Kenali faktor bentang rangka, kondisi angin, fungsi bangunan, dan efisiensi biaya sebelum memesan material.',
            'meta_description' => 'Panduan praktis memilih ketebalan seng atap untuk rumah, gudang, dan proyek konstruksi agar kuat, efisien, dan tahan lama.',
            // TODO: Ganti foto artikel placeholder dengan dokumentasi lapangan/produk asli
            'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Tim proyek konstruksi merencanakan spesifikasi struktur dan atap bangunan',
            'related_product_slug' => 'seng-gelombang',
            'sections' => [
                [
                    'heading' => 'Mengapa Ketebalan Seng Sangat Menentukan Umur Atap?',
                    'paragraphs' => [
                        'Dalam pengadaan material atap untuk proyek konstruksi maupun stok toko bangunan, ketebalan lembaran seng adalah salah satu faktor utama yang menentukan kekakuan struktur, ketahanan terhadap beban angin, serta usia pakai bangunan.',
                        'Lembaran yang terlalu tipis untuk bentang rangka yang lebar berisiko melendut, mudah penyok saat proses pemasangan atau perawatan, dan lebih rentan mengalami kebocoran di titik sekrup. Sebaliknya, memilih ketebalan yang jauh melebihi kebutuhan struktur dapat membuat anggaran proyek menjadi kurang efisien.',
                    ],
                ],
                [
                    'heading' => '4 Faktor Utama dalam Menentukan Ketebalan Seng Atap',
                    'paragraphs' => [
                        'Sebelum menetapkan spesifikasi pembelian ke pabrik, pertimbangkan empat hal mendasar berikut ini:',
                    ],
                    'bullets' => [
                        'Fungsi dan skala bangunan: Atap gudang industri, pabrik, atau hanggar bentang lebar umumnya membutuhkan ketebalan lebih tinggi dibandingkan kanopi ringan atau bangunan sementara.',
                        'Jarak antar reng / gording (purlin spacing): Semakin lebar jarak tumpuan rangka atap, semakin tinggi pula kebutuhan kekakuan lembaran agar tidak melendut.',
                        'Kondisi lingkungan dan cuaca: Wilayah pesisir seperti sebagian kawasan utara Semarang, area berangin kencang, atau lingkungan industri membutuhkan perhatian ekstra pada ketebalan sekaligus kualitas lapisan anti-karat.',
                        'Intensitas perawatan di atas atap: Bila atap perlu sering dilalui teknisi untuk pengecekan talang atau instalasi utilitas, pilih lembaran dengan daya tumpu lebih kokoh.',
                    ],
                ],
                [
                    'heading' => 'Tips Praktis Sebelum Memesan ke Pabrik Seng',
                    'paragraphs' => [
                        'Pastikan Anda selalu menyelaraskan spesifikasi ketebalan dengan gambar kerja atau saran tukang/konsultan struktur. Tanyakan pula toleransi ketebalan serta kesesuaian profil gelombang terhadap kemiringan atap yang direncanakan.',
                        'Jika Anda masih mempertimbangkan pilihan ketebalan yang paling tepat untuk proyek atau kebutuhan stok toko bangunan di Semarang dan sekitarnya, tim PT SEMARANG MAKMUR siap membantu memberikan informasi ketersediaan produk langsung dari pabrik.',
                    ],
                ],
            ],
        ],
        [
            'slug' => 'perbedaan-seng-plat-dan-gelombang',
            'title' => 'Perbedaan Seng Plat dan Seng Gelombang: Fungsi, Keunggulan, dan Penggunaannya',
            'category' => 'Edukasi Produk',
            'published_at' => 'Panduan Material',
            'read_time' => '4 menit baca',
            'excerpt' => 'Sama-sama berbahan dasar lembaran seng, namun seng plat dan seng gelombang memiliki fungsi struktural berbeda. Pahami perbedaannya agar tepat guna di lapangan.',
            'meta_description' => 'Pelajari perbedaan seng plat dan seng gelombang dari bentuk profil, kekuatan struktural, hingga rekomendasi penggunaan pada proyek bangunan.',
            // TODO: Ganti foto artikel placeholder dengan perbandingan foto produk asli
            'image' => 'https://images.unsplash.com/photo-1746653775617-ac35c15bbb12?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Detail lembaran seng berprofil gelombang untuk perbandingan dengan seng plat datar',
            'related_product_slug' => 'seng-plat',
            'sections' => [
                [
                    'heading' => 'Perbedaan Bentuk dan Karakteristik Struktural',
                    'paragraphs' => [
                        'Perbedaan paling mendasar antara seng plat dan seng gelombang terletak pada bentuk permukaannya. Seng plat memiliki permukaan rata (datar) sehingga sangat fleksibel untuk dipotong, ditekuk, dan dibentuk sesuai kebutuhan detail bangunan.',
                        'Sementara itu, seng gelombang dibentuk melalui proses roll forming hingga menghasilkan lekukan berulang. Profil gelombang ini berfungsi meningkatkan momen inersia atau kekakuan lembaran sehingga mampu menopang bentang antar rangka serta mengalirkan air hujan dengan cepat ke satu arah.',
                    ],
                ],
                [
                    'heading' => 'Kapan Sebaiknya Menggunakan Seng Plat?',
                    'paragraphs' => [
                        'Seng plat menjadi pilihan utama ketika pekerjaan menuntut pembentukan sudut atau penutupan bidang yang rapi dan rapat, antara lain:',
                    ],
                    'bullets' => [
                        'Pembuatan talang air, talang jurai, serta flashing pertemuan dinding dan atap.',
                        'Pelapisan daun pintu, meja kerja bengkel, gerobak, dan boks utilitas.',
                        'Pekerjaan ducting, partisi ruang kerja, serta fabrikasi komponen logam ringan.',
                    ],
                ],
                [
                    'heading' => 'Kapan Sebaiknya Menggunakan Seng Gelombang?',
                    'paragraphs' => [
                        'Sebaliknya, seng gelombang paling ideal untuk bidang penutup luas yang membutuhkan kekuatan bentang dan pemasangan efisien:',
                    ],
                    'bullets' => [
                        'Atap pabrik, gudang penyimpanan, rumah tinggal, garasi, dan kanopi.',
                        'Dinding penutup (cladding) bangunan industri dan fasilitas komersial.',
                        'Pagar pembatas keliling area proyek konstruksi yang perlu cepat dipasang.',
                    ],
                ],
                [
                    'heading' => 'Saling Melengkapi dalam Satu Proyek Bangunan',
                    'paragraphs' => [
                        'Pada praktiknya, hampir setiap proyek atap membutuhkan kedua jenis material ini secara bersamaan: seng gelombang sebagai penutup bidang utama atap, serta seng plat atau seng gulungan untuk nok, lisplang, dan talang airnya. Memesan seluruh kebutuhan tersebut dari satu pabrik membantu memastikan keseragaman suplai serta efisiensi pengiriman.',
                    ],
                ],
            ],
        ],
        [
            'slug' => 'tips-perawatan-atap-seng',
            'title' => 'Tips Perawatan Atap Seng Agar Awet, Bebas Karat, dan Tahan Cuaca',
            'category' => 'Perawatan & Pemasangan',
            'published_at' => 'Panduan Material',
            'read_time' => '5 menit baca',
            'excerpt' => 'Perawatan berkala sederhana mampu memperpanjang umur pakai atap seng secara signifikan. Simak langkah praktis menjaga atap tetap bersih dan bebas bocor.',
            'meta_description' => 'Langkah praktis merawat atap seng gelombang agar terhindar dari korosi, kebocoran sambungan, dan kerusakan akibat cuaca ekstrem.',
            // TODO: Ganti foto artikel placeholder dengan foto asli
            'image' => 'https://images.unsplash.com/photo-1602193230480-7840a38eb0c3?auto=format&fit=crop&w=1200&q=80',
            'image_alt' => 'Permukaan atap lembaran seng logam yang terawat rapi di bawah cuaca terbuka',
            'related_product_slug' => 'seng-gelombang',
            'sections' => [
                [
                    'heading' => 'Perawatan Dimulai Sejak Tahap Penyimpanan dan Pemasangan',
                    'paragraphs' => [
                        'Usia pakai atap seng tidak hanya bergantung pada kualitas material, tetapi juga cara penyimpanan sebelum pemasangan dan ketepatan teknik instalasi. Tumpukan seng yang dibiarkan tergenang air dalam kondisi rapat di lokasi proyek dapat memicu bercak oksidasi dini (white rust).',
                        'Simpan lembaran seng di tempat teduh, kering, dan beri ganjalan agar sirkulasi udara berjalan baik. Saat pemasangan, selalu bersihkan serbuk gram besi sisa pemboran sekrup dari permukaan atap karena serbuk tersebut cepat berkarat jika terkena embun atau hujan.',
                    ],
                ],
                [
                    'heading' => 'Langkah Perawatan Berkala yang Dianjurkan',
                    'paragraphs' => [
                        'Untuk bangunan gudang, pabrik, maupun hunian, lakukan pemeriksaan rutin minimal dua kali setahun — idealnya menjelang dan seusai musim hujan:',
                    ],
                    'bullets' => [
                        'Bersihkan daun kering, lumut, dan endapan kotoran terutama pada lembah gelombang dan talang air agar air tidak menggenang.',
                        'Periksa kondisi sekrup pengikat dan ring karet (seal washer); segera ganti ring yang getas atau sekrup yang longgar untuk mencegah rembesan.',
                        'Cek area tumpang tindih (overlap) antar lembaran dan pertemuan nok/flashing setelah terjadi hujan deras atau angin kencang.',
                        'Bila muncul goresan kecil pada permukaan, bersihkan area tersebut lalu aplikasikan pelapis pelindung anti-karat yang sesuai agar korosi tidak meluas.',
                    ],
                ],
                [
                    'heading' => 'Gunakan Akses Pijakan yang Aman Saat Pengecekan',
                    'paragraphs' => [
                        'Saat menaiki atap untuk pembersihan, selalu injak tepat pada jalur gording/rangka pendukung dan gunakan alas kaki bersol karet yang tidak menggores lapisan pelindung permukaan. Dengan pemasangan rapi serta perawatan ringan yang konsisten, atap seng dapat melindungi bangunan dengan andal selama bertahun-tahun.',
                    ],
                ],
            ],
        ],
    ],

];
