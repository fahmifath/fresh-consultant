# Fresh Consultant: Custom WordPress Theme

Custom WordPress theme yang mereproduksi tiga halaman desain referensi (daftar program pelatihan, detail pelatihan, dan pendaftaran tiga langkah) menjadi website yang berfungsi, responsif, dan dapat diaktifkan dari WordPress Dashboard. Proyek ini dikerjakan sebagai technical assessment posisi Website Developer.

Lingkup saat ini adalah theme. Data pelatihan berasal dari data tiruan dan formulir belum menyimpan ke basis data. Theme sudah menyiapkan titik sambung untuk halaman admin dan basis data (lihat `wordpress-theme/fresh-consultant/inc/integration/README.md`).

## Fitur

- Halaman utama dengan pencarian, filter, pengurutan, dua section (Sertifikasi dan Non Sertifikasi), kartu pelatihan, dan paginasi independen per section.
- Halaman detail dengan tab, accordion modul, daftar persyaratan, fasilitas, metode, tabel jadwal, dan formulir pendaftaran cepat.
- Halaman pendaftaran tiga langkah dengan progres, validasi, penyimpanan draf sementara, dan umpan balik sukses atau gagal.
- Animasi (mendukung `prefers-reduced-motion`) dan layout responsif untuk desktop, tablet, dan mobile.
- Antarmuka repository dan storage sehingga sumber data dan penyimpanan dapat diganti tanpa mengubah template.

## Screenshot

### Halaman Utama (Overall Page)
![Halaman Utama Fresh Consultant](screenshots/utama.png)

### Halaman Detail Pelatihan (Detail Page)
![Halaman Detail Pelatihan Fresh Consultant](screenshots/detail.png)

### Halaman Pendaftaran (Registration Page)
![Halaman Pendaftaran Fresh Consultant](screenshots/form-daftar.png)

## Teknologi

PHP 8.0+, WordPress 6.x, HTML5, CSS3, JavaScript vanilla (ES2018). Tanpa framework, build tool, jQuery, atau plugin. Font Montserrat dan Inter (lisensi OFL) dilayani secara lokal.

## Instalasi

Prasyarat: WordPress 6.x lokal (LocalWP, Docker, XAMPP, atau sejenisnya) dengan PHP 8.0 atau lebih baru.

1. Klon repositori:
   ```bash
   git clone <url-repositori>
   ```
2. Salin atau buat symlink folder theme:
   ```bash
   cp -r wordpress-theme/fresh-consultant /path/ke/wordpress/wp-content/themes/
   ```
3. Disarankan mengaktifkan debugging di `wp-config.php`:
   ```php
   define( 'WP_DEBUG', true );
   define( 'WP_DEBUG_LOG', true );
   ```

## Aktivasi Theme

1. Buka **Appearance > Themes**, pilih **Fresh Consultant**, klik **Activate**.
2. Aktivasi membuat halaman Home dan Registration dan menyetel Home sebagai front page.
3. Bila `/trainings/{slug}/` menampilkan 404, buka **Settings > Permalinks**, pilih **Post name**, lalu simpan.

## Akses Halaman

| Halaman | URL |
|---|---|
| Overall Page | `/` |
| Detail Page | `/trainings/{slug}/` (klik salah satu kartu) |
| Registration Page | `/registration/` |

## Fungsi Formulir

Formulir pendaftaran tiga langkah divalidasi di sisi klien dan server dengan aturan yang sama. Isian disimpan sementara di `sessionStorage` dan dihapus setelah berhasil. Pengiriman memakai `fetch` ke `admin-ajax.php` dengan nonce, honeypot, dan rate limit. Saat ini storage aktif tidak menyimpan data; endpoint tetap mengembalikan respons sukses setelah validasi. Formulir cepat pada halaman detail memakai endpoint yang sama.

Hanya langkah 1 yang terlihat pada desain referensi; struktur langkah 2 dan 3 adalah asumsi kerja.

## Konfigurasi Sumber Data

Pada `wp-config.php` (opsional, nilai bawaan ditunjukkan):

```php
define( 'FRESH_DATA_SOURCE', 'mock' );            // 'mock' atau 'wordpress' (belum diimplementasikan)
define( 'FRESH_REGISTRATION_STORAGE', 'null' );   // 'null' atau 'wordpress' (belum diimplementasikan)
```

Langkah menghubungkan admin dan basis data ada pada `wordpress-theme/fresh-consultant/inc/integration/README.md`.

## Struktur Proyek

```
project-root/
├── wordpress-theme/
│   └── fresh-consultant/
│       ├── style.css, functions.php, index.php, header.php, footer.php, 404.php
│       ├── front-page.php, single-training.php, page-registration.php
│       ├── inc/               # setup, data, registration, routing, helpers, integration
│       ├── template-parts/    # global, components, home, training-detail, registration
│       └── assets/            # css, js, fonts, images
├── screenshots/                 # screenshot hasil tiga halaman
├── README.md
├── .editorconfig
└── .gitignore
```

## Konvensi

