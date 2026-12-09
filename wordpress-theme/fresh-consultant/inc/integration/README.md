# Panduan Integrasi Admin dan Basis Data

> **Peringatan:** Berkas di dalam folder `inc/integration/` adalah kerangka titik sambung (*stub*) dan **tidak dimuat** pada konfigurasi bawaan (`FRESH_DATA_SOURCE = 'mock'`, `FRESH_REGISTRATION_STORAGE = 'null'`). Memanggil kelas di folder ini sebelum implementasi diselesaikan akan melempar `LogicException( 'Not implemented' )`.

## 1. Gambaran Titik Sambung

Seluruh template (`front-page.php`, `single-training.php`, `page-registration.php`, dan `template-parts/`) membaca data dan menyimpan formulir hanya melalui antarmuka berikut sehingga pergantian ke basis data WordPress tidak mengubah template.

| Kebutuhan | Titik sambung | Implementasi bawaan | Implementasi WordPress (stub) |
|---|---|---|---|
| Data pelatihan | `Fresh_Training_Repository` | `Fresh_Mock_Training_Repository` | `Fresh_WP_Training_Repository` |
| Penyimpanan pendaftaran | `Fresh_Registration_Storage` | `Fresh_Null_Registration_Storage` | `Fresh_WP_Registration_Storage` |
| Kelola pelatihan di admin | Custom post type & meta box | Tidak aktif | `post-types.php`, `meta-fields.php` |
| Daftar pendaftaran di admin | Menu admin | Tidak aktif | `admin-menu.php` |
| Rute halaman detail | Rewrite sementara | `inc/routing/training-detail-route.php` | Native WordPress (`single-training.php`) |
| Pemilih implementasi | `FRESH_DATA_SOURCE`, `FRESH_REGISTRATION_STORAGE` | `'mock'`, `'null'` | `'wordpress'` |

## 2. Pemetaan Data Pelatihan ke WordPress

Custom post type yang direncanakan: `training` (`public: true`, `has_archive: false`, `rewrite: trainings`, `supports: title, editor, thumbnail`, `show_in_rest: true`). Dengan CPT ini, WordPress memuat `single-training.php` secara otomatis.

| Properti `Fresh_Training` | Penyimpanan WordPress |
|---|---|
| `id` | ID post (`WP_Post::ID`) |
| `slug` | `post_name` |
| `title` | `post_title` |
| `about` | `post_content` |
| `thumbnail_url` | Featured image (`get_the_post_thumbnail_url`) |
| `hero_image_url` | Meta `hero_image_id` (`wp_get_attachment_image_url`) |
| `category` | Taksonomi `training_category` |
| `certification_type` | Taksonomi `training_certification` (`certified`, `non_certified`) |
| `delivery_method` | Meta `delivery_method` (`online`, `offline`, `hybrid`) |
| `location` | Meta `location` |
| `start_date`, `end_date` | Meta `start_date`, `end_date` (`Y-m-d`) |
| `certification_note` | Meta `certification_note` |
| `modules` | Meta `modules` (array grup berisi `title` dan `items`) |
| `requirements`, `facilities`, `training_methods` | Meta array string masing-masing |
| `schedules` | Meta `schedules` (array baris: `date_label`, `venue`, `city`) |

### Pemetaan Kriteria Pencarian ke `WP_Query`

| Kriteria `search()` | Argumen `WP_Query` |
|---|---|
| `q` | `s` |
| `category` | `tax_query` pada `training_category` |
| `certification_type` | `tax_query` pada `training_certification` |
| `delivery_method`, `location` | `meta_query` |
| `sort = 'latest'` | `orderby => 'meta_value'`, `meta_key => 'start_date'`, `order => 'DESC'` |
| `sort = 'title'` | `orderby => 'title'`, `order => 'ASC'` |
| Paginasi | `paged`, `posts_per_page => 12`, total diambil dari `found_posts` |

## 3. Kontrak Endpoint Pendaftaran

### Request

`POST {admin-ajax.php}` dengan `Content-Type: application/x-www-form-urlencoded`:

| Field | Keterangan |
|---|---|
| `action` | `fresh_submit_registration` |
| `nonce` | Nonce dengan action `fresh_registration` |
| `form_type` | `wizard` atau `quick` |
| `training_title` | Opsional pada `wizard`; wajib pada `quick` |
| `participant_count` | Opsional, bilangan bulat positif (hanya `wizard`) |
| `company_name` | Wajib |
| `full_name` | Wajib |
| `email` | Wajib |
| `phone` | Wajib (8–15 digit) |
| `message` | Wajib (maksimal 1000 karakter) |
| `training_slug` | Opsional, prefill dari query parameter `training` |
| `website` | Honeypot; harus kosong |

### Respons JSON

- **Sukses (`HTTP 200`):**
  ```json
  { "success": true, "data": { "message": "Pendaftaran berhasil dikirim", "reference": "REG-XXXXXXXX" } }
  ```
- **Gagal validasi (`HTTP 422`):**
  ```json
  { "success": false, "data": { "errors": { "email": "Format email tidak valid." } } }
  ```
- **Gagal umum / keamanan (`HTTP 400`, `403`, atau `429`):**
  ```json
  { "success": false, "data": { "message": "Pendaftaran gagal dikirim. Silakan coba lagi." } }
  ```

### Antarmuka `Fresh_Registration_Storage`

```php
interface Fresh_Registration_Storage {
	public function save( array $data ): string;
}
```

Opsi implementasi penyimpanan pada `Fresh_WP_Registration_Storage`:
- **Custom post type privat `registration`** (`public: false`, `show_ui: true`) dengan meta per field untuk admin UI bawaan WordPress tanpa migrasi skema tabel.
- **Tabel kustom `{prefix}fresh_registrations`** melalui `dbDelta` bila membutuhkan volume data besar dan ekspor khusus.

## 4. Langkah Menghubungkan

1. Lengkapi registrasi CPT & taksonomi pada `post-types.php` serta meta box pada `meta-fields.php`, lalu kaitkan ke hook `init` dan `add_meta_boxes` / `save_post_training`.
2. Implementasikan metode `Fresh_WP_Training_Repository` di `class-wp-training-repository.php` sesuai pemetaan `WP_Query` pada bagian 2.
3. Definisikan `define( 'FRESH_DATA_SOURCE', 'wordpress' );` di `wp-config.php` (rute mock tidak dimuat lagi dan WordPress memilih `single-training.php` secara native).
4. Implementasikan `Fresh_WP_Registration_Storage::save()` di `class-wp-registration-storage.php` dan kolom admin di `admin-menu.php`, lalu definisikan `define( 'FRESH_REGISTRATION_STORAGE', 'wordpress' );` di `wp-config.php`.
5. Setelah seluruh pengujian integrasi lulus, bersihkan `inc/data/mock/` dan `inc/routing/training-detail-route.php` bila tidak lagi dibutuhkan.

## 5. Catatan Keamanan

- Setiap meta box wajib memeriksa nonce dan `current_user_can( 'edit_post', $post_id )`.
- Halaman admin pendaftaran dibatasi untuk kapabilitas `manage_options`.
- Simpan hanya data hasil sanitasi dan validasi dari `Fresh_Registration_Validator`, bukan nilai mentah dari `$_POST`.
