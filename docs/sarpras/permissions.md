# Sarpras — Step 1.5: menu dan permission

## Integrasi

- `application/config/sarpras.php`: daftar permission, role, level staf dan menu.
- `application/libraries/Sarpras_access.php`: pembacaan otoritas DB dan guard.
- `application/controllers/sarpras/Module.php`: gerbang halaman menu.
- `application/views/sarpras/partials/sidebar.php`: menu dalam sidebar existing.
- `application/views/sarpras/partials/role_options.php`: checkbox role pada form
  tambah/edit akun GTK existing.
- `application/views/sarpras/module.php`: halaman persiapan, tanpa data dashboard
  atau CRUD dummy.

File existing yang berubah: `application/config/routes.php`,
`application/views/head.php`, `application/controllers/User.php`,
`application/models/User_model.php`, dan `application/views/list_pengguna_guru.php`.
Autoload, autentikasi, konfigurasi CSRF global, dan framework tidak berubah.

## Matriks akses

| Permission | Administrator / SUPERADMIN | Admin Sarpras | Petugas Sarpras | Viewer Sarpras |
| --- | --- | --- | --- | --- |
| `view` | Ya | Ya | Ya | Ya |
| `manage_master` | Ya | Ya | Tidak | Tidak |
| `create_asset` | Ya | Ya | Ya | Tidak |
| `update_asset` | Ya | Ya | Tidak | Tidak |
| `update_condition` | Ya | Ya | Ya | Tidak |
| `move_asset` | Ya | Ya | Tidak | Tidak |
| `manage_roles` | Ya | Tidak | Tidak | Tidak |

SUPERADMIN dipetakan ke `users.level = administrator` existing. Tiga role tambahan
disimpan sebagai `admin_sarpras`, `petugas_sarpras`, dan `viewer_sarpras` di
`tbl_role_akses`. Tidak dibuat akun, role login, atau tabel permission baru.
Penetapan role adalah administrasi akun global, tetap milik administrator.
Admin Sarpras mengelola data modul, bukan memberikan privilege global.

Pengguna harus memiliki akun aktif dan level staf yang dikenali: administrator,
guru (termasuk akun TU pada struktur existing), atau operator. Guru/operator biasa
memerlukan assignment role Sarpras. Role Sarpras pada akun siswa/orangtua/kantin
tidak membuka akses. Role tidak dikenal tidak memberikan permission.
Jika beberapa role Sarpras dipilih, permission digabungkan; viewer tidak membatasi
role admin/petugas yang juga diberikan. Permission tidak dikenal ditolak, termasuk
untuk administrator.

## Sumber otoritas

Session existing dipakai untuk `user_id`. Guard membaca `users.id`, username,
nama, level dan aktif dari DB, lalu role dari `tbl_role_akses` menggunakan username
DB terkini. Guard tidak mempercayai `level`, `roles` atau username lama di session
untuk menentukan izin Sarpras. Password tidak dipilih.

Hasil hanya dicache selama satu request pada instance library. Request berikutnya
membaca DB lagi, sehingga role yang dicabut atau akun yang dinonaktifkan langsung
ditolak tanpa menunggu login ulang. Perubahan NIP/username tidak mengganti ID
pelaku. `refresh()` tersedia jika caller perlu membaca ulang dalam request yang
sama. Ini tidak mengubah session atau aturan menu modul lain.

`can($permission)` dipakai untuk tampilan. Backend harus menggunakan guard juga:

```php
$this->load->library('Sarpras_access');
if (!$this->sarpras_access->require_permission('manage_master')) {
    return;
}
```

Status backend: 401 untuk session/akun tidak ditemukan, 403 untuk izin/akun
nonaktif, 503 jika pembacaan otoritas DB gagal. Guest HTML diarahkan ke login
existing `auth`; AJAX menerima JSON dengan status yang sesuai. Guard menolak
akses saat storage gagal dan mengembalikan pengaturan debug DB semula.

## Menu dan route

| URL | Submenu |
| --- | --- |
| `/sarpras`, `/sarpras/dashboard` | Dashboard Sarpras |
| `/sarpras/area` | Master Area |
| `/sarpras/gedung` | Master Gedung |
| `/sarpras/lantai` | Master Lantai |
| `/sarpras/ruangan` | Master Ruangan |
| `/sarpras/kategori_barang` | Kategori Barang |
| `/sarpras/barang` | Master Barang |
| `/sarpras/inventaris` | Data Inventaris |

Semua route saat ini menuju `sarpras/Module::index($section)` dan memerlukan
permission `view`. Akses langsung lewat URL controller juga memerlukan guard.
Halaman hanya menerima GET, menolak section yang tidak dikenal, dan memakai
template `head`, `components/header`, dan `footer` existing. Menu tersembunyi
jika tidak memiliki akses; sidebar membuka bagian Sarpras dan menandai link aktif.

Sidebar existing mengambil menu modul lain dari `tbl_menu`/`tbl_submenu`.
Partial Sarpras dipanggil dari sidebar aktif tersebut, sebelum aksi akun, dan
tetap memakai guard DB. Tidak diperlukan seed menu agar Sarpras terlihat.

CRUD Area dilanjutkan pada Step 1.6. Route area nanti diarahkan ke controller
Area; tujuh halaman lainnya tetap halaman persiapan sampai sub-step masing-masing.
Tidak ada statistik contoh, denah, QR atau fitur tahap lanjutan.

## Menetapkan role

1. Login menggunakan administrator existing yang aktif.
2. Buka **Admin System → Kelola Akun Guru** (`/user/guru`).
3. Pada tambah/edit akun GTK, pilih Admin Sarpras, Petugas Sarpras, atau Viewer
   Sarpras pada bagian Sarana Prasarana. Pilihan existing tetap tersedia.