Seluruh kode (nama berkas, fungsi, kelas, class CSS, key data, slug) berbahasa Inggris; seluruh teks yang tampil berbahasa Indonesia sesuai desain referensi. Pesan commit berbahasa Indonesia.

## Pengungkapan Penggunaan AI

Penggunaan AI diperbolehkan pada assessment ini. Bagian berikut dipisahkan berdasarkan peran AI; bagian yang belum dijalankan oleh pemilik repositori ditandai untuk diisi setelah verifikasi mandiri selesai.

### 1. Analisis yang dibantu AI

- Analisis visual tiga screenshot: pengukuran dimensi, konversi skala ke viewport 1440 px, sampling warna, dan pembacaan label kecil.
- Pembuatan prototipe HTML sebagai referensi nilai CSS dan animasi.
- Perancangan dokumen perencanaan (kebutuhan, desain, arsitektur, rencana, pengujian, konten, integrasi) dan prompt eksekusi.

### 2. Kode yang dihasilkan AI

Seluruh kode theme pada `wordpress-theme/fresh-consultant/` dihasilkan oleh agen AI **Antigravity** berdasarkan dokumentasi perencanaan proyek:

- Template WordPress utama (`style.css`, `functions.php`, `index.php`, `front-page.php`, `single-training.php`, `page-registration.php`, `header.php`, `footer.php`, `404.php`).
- Modul PHP pada `inc/` (`bootstrap.php`, `config.php`, `setup/`, `routing/`, `data/`, `registration/`, `helpers/`, serta kerangka titik sambung di `inc/integration/`).
- Template parts pada `template-parts/` (`global/`, `components/`, `home/`, `training-detail/`, `registration/`).
- Stylesheet dan skrip JavaScript vanilla pada `assets/css/` (`base.css`, `components.css`, `home.css`, `training-detail.css`, `registration.css`) dan `assets/js/` (`core.js`, `navigation.js`, `form-validation.js`, `form-submit.js`, `training-detail.js`, `registration.js`).
- Aset gambar: logo perusahaan (`logo-dark.png`, `logo-light.png`) di `assets/images/brand/`, foto asli (`hero-home.jpg`, `training-photo.jpg`, `registration-worker.webp`) di `assets/images/photos/`, serta aset SVG placeholder (`assets/images/placeholders/`) dan `screenshot.png`.

### 3. Kode yang ditulis atau diperbaiki sendiri

- Merancang dan menyiapkan struktur keseluruhan kode theme agar siap disambungkan ke basis data serta halaman admin WordPress pada tahap berikutnya (pemisahan *repository* dan *storage*, konfigurasi sumber data, serta kerangka integrasi di `inc/integration/`) tanpa perlu mengubah template tampilan.
- Meriset gambar dari Google untuk mengganti seluruh aset foto placeholder pada hero halaman utama, foto pelatihan (kartu dan detail), serta foto panel pendaftaran, termasuk penyesuaian logo perusahaan.
- Meninjau hasil tampilan secara langsung di browser serta memperbaiki bug layout responsif (mengatasi scroll horizontal dan posisi kontak/email footer pada layar desktop dan mengubah tabel jadwal menjadi kartu bertumpuk di mobile).

### 4. Pengujian dan verifikasi mandiri

- Pemeriksaan aktivasi dan tampilan langsung tiga halaman utama theme pada instalasi WordPress lokal beserta tangkapan layar hasil (`screenshots/utama.png`, `screenshots/detail.png`, `screenshots/form-daftar.png`).
- Pemeriksaan sintaks PHP (`php -l`) pada seluruh 55 berkas PHP dan pemeriksaan sintaks JavaScript (`node --check`) pada seluruh 6 skrip JS.
- Audit keamanan dan konvensi kode (pengecekan `ABSPATH`, escaping output, nonce, honeypot, rate limit, whitelist parameter GET, serta tidak adanya `WP_Query`, `get_post_meta`, atau `$wpdb` di template).
- Pengujian skrip untuk repository data tiruan (120 entri deterministik, slug unik, paginasi 5 halaman per section), validator PHP dan JS, handler AJAX (`200`, `400`, `403`, `422`, `429`), fallback factory konfigurasi, dan stub integrasi (`ReflectionClass` dan `LogicException`).

## Known Limitations

- Admin, penyimpanan basis data, dan email notifikasi belum diimplementasikan (titik sambung tersedia di `inc/integration/`).
- Data pelatihan berupa data tiruan; pencarian dan filter berupa pencocokan sederhana di memori.
- Formulir bertahap membutuhkan JavaScript (tidak ada fallback tanpa JS).
- Struktur langkah 2 dan 3 pendaftaran, isi dropdown Pelatihan, dan opsi filter adalah asumsi.
- Halaman Tentang Kami, Artikel, Aktivitas, dan Kontak tidak termasuk cakupan; tautan menu tersebut serta ikon media sosial di footer masih mengarah ke `#`.
- Pengujian lintas peramban penuh pada seluruh kombinasi desktop/mobile nyata (Firefox, Safari, serta perangkat iOS/Android) belum dijalankan secara menyeluruh.