4. Simpan. Pengguna memperoleh menu/izin pada request berikutnya.
5. Untuk mencabut akses, hilangkan seluruh checkbox role Sarpras dan simpan.

Form tetap memakai endpoint existing `user/simpan_guru` dan `user/update_guru`.
Keduanya sekarang memerlukan administrator aktif berdasarkan DB, POST, dan
`sarpras_form_token` dari session. Token acak 32 byte disimpan di session dan
diperiksa dengan `hash_equals`. Token stabil dalam session agar beberapa tab dapat
digunakan. Logout existing menghapus session beserta token.

Form lama yang sudah terbuka sebelum perubahan perlu dimuat ulang; request tanpa
token ditolak 403. Request GET ditolak 405. Role payload harus berupa array berisi
role yang dikenali; duplikat dinormalisasi dan payload invalid ditolak 400. Token
valid tidak memberikan izin jika penggunanya bukan administrator aktif.

Form akun lengkap menerima opsi Sarpras dan token dari `User::guru()`. Pilihan
Sarpras ditampilkan pada kedua modal; modal dapat digulir saat daftar role panjang.
Role dinamis dari `tbl_hakakases` tetap tersedia dan diterima oleh validator dengan
pemetaan yang sama seperti form (guru → guru_umum, BP/BK → bk, Kepala Sekolah →
kepsek). Jika role Sarpras juga tercantum dalam master hak akses, checkbox tidak
digandakan. Master hak akses dibaca tanpa penambahan data pada database utama.

Saat edit, akun target dikunci melalui `User_model::lock_user_by_username()`
dalam transaksi; target yang tidak ditemukan ditolak 404 tanpa membuat orphan
role. Update akun, assignment role, dan audit Sarpras berada dalam transaksi yang
sama. Perubahan role Sarpras dicatat melalui `Activity_log_model` ke
`tbl_activity_logs` dengan action `SARPRAS_ROLE_UPDATED`, pelaku DB, target
username, dan role sebelum/sesudah. Jika penulisan audit gagal, assignment juga
dibatalkan. Perubahan yang tidak mengubah role Sarpras tidak membuat audit duplikat.

Kompatibilitas pada dua endpoint ini juga diperbaiki berdasarkan skema aktif:

- `aktif` ditulis sebagai string `'0'` / `'1'`. Angka `1` pada
  ENUM('0','1') merupakan indeks dan dapat menghasilkan `'0'`.
- `admin` dan role Sarpras tetap disimpan sebagai role tambahan, dengan level
  utama `guru`; `admin` tidak termasuk ENUM `users.level` aktif. Pilihan
  `administrator` tetap menghasilkan level administrator.
- Pesan berhasil/gagal menggunakan hasil `trans_complete()`, sehingga transaksi
  rollback tidak dilaporkan berhasil.

## Database dan batas langkah ini

Tidak ada DDL, migration, akun atau assignment role yang diterapkan pada database
SASTI selama pengerjaan Step 1.5. Assignment dilakukan pengguna melalui form.
Menu/guard hanya membutuhkan tabel existing `users` dan `tbl_role_akses`; form
role memerlukan tabel audit `tbl_activity_logs` yang telah diperiksa pada Step 1.2
dan master hak akses existing `tbl_hakakases`.
Menu dapat dibuka sebelum migration Sarpras diterapkan. Migration Step 1.3 tetap
diperlukan ketika CRUD/data Sarpras mulai digunakan.

Controller CRUD, endpoint AJAX dan metode tulis berikutnya harus memakai
permission sesuai matriks, POST/token untuk perubahan, serta validasi backend.
Hanya menyembunyikan tombol bukan pengamanan. Step 1.5 tidak mengimplementasikan
operasi aset/master atau pemeriksaan kondisi; ia menyediakan dasar guard dan menu.

## Pengujian

Hasil verifikasi setelah perbaikan form akun: **195 pemeriksaan integrasi lulus** dan syntax check
PHP pada seluruh file PHP yang ditambah/diubah lulus.

```sh
/Applications/XAMPP/xamppfiles/bin/php tests/sarpras/access_test.php
```

Test memakai Loader, model dan adapter Query Builder asli CI3, serta controller
User/Module aktual. Session/input/output dan rendering halaman penuh dibuat sebagai
harness agar login/autoload dan query modul lain tidak dijalankan. Partial sidebar
dan role, serta halaman akun lengkap, dirender melalui Loader asli. Ini pengujian integrasi server/markup,
bukan uji browser penuh.

Database lokal acak `test_sarpras_access_*` hanya berisi fixture tabel existing
yang berkaitan dengan role; tidak membaca konfigurasi koneksi aplikasi atau
menyalin akun real. Database sementara dibersihkan setelah test. Environment lokal
memakai `SARPRAS_TEST_HOST`, `SARPRAS_TEST_SOCKET`, `SARPRAS_TEST_PORT`,
`SARPRAS_TEST_USER`, dan `SARPRAS_TEST_PASSWORD`, sama dengan pengujian sebelumnya.

Pengujian mencakup matriks seluruh permission, session stale, akun nonaktif,
pencabutan role, username berubah, invalid ID, CSRF, POST-only, payload role,
simpan/cabut role melalui controller existing, kompatibilitas role dinamis,
checkbox pada form tambah/edit lengkap, pilihan tersimpan, status akun aktif,
audit/rollback, rendering menu,
route berizin, 401/403/404/405/503 dan storage failure. Pengujian halaman CRUD dan
browser responsive dilakukan saat halamannya diimplementasikan.
