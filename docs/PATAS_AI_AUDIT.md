# PATASAI - AUDIT FONDASI SASTI

Tanggal audit: **29 Oktober 2026 (Asia/Jakarta)**. Status: **STEP 1 — dokumentasi audit, tanpa implementasi**.

Audit ini membaca source aplikasi, konfigurasi nonrahasia, deklarasi skema, dan query yang tersedia di workspace. Tidak ada fitur, fungsi existing, konfigurasi, migration, data, atau database yang diubah. Tidak ada request ke layanan AI/WhatsApp, login, atau endpoint aplikasi yang dijalankan. Memuat aplikasi untuk audit dihindari karena sejumlah constructor mempunyai efek samping DDL.

**Kesimpulan utama:** struktur MVC CodeIgniter 3 dapat dipakai untuk integrasi bertahap, tetapi permission existing belum merupakan batas keamanan yang cukup untuk AI. PatasAI membutuhkan gerbang autentikasi server, pemeriksaan akses per objek, proyeksi field, dan pembacaan data yang terpisah dari endpoint existing. **AI tidak boleh menerima koneksi database, kredensial, SQL, nama tabel dinamis, atau fungsi eksekusi query bebas.**

**Temuan penting:** repository sudah memiliki `application/controllers/PatasAI.php` dan `application/views/ai_chat.php`. Ini adalah implementasi existing yang ditemukan, bukan hasil STEP 1. Controller tersebut mengambil konteks lintas modul dan mengirimkannya ke layanan eksternal, tanpa guard autentikasi/otorisasi pada controller/metode `ask()`. Tidak ada bagian implementasi itu yang diubah atau diuji melalui jaringan dalam audit ini.

### Metode, tingkat bukti, dan batas audit

- Penelusuran struktur memakai skill `codebase-memory`: daftar proyek, status indeks, skema graph, pencarian simbol, snippet, dan penelusuran caller/callee; dilanjutkan pembacaan source aktual. Generasi graph bertanggal 25 Oktober 2026; pemeriksaan coverage menemukan sejumlah controller/model/config/routing berubah atau belum terlacak, serta SQL/view memiliki cakupan parser parsial/tidak dapat dipakai. Karena itu graph hanya dipakai untuk navigasi, bukan bukti tunggal maupun pembuktian kelengkapan; temuan material memakai source aktual.
- Sumber skema utama: **57 tabel** dalam [`u734553104_sasti25 (7).sql`](<../u734553104_sasti25 (7).sql>), dump 24 April 2026; ditambah SQL terpisah dan `dbforge`/DDL dalam source. Pernyataan `INSERT` berisi data pribadi tidak disalin ke laporan.
- Percobaan koneksi metadata langsung memakai driver MySQLi, tanpa bootstrap aplikasi, tidak berhasil (`2002`). Tidak ada sesi database yang berhasil dibuka; query metadata dan transaksi read-only yang disiapkan tidak sempat berjalan. **Skema, isi assignment role/menu, jumlah data, indeks, dan konfigurasi deployment aktif belum diverifikasi.**
- Label **D** = terlihat dalam DDL dump April; **S** = terlihat dalam deklarasi skema/SQL/source lain; **Q** = hanya dibuktikan oleh pembacaan/penulisan dalam source. Semua label menggambarkan artefak lokal, bukan jaminan tabel ada di database aktif.
- Pada tabel **Q**, `lookup: ...` adalah field pencarian yang dipakai kode, **bukan klaim primary key**. PK/FK fisik tanpa DDL ditulis belum terverifikasi. Relasi `L:` adalah relasi logis dari JOIN/identitas; `F:` adalah `FOREIGN KEY` yang benar-benar dideklarasikan. Indeks biasa `KEY` tidak dianggap FK.
- Klasifikasi data untuk desain integrasi: **Publik** = hanya konten yang memang dipublikasikan; **Internal** = operasional sekolah; **Pribadi** = terkait orang tertentu; **Sangat sensitif** = konseling, kesehatan, biometrik, rahasia autentikasi, pilihan suara, komunikasi privat. Ini klasifikasi teknis audit, bukan pendapat hukum.
- Matriks pada bagian 6 menunjukkan pemeriksaan yang benar-benar terlihat dalam source, termasuk celahnya. Bukan daftar hak ideal, bukan hasil pengujian penetrasi, dan bukan persetujuan untuk memberikan akses tersebut kepada AI.

## 1. Technology Stack

| Komponen | Temuan dan versi | Bukti / batas kepastian |
| --- | --- | --- |
| Framework backend | **CodeIgniter 3.1.13**, PHP MVC monolitik | `system/core/CodeIgniter.php`, konstanta `CI_VERSION` |
| PHP | `composer.json` masih menyatakan `>=5.3.7`; source memakai sintaks lebih baru seperti `??`, array pendek, dan `Throwable`. Minimum deklaratif itu tidak cukup untuk menggambarkan kompatibilitas seluruh aplikasi | `composer.json`, source controller/library. Binary XAMPP lokal melaporkan **PHP 7.4.33 CLI**; versi PHP web/production belum diverifikasi |
| Database | MySQL-compatible melalui **MySQLi**, Query Builder CI dan SQL mentah | `application/config/database.php`: `pconnect=FALSE`, `encrypt=FALSE`, `stricton=FALSE`, `save_queries=TRUE`, charset `utf8`, collation `utf8_general_ci` |
| Versi DB yang terdokumentasi | Dump April mencatat **MariaDB 11.8.6**, PHP pembuat dump 7.2.34 | Header dump; bukan versi server aktif. Dokumen Sarpras menyebut pemeriksaan historis lain; tidak dipakai sebagai verifikasi live audit ini |
| Web server | Struktur XAMPP dan aturan Apache/LiteSpeed `.htaccess` | Server/version deployment belum dipastikan. Asset lokal yang tidak ada diarahkan ke domain sekolah dalam `.htaccess` |
| PDF / spreadsheet | Dompdf **3.1.0** menurut root `composer.lock`; `SimpleXLSX.php`, `SimpleXLSXGen.php` dibundel | `application/libraries/Dompdf_library.php`, `application/third_party/`. Versi library XLSX tidak disimpulkan dari nama file |
| UI web | PHP views, Bootstrap **5.3.3**, jQuery **3.7.1**, DataTables **1.13.6**, Bootstrap Icons **1.11.3**, Select2 **4.1.0-rc.0**, SweetAlert2 **11** | `application/views/head.php:11–28`; versi CDN yang dideklarasikan, bukan hasil pemeriksaan dependensi jaringan |
| Presensi wajah | `@vladmandic/face-api` melalui CDN, descriptor disimpan di siswa | `application/views/absensi_public.php`, `Absensi::get_all_descriptors()`; versi exact paket tidak dipin di URL |
| PWA/push | Manifest, service worker, Web Push; `minishlink/web-push` **10.1.0** dalam lock bundel | `sw.js`, `manifest.webmanifest`, `application/third_party/web-push/composer.lock`, library `Pwa_push` |
| Realtime | Wrapper `PusherClient` untuk live kuis | `application/libraries/PusherClient.php`, `LiveKuis.php`; wrapper lokal bukan bukti versi SDK tertentu |
| Mobile | Ada project Expo/React Native dan Flutter | `mobile-app/package.json`: Expo `~53.0.0`, React `19.0.0`, React Native `0.79.0`; `mobile_flutter/pubspec.yaml`: constraint Dart `^3.11.1`, `http ^1.5.0`. Versi runtime mobile terpasang tidak diperiksa |
| Integrasi eksternal existing | WhatsApp Fonnte; controller PatasAI memanggil Google Generative Language API | `wa_helper.php`, `PatasAI.php`. Tidak memvalidasi akun/provider/model lewat jaringan |

### Struktur project

```text
index.php                         front controller; default ENVIRONMENT=development
.htaccess                         rewrite URL dan aturan asset/cache
application/
  config/                         autoload, database, routes, config, pwa, sarpras
  controllers/                    controller fitur web dan endpoint AJAX
    api/                          Mobile, Guru, Ekskul: API JSON mobile
    sarpras/                      gerbang modul Sarpras
  models/                         query, kalkulasi, CRUD; sebagian melakukan DDL
    sarpras/                      model aset, lokasi, histori
  views/                          UI PHP, termasuk query DB di sejumlah view
  libraries/                      Dompdf_library, PusherClient, Pwa_push, Sarpras_access
  helpers/                        activity_helper, wa_helper
  migrations/sql/                 SQL manual fondasi Sarpras
  core/, hooks/                   tidak ditemukan base controller/guard global khusus
  cache/, logs/, third_party/      cache file, log, dependency bundel
system/                           framework CI 3
vendor/                           dependency Composer
assets/, uploads/                 foto, dokumen, bukti, materi dan konten unggahan
mobile-app/, mobile_flutter/      client mobile
docs/, tests/                     dokumentasi dan pengujian PWA/Sarpras
*.sql, *.php, *.py, *.zip, *.apk   dump, utilitas/debug/migrasi, arsip, distribusi di root
```

Autoload mengaktifkan `database`, `session`, `form_validation`, `pagination`, `encryption`, `user_agent` serta helper `activity`. Composer autoload global CI `FALSE`; library tertentu melakukan pemuatan sendiri. `routes.php` memilih default `auth` pada host `siaga.*`, selain itu `web`; ada shortcut portal dan Sarpras. Routing default CI juga membuat metode controller publik relevan untuk audit meskipun tidak ada route eksplisit.

Tidak ditemukan direktori service/repository aplikasi yang menjadi lapisan standar lintas modul. Akses DB ada di model, controller, helper, dan beberapa view seperti `head.php`. Ada `Siswa_model.php` di **controllers** selain model bernama sama di **models**, serta salinan `application/Jurnal_ramadhan.php` dan `application/Kantin.php`; lokasi dan kelas serupa harus dibedakan ketika integrasi. `controllers/Dok_akademik.php` hanya berisi tag PHP kosong pada snapshot ini meskipun model dokumen akademik tersedia. Keberadaan file/model tidak membuktikan jalur fitur sudah operasional.

## 2. Authentication

### Login web dan session

Alur [`Auth::login()`](../application/controllers/Auth.php) sekitar baris 124–217:

1. Membaca `username/password` dari POST, mengambil akun melalui `User_model::get_user()` dari **`users`**.
2. Memeriksa `password_verify()`; menolak `aktif=0` bila field tersedia.
3. Menyimpan `user_id=users.id`, `username`, `level`, `nama`; staff yang cocok dengan `tbl_guru.guru_nip` mendapatkan `guru_id`.
4. Memuat `roles` dari `tbl_role_akses`; fallback guru ke `guru_umum`, akun lain ke `level`. Menambahkan `walikelas` jika ada penugasan rombel dan `bk` berdasarkan binaan/mapel/role.
5. Menetapkan `current_role=roles[0]`, memperbarui `last_login`, `login_count`, dan memanggil helper logging. Orang tua diarahkan ke `orangtua`, lainnya ke `home`.

`switch_role()` sekitar baris 235 hanya menerima role yang ada di `session.roles`. Ini membatasi pemilihan UI, tetapi role session dapat tertinggal setelah assignment DB diubah. Sejumlah controller menggunakan `level`, lainnya `current_role`, `roles`, `is_bk`, atau query assignment tersendiri. Tidak ditemukan resolver otorisasi global yang selalu memeriksa ulang `users.aktif` dan assignment pada semua request. `Sarpras_access` melakukan verifikasi terkini untuk modulnya sendiri.

Session memakai driver file, umur 7.200 detik, interval pembaruan 300 detik, `sess_regenerate_destroy=FALSE`, `sess_match_ip=FALSE`, SameSite Lax. Lokasi session dipilih antara temp XAMPP, `application/cache/sessions`, atau `/tmp`. Tidak terlihat pemanggilan regenerasi session khusus setelah login di `Auth::login()`; pembaruan otomatis CI bukan bukti bahwa ID langsung diganti saat autentikasi.

`cookie_secure=FALSE` dan `cookie_httponly=FALSE` pada konfigurasi umum. **Khusus session CI**, `system/libraries/Session/Session.php` menetapkan `httponly=TRUE`; konfigurasi cookie umum tidak berarti cookie session dapat dibaca JavaScript. Konfigurasi HTTPS/header deployment belum diperiksa. `csrf_protection=FALSE`; PWA, Sarpras dan PILKETOS mempunyai mekanisme token khusus pada jalur tertentu, bukan perlindungan global.

### Registrasi dan reset

- `Auth::do_register()` memvalidasi username terhadap siswa aktif dan membuat hash `PASSWORD_DEFAULT`, tetapi mengambil **`level` dari POST** tanpa allowlist server yang menguncinya menjadi siswa. Ini risiko peningkatan hak saat endpoint tersedia; batas ENUM DB tidak dapat dianggap sebagai kontrol otorisasi.
- `request_reset()` membuat permintaan pada `tbl_reset_password`; approval memeriksa level administrator/superadmin/guru dan memeriksa relasi wali kelas bagi guru. Alur memakai password default/reset tetap pada beberapa jalur. Nilainya sengaja tidak dicantumkan.
- Registrasi orang tua `Auth::do_register_orangtua()` memeriksa NIM dan tanggal lahir melalui `Siswa_model::cek_login_orangtua()`, lalu membuat username **`o<nim>`**. Login utama dan Home justru banyak mengasumsikan **`ortu_<nim>`**; `Orangtua::index()` mempunyai fallback kedua pola. Ini ketidakseragaman identitas, bukan verifikasi kepemilikan berbasis OTP/kontak. Kepemilikan anak harus ditetapkan server untuk setiap pembacaan.
- Ada password legacy pada `tbl_siswa.password` dan `tbl_guru.guru_password`, termasuk penulisan MD5 pada jalur tertentu. Login utama web menggunakan **`users.password`**, sehingga kolom legacy tidak boleh dianggap sebagai sumber autentikasi yang sama atau dibagikan ke AI.
- Tidak terlihat rate limit, lockout percobaan login, MFA, atau pencabutan session lintas perangkat yang diterapkan seragam pada alur yang ditinjau. Pesan gagal login membedakan username tidak terdaftar dan password salah.

### API mobile

`api/Mobile::login()` membuat bearer token berupa **Base64(JSON `{id, username, level, time}`)**. `_check_token()` pada `Mobile` sekitar baris 213, `api/Guru` sekitar baris 31 dan `api/Ekskul` sekitar baris 32 hanya memecah header, decode, dan memeriksa keberadaan `id`. Tidak ada verifikasi signature/MAC, expiry `time`, pencocokan identitas/level dengan DB, atau status aktif di fungsi pemeriksa tersebut. Ini **bukan JWT tervalidasi**; isinya dapat dimodifikasi klien. Jalur login mobile yang ditinjau juga tidak menerapkan pemeriksaan `aktif` seperti login web.

**Implikasi:** jangan memakai bearer API existing sebagai identitas terpercaya untuk PatasAI, dan jangan menjadikan request dari aplikasi mobile sebagai bukti bahwa user berhak mengakses siswa tertentu.

## 3. User & Role Architecture

| Entitas / peran | Relasi yang ditemukan | Ruang lingkup / ketidakseragaman |
| --- | --- | --- |
| Akun | `users.id` adalah identitas login; `username` unique pada dump | Tidak ada FK langsung dari `users` ke siswa/guru pada dump; pemetaan melalui nilai string |
| Siswa | `users.username = tbl_siswa.nim` | `nim` dipakai pula dengan nama `nis`, `siswa_nim`, `id_siswa`. **Jangan menyamakan `nisn` dengan `nim`** walau beberapa pencarian menerima keduanya |
| Guru / GTK | `users.username = tbl_guru.guru_nip`; `guru_id` adalah PK GTK | `users.id` dan `guru_id` berbeda domain. Beberapa field `guru_id` ditulis dengan `session.user_id`, sehingga harus dilacak per tabel |
| Role tambahan | `tbl_role_akses(username, role)`, satu akun dapat mempunyai beberapa role | Tidak ada DDL tabel ini di dump utama; PK/unique/enum aktual belum diverifikasi |
| Hak legacy | `tbl_guru.hak_id → tbl_hakakases.hak_id` | Master label hak masih dibaca UI/konfigurasi, bukan sistem CRUD permission yang konsisten |
| Wali kelas | `tbl_rombel.walikelas_id → tbl_guru.guru_id`; siswa melalui `rombel_id` | `_get_my_rombel()` pada `Walikelas.php:34` memilih rombel tahun aktif; role login ditambahkan berdasarkan rombel tanpa filter tahun yang sama |
| BK | `tbl_siswa.gurubp_id` dan `tbl_rombel.gurubp_id` dipakai sebagai ID `tbl_guru` | Terdapat tabel legacy `tbl_guru_bp(bp_id)` tetapi query BK modern memakai `tbl_guru.guru_id`; jangan memilih target hanya berdasarkan nama kolom |
| Wakasek / kurikulum | Role string di `tbl_role_akses`, `roles/current_role`, beberapa guard level | `Kbm::_is_kurikulum()` memeriksa level, role aktif, seluruh role, lalu DB. Tidak ada relasi wakasek-ke-siswa khusus yang ditemukan pada alur sekolah |
| Kepala sekolah | Role `kepsek`, kadang level `kepsek`; ada deteksi `guru_mapel='kepala sekolah'` pada Home | `Kepsek::__construct()` hanya melihat **level**, bukan role tambahan, sehingga guru ber-role kepsek bisa berbeda akses dari dashboard Home |
| Orang tua | Akun level `orangtua`; pola `ortu_<nim>` pada login/Home, `o<nim>` pada registrasi; session `nis_siswa` | `Home` mengelompokkan saudara via kesamaan `no_hp_ortu`, dan memakai `active_anak`; tidak ditemukan pivot orangtua–anak terverifikasi sebagai kontrak lintas modul |
| Pembina / pelatih | `tbl_ekskul.pembina_1/pembina_2 → tbl_guru.guru_id`, `pelatih → tbl_pelatih.pelatih_id` | Filter daftar ekskul berdasarkan pembina tidak otomatis membatasi endpoint detail/mutasi |
| Piket | `tbl_jadwal_piket(guru_id,hari)` dan session guru | Jadwal/pencatat menentukan tugas; bukan role bawaan tunggal yang seragam |
| Pengurus kelas | `tbl_rombel.km_nim/sekretaris_nim → tbl_siswa.nim` | Akses pelaporan KBM; tidak berarti boleh membaca nilai, BK, atau profil seluruh siswa |
| Operator / kasir / kantin / admin khusus | Berbagai string level dan guard lokal | Dump ENUM `users.level` hanya memuat administrator/guru/siswa/operator; source juga memakai admin, superadmin, orangtua, kepsek, kasir, kantin, admin_uks, admin_perpus. ENUM aktif harus diverifikasi |
| Sarpras | `admin_sarpras`, `petugas_sarpras`, `viewer_sarpras` di `tbl_role_akses` | `Sarpras_access` memeriksa akun aktif dan role terkini; `administrator` mendapat bypass khusus. Tidak berarti bypass data sensitif AI |

`Home::switch_child()` sekitar baris 30 mengisi `active_anak` dari parameter bila level orangtua, tanpa pemeriksaan hubungan anak pada metode tersebut. `Home` lalu menggunakan nilai itu untuk memuat dashboard siswa; riwayat ekskul juga menggunakannya. **Pemetaan saudara berdasarkan nomor telepon dan parameter session ini tidak cukup sebagai otorisasi AI.**

## 4. Database Mapping

### 4.1 Identitas, struktur sekolah, dan akses

Semua relasi pada tabel berikut adalah **L** kecuali disebut **F**. PK untuk baris D/S berarti ada deklarasi pada artefak tersebut. Field penting bukan seluruh kolom; jangan memakai `SELECT *` sebagai payload AI.

| Tabel / bukti | Primary key | FK / relasi | Field penting | Fungsi | Sensitivitas |
| --- | --- | --- | --- | --- | --- |
| `users` D | `id` | L: `username` ke siswa `nim` atau guru `guru_nip` | `username`, `nama`, `level`, `aktif`, `password`, `last_login`; `login_count` dipakai source | Akun autentikasi | Sangat sensitif: hash/otoritas; profil pribadi |
| `tbl_siswa` D | `nim` | L: `rombel_id→tbl_rombel`, `gurubp_id→tbl_guru` pada kode modern | `nisn`, `nama`, `status`, `rfid`, `qr_code`, `jenis_kelamin`, `agama`, `tgl_lahir`, `alamat_lengkap`, `nama_ayah/ibu`, `foto`, `password`, `face_descriptor`, `tahun_lulus` | Master siswa | Pribadi; biometrik/kredensial sangat sensitif |
| `tbl_guru` D | `guru_id` | L: `hak_id→tbl_hakakases`, `kepegawaian_id→tbl_kepegawaian`, akun via `guru_nip` | `guru_nip`, `guru_namalengkap`, `guru_mapel`, `guru_alamat`, `guru_jk`, `jenis_kepegawain`, `guru_password`, `foto`; source memakai `status` | Master GTK | Pribadi; password sangat sensitif |
| `tbl_rombel` D | `rombel_id` | L: `tahun_id→tbl_tahunajaran`, `walikelas_id/gurubp_id→tbl_guru` | `rombel_nama`, `kelas`, `prodi`, `no_urut`; S menambah `km_nim`, `sekretaris_nim` | Kelas, penugasan wali/BK dan pengurus | Internal; anggota/penugasan pribadi |
| `tbl_tahunajaran` D | `tahun_id` | Parent rombel dan sejumlah transaksi | `tahun_ajaran`, `status` | Periode sekolah | Internal |
| `tbl_riwayat_kelas` Q | Belum terverifikasi; lookup `nim,rombel_id,tahun_id` | L: siswa, rombel, tahun | Ketiga field tersebut | Riwayat kenaikan/pindah kelas; `Rombel`, `Guru_model`, `Siswa_model` | Pribadi |
| `tbl_role_akses` Q | Belum terverifikasi; lookup `username,role` | L: `username→users.username` | `username`, `role` | Assignment multi-role; `User_model:84` | Sensitif keamanan; bukan konteks AI |
| `tbl_hakakases` D | `hak_id` | L: dipakai `tbl_guru.hak_id` | `hak_nama`, `hak_keterangan` | Master hak legacy (ejaan tabel sesuai source) | Internal keamanan |
| `tbl_guru_bp` D | `bp_id` | Tidak otomatis menjadi target `gurubp_id` modern | `bp_namalengkap`, `bp_nip`, `bp_jk` | Master BP legacy | Pribadi |
| `tbl_kepegawaian` D | `kepegawaian_id` | L: `tbl_guru.kepegawaian_id` | `kepegawaian_nama` | Jenis/status kepegawaian | Internal |
| `tbl_menu` Q | Belum terverifikasi; lookup `id` | Parent submenu | `title`, `url`, `icon`, `kategori`, `urutan`, `akses_role`, `is_active` | Konfigurasi navigasi berdasarkan role | Internal keamanan; bukan permission CRUD |
| `tbl_submenu` Q | Belum terverifikasi; lookup `id` | L: `menu_id→tbl_menu.id` | `title`, `url`, `akses_role`, `is_active`, `urutan`, `kategori_submenu` | Navigasi anak | Internal keamanan |
| `tbl_reset_password` Q | Belum terverifikasi; lookup `id` | L: `username→users.username` | `status`, `created_at`, `username` | Permintaan reset dan approval | Sangat sensitif keamanan |
| `tbl_sekolah` D | `id` | Parent Sarpras S; konfigurasi sekolah | `sekolah`, `alamat`, `kepsek`, `nip`, `tanda_tangan`, `stempel`, `dashboard_mode`, tanggal Ramadhan, pilihan dashboard | Identitas dan pengaturan sekolah | Campuran publik/internal; tanda tangan/stempel sensitif |
| `tbl_semester` hanya komentar | Tidak dibuktikan | `Piket::get_active_academic_info()` menyatakan tabel tidak ada dan mengembalikan `semester_id=0` | Transaksi lain mempunyai `semester_id`, tetapi itu bukan bukti tabel semester tersedia | Referensi yang perlu diklarifikasi, bukan tabel terkonfirmasi | Internal |

`no_hp`, `no_hp_ortu`, detail biodata tambahan, `guru.status`, dan `users.login_count` digunakan source tetapi tidak seluruhnya ada dalam dump April. Sumber aktual setiap field harus diperiksa lagi melalui metadata read-only sebelum adapter dibuat. Status siswa umumnya `1` aktif dan `2` lulus; dump juga menerima `3/4`. Jangan menganggap semua `status != 2` berarti aktif.

### 4.2 Presensi, keterlambatan, izin, dan piket

| Tabel / bukti | Primary key | FK / relasi | Field penting | Fungsi | Sensitivitas |
| --- | --- | --- | --- | --- | --- |
| `absensi_siswa` D | `id` | L: `nim→tbl_siswa.nim` | `tanggal`, `jam`, `keterangan`, `alasan`, `foto` | Presensi sekolah RFID/wajah/manual modern | Pribadi; foto/alasan bisa sangat sensitif |
| `tbl_absen` D | `id` | L: `nis→tbl_siswa.nim`, `rombel_id→tbl_rombel`, `piket_nip→tbl_guru.guru_nip` | `tanggal_absen`, `waktu_absen`, `keterangan_absen`, `alasan`, `status_approval`, `jenis_izin`, `tanggal_approval`, `alasan_reject`, `batch_id` | Catatan ketidakhadiran/izin/kesiangan dan approval web | Pribadi; alasan kesehatan/keluarga sensitif |
| `tbl_absen_sekolah` D | `id` | L: `nis→tbl_siswa.nim` (tipe integer legacy) | `absen_tgl`, `jam_masuk`, `jam_pulang` | Presensi legacy; penggunaan aktif belum dibuktikan | Pribadi |
| `tbl_absensi_mapel` D | `id` | L: `mapel_id→tbl_mapel`, `siswa_nim→tbl_siswa`, `rombel_id→tbl_rombel`; domain `guru_id` perlu dicek | `tanggal`, `status`, `pertemuan_ke`, `materi`, `keterangan` | Presensi per mapel/pertemuan | Pribadi |
| `tbl_izin_keluar` D | `id` | L: `nim→tbl_siswa` | `tanggal`, `jam_keluar/kembali`, `keperluan`, `foto_keluar/kembali`, `status` | Pergerakan keluar/kembali sekolah | Pribadi; lokasi/waktu/foto sensitif |
| `tbl_pengajuan_izin` S | `id` | L: `nim→tbl_siswa` | `jenis`, `tanggal_mulai/selesai`, `alasan`, `foto_bukti`, `status`, `catatan_approval` | Pengajuan mobile; DDL `api/Mobile.php:3242`, berbeda dari `tbl_absen` | Pribadi/sangat sensitif |
| `tbl_jadwal_piket` Q | Belum terverifikasi | L: `guru_id→tbl_guru` | `guru_id`, `hari` | Tugas piket; `Piket_model` | Internal/pribadi |
| `tbl_piket_guru_absen` Q | Belum terverifikasi; lookup `id` | L: `guru_id_absen/guru_pencatat→tbl_guru`, `rombel_id→tbl_rombel` | `tanggal`, informasi ketidakhadiran/alasan | Jurnal piket ketidakhadiran guru | Pribadi |
| `tbl_piket_siswa_absen` Q | Belum terverifikasi; lookup `id` | L: `nim→tbl_siswa`, `guru_pencatat→tbl_guru` | `tanggal`, jenis/alasan, pencatat | Jurnal piket siswa, juga dapat ditulis approval izin | Pribadi/sensitif |

**Tidak ditemukan tabel khusus keterlambatan yang menjadi satu-satunya sumber kebenaran.** `Surat::proses_kesiangan()` menulis `tbl_pelanggaran_siswa` dengan ID master `53` sekaligus `tbl_absen` kode `k`; rekap lain memakai ID `[111,112,53]`. Presensi juga mempunyai status keterlambatan. `Absensi_model::get_statistik_absen_hari_ini()` mencari `terlambat`, sedangkan enum dump `absensi_siswa.keterangan` memuat `kesiangan`. Ini perbedaan semantik/skema yang harus direkonsiliasi, bukan dijumlahkan begitu saja.

`tbl_absensi_mapel` pada dump unique di `(mapel_id,siswa_nim,pertemuan_ke)`, tanpa tahun/jadwal/tanggal. Risiko collision lintas periode harus diperiksa pada metadata aktual. Tidak ada deklarasi FK fisik tabel-tabel bagian ini pada dump.

### 4.3 Kedisiplinan, reward, BK, dan komunikasi privat

| Tabel / bukti | Primary key | FK / relasi | Field penting | Fungsi | Sensitivitas |
| --- | --- | --- | --- | --- | --- |
| `tbl_pelanggaran` D | `pelanggaran_id` | Master untuk kejadian siswa | `pelanggaran_nama`, `pelanggaran_point`, `point_1/2/3`, `pelanggaran_ket` | Master pelanggaran dan tingkat poin | Internal |
| `tbl_pelanggaran_siswa` D | `id` | L: `nim→tbl_siswa`, `pelanggaran_id→tbl_pelanggaran`, `guru_nip→tbl_guru`, `tahun_id→tbl_tahunajaran`; `semester_id` referensi periode | `pelanggaran_tgl`, `pelanggaran_point`, `keterangan`, `update_data` | Kejadian kedisiplinan/keterlambatan | Pribadi/sangat sensitif; narasi dapat menyebut pihak lain |
| `tbl_reward` D | `reward_id` | Master untuk reward siswa/pengajuan | `reward_nama`, `reward_point`, `reward_ket` | Jenis penghargaan | Internal |
| `tbl_reward_siswa` D | `id` | L: `nim`, `reward_id`, `guru_nip`, `tahun_id`, `semester_id` | `reward_tgl`, `keterangan`, `update_data` | Penghargaan yang tercatat | Pribadi; publik hanya setelah kurasi |
| `tbl_pengajuan_reward` D | `id` | L: `nim→siswa`, `reward_id→reward`, `guru_nip→guru` | `deskripsi_prestasi`, `tanggal_prestasi`, `bukti`, `status`, `alasan_reject`, `tanggal_approve` | Proposal prestasi dan approval | Pribadi; bukti/narasi sensitif |
| `tbl_prestasi` D | `prestasi_id` | Relasi aktif ke transaksi belum dibuktikan | `prestasi_nama`, `prestasi_point`, `prestasi_ket` | Master prestasi legacy | Internal |
| `tbl_pelanggaran_kelas` D/S | `id` | L: `rombel_id→rombel`, `guru_nip→guru` | `tipe`, `point`, `keterangan`, `tanggal` | Poin reward/pelanggaran kolektif | Internal; narasi dapat pribadi |
| `tbl_konseling_kasus` S | `kasus_id` | L: `nim→siswa`, `guru_nip→guru` | `judul_kasus`, `deskripsi`, `kategori`, `status_tahap`, timestamps | Kasus BK; `ekonseling_schema.sql:2` | **Sangat sensitif** |
| `tbl_konseling_timeline` S | `timeline_id` | L: `kasus_id→tbl_konseling_kasus` (KEY biasa, bukan F) | `tahapan`, `keterangan`, `tanggal`, `file_pendukung` | Teguran/SP/panggilan orang tua/home visit/tindak lanjut | **Sangat sensitif** |
| `tbl_jurnal_walikelas` Q/S field | PK belum terverifikasi; lookup `id` | L: `nim→siswa`, `guru_id→guru` | `tanggal`, `catatan`, `file_jurnal` (ALTER pada constructor Walikelas) | Catatan perwalian dan unggahan | **Sangat sensitif** |
| `tbl_pesan` Q | Belum terverifikasi; lookup `pesan_id` | L: `pengirim_nim→siswa`, `penerima_nip→guru` | `balasan_pesan`, `status`, isi pesan, timestamps | DM siswa–guru; `Pesan_model` | **Sangat sensitif** |

Nilai poin historis perlu dibedakan dari nilai master terkini. Beberapa query menjumlahkan poin kejadian, yang lain menggunakan master/fallback; perubahan master dapat menghasilkan ringkasan berbeda. Narasi BK, surat panggilan dan catatan wali kelas tidak boleh ikut hanya karena satu JOIN pada profil siswa.

### 4.4 Akademik, materi, ujian/kuis, dan nilai

| Tabel / bukti | Primary key | FK / relasi | Field penting | Fungsi | Sensitivitas |
| --- | --- | --- | --- | --- | --- |
| `tbl_mapel` D | `id` | Parent jadwal, capaian dan presensi | `nama_mapel`, `kode_mapel`; source memakai pengaturan raport | Master mata pelajaran | Internal |
| `tbl_jadwal` D/S field | `id` | L: `mapel_id→mapel`, `rombel_id→rombel`, `guru_id→guru` | `hari`, `jam_mulai/selesai`, `topik_rekap`; kolom bobot ditambahkan Akademik | Penugasan mengajar dan konteks pembelajaran | Internal/pribadi |
| `tbl_siswa_jadwal` D | `id` | L: `jadwal_id→jadwal`, `siswa_nim→siswa` | `created_at`, pasangan jadwal–siswa | Keanggotaan pembelajaran; penting untuk mapel pilihan | Pribadi |
| `tbl_materi` D | `id` | L: `jadwal_id→jadwal`; `guru_id` pada sebagian writer adalah `users.id` | `judul`, `deskripsi`, `kd`, `tp`, `file_path`, `link_video`, `status` | Materi/e-learning | Internal; isi/file dapat sensitif |
| `tbl_materi_respon` D/S field | `id` | L: `materi_id→materi`, `siswa_nim→siswa` | `jawaban`, `skor`, `created_at`; S menambah `feedback`, Q menulis `file_respon` | Jawaban/tugas dan penilaian | Pribadi; lampiran/teks sangat sensitif |
| `tbl_materi_selesai` D | `id` | L: `materi_id→materi`, `siswa_nim→siswa` | `created_at` | Tanda penyelesaian materi | Pribadi |
| `tbl_kuis` D/S field | `id` | L: `jadwal_id→jadwal`; domain `guru_id` writer perlu dibedakan dari GTK; `kuis_referensi_id→tbl_kuis` pada S | `judul`, `durasi_menit`, `token`, `waktu_mulai/selesai`; S: `tipe_kuis`, `random_soal`, `is_koku`, `koku_tahun_id`, `koku_kategori` | Kuis/ujian reguler, susulan dan kokurikuler | Internal; token/ujian belum rilis sangat sensitif |
| `tbl_kuis_soal` D/S field | `id` | L: `kuis_id→kuis` | `tipe_soal`, `pertanyaan`, `opsi_a…e`, `matching_data`, `jawaban_benar`, `bobot`, `foto`, `kd`, `indikator`; foto opsi pada SQL terpisah | Bank soal dan kunci | **Sangat sensitif untuk kunci/ujian aktif** |
| `tbl_kuis_hasil` D | `id` | L: `kuis_id→kuis`, `siswa_nim→siswa` | `skor`, `jawaban_json`, `status`, `waktu_mulai/selesai`; unique pasangan kuis–siswa pada dump | Percobaan dan hasil ujian | Pribadi; jawaban/jejak ujian sensitif |
| `tbl_kuis_remedial` Q | Belum terverifikasi; lookup `id` | L: `kuis_id→kuis`, `siswa_nim→siswa` | `waktu_selesai_remedial` | Whitelist remedial | Pribadi |
| `tbl_kuis_hasil_arsip` Q | Belum terverifikasi | L: hasil lama, kuis dan siswa | Writer menyalin seluruh row hasil lama termasuk `id` | Riwayat sebelum remedial | Pribadi/sensitif |
| `tbl_live_kuis_session` Q | Belum terverifikasi; lookup `id` | L: `kuis_id→kuis`; `guru_id` dari caller perlu verifikasi domain | `pin`, `status`, `current_soal_index` | Sesi live kuis | Internal; PIN/kontrol sesi sensitif |
| `tbl_live_kuis_participant` Q | Belum terverifikasi | L: `session_id→live session`, `siswa_nim→siswa` | `score`, pasangan sesi–siswa | Peserta dan ranking live | Pribadi |
| `tbl_live_kuis_answer` Q | Belum terverifikasi | L: `session_id`, `siswa_nim`, `soal_id→kuis_soal` | `is_correct`, `points_earned` | Jawaban live per soal | Pribadi/rahasia ujian |
| `tbl_nilai` D | `nim` | L: `nim→siswa` | Kolom mapel–semester seperti `mat_1…6`, `pai_1…6`, `kim_*`, dst. | Nilai format lebar/legacy dan ranking paralel | Pribadi |
| `tbl_nilai_mapel` D/S field | `id` | L: `jadwal_id→jadwal`, `siswa_nim→siswa` | `uh1/2/3`, `uts`, `uas`, `tugas`, `tugas1…4`; source menambah tugas sampai 15 dan `sikap` | Komponen penilaian per jadwal | Pribadi |
| `tbl_raport_catatan` S | `id` | L: `nim→siswa`, `tahun_id→tahunajaran` | `tipe_ujian`, `semester`, `catatan_walikelas`, `sakit/izin/alpa`, predikat/keterangan ekskul, `kenaikan_kelas`, `tanggal_raport` | Pelengkap raport; `Raport_model::_ensure_table()` | Pribadi; catatan sangat sensitif |
| `tbl_bank_capaian` D | `id` | L: `mapel_id→mapel` | `tipe=CP/TP`, `isi` | Bank capaian/tujuan pembelajaran | Internal |
| `tbl_cp` S | `id` | L: `mapel_id→mapel`; domain `guru_id` perlu konfirmasi writer | `fase`, `elemen`, `deskripsi_cp` | Dokumen capaian; `Dok_akademik_model:17` | Internal |
| `tbl_atp` S | `id` | L: `cp_id→cp`, `mapel_id→mapel`, `guru_id` | `kode_atp`, `materi_pokok`, `alur_pembelajaran`, `alokasi_waktu`, `kelas`, `semester` | Alur tujuan pembelajaran | Internal |
| `tbl_tp` S | `id` | L: `cp_id→cp`, `atp_id→atp`, `mapel_id→mapel`, `guru_id` | `kode_tp`, `deskripsi_tp`, `indikator_ketercapaian`, `kelas`, `semester` | Tujuan pembelajaran | Internal |
| `tbl_cp_atp` Q | Belum terverifikasi; lookup `id` | L: `mapel_id→mapel` | `fase_kelas`, data capaian pada `Cp_atp_model`; struktur terpisah dari CP/ATP/TP modern | Jalur dokumen akademik alternatif/legacy | Internal; validasi penggunaan diperlukan |
| `tbl_kelompok` Q | Belum terverifikasi; lookup `id` | L: `jadwal_id→jadwal` | `nilai`, atribut kelompok dari Akademik | Kelompok belajar/penilaian | Internal/pribadi |
| `tbl_kelompok_siswa` Q | Belum terverifikasi | L: `kelompok_id→kelompok`, `siswa_nim→siswa` | Pasangan kelompok–siswa | Keanggotaan kelompok | Pribadi |
| `tbl_monitoring_kbm` S | `id` | L: `jadwal_id`, `rombel_id`, `guru_id`, `mapel_id`; `reported_by→siswa.nim` pada alur pengurus | `tanggal`, `status`, `keterangan`, timestamps | Laporan kehadiran/kegiatan mengajar oleh pengurus | Pribadi; penilaian kinerja sensitif |
| `tbl_kelulusan` S | `id` | L: `nim→siswa`; KEY nim biasa, bukan unique dalam deklarasi yang dibaca | `status`, `pesan`, `created_at` | Pengumuman kelulusan | Pribadi; embargo waktu rilis |

Pada kode yang diperiksa, ujian dikelola terutama sebagai kuis, susulan/remedial, komponen UTS/UAS, dan raport dengan `tipe_ujian`. **Tidak ditemukan satu tabel `tbl_ujian` sebagai pusat ujian di source sekolah yang ditinjau.** Itu bukan bukti tabel tersebut tidak ada di DB aktif.

Jangan menyatukan `tbl_nilai` dan `tbl_nilai_mapel` tanpa menetapkan konteks mapel, rumus bobot, semester, tahun, status hasil, serta kebijakan remedial. Dump hasil kuis hanya mengenal `proses/selesai`, sementara source menangani `diskualifikasi`; skema aktual harus dicek. `PatasAI` existing mengacu `nilai_pengetahuan/nilai_keterampilan` yang tidak sesuai kolom dump nilai_mapel.

### 4.5 Ekstrakurikuler, pembiasaan, kokurikuler, dan jurnal

| Tabel / bukti | Primary key | FK / relasi | Field penting | Fungsi | Sensitivitas |
| --- | --- | --- | --- | --- | --- |
| `tbl_ekskul` D | `ekskul_id` | L: `pembina_1/2→guru`, `pelatih→tbl_pelatih` | `ekskul_nama`, `ekskul_jadwal`, `ekskul_status`, deskripsi; source memakai lock | Master ekskul | Internal; publik hanya profil terkurasi |
| `tbl_pelatih` D | `pelatih_id` | Parent `tbl_ekskul.pelatih` | `nama_pelatih`, `no_hp`, `alamat` | Pelatih luar/pendamping | Pribadi |
| `tbl_ekskul_rombel` D/S field | `ekrom_id` | L: `ekskul_id→ekskul`, `nis→siswa.nim` | `jabatan_id`; S: `status=pending/approved` | Anggota ekskul web | Pribadi |
| `tbl_siswa_ekskul` S | `id` | L: `nim→siswa`, `ekskul_id→ekskul` | `created_at`; unique `(nim,ekskul_id)` | Keanggotaan mobile terpisah; DDL `api/Mobile:3120` | Pribadi |
| `tbl_absen_ekskul` D/S field | `id` | L: `nim→siswa`, `ekskul_id→ekskul`, S `sesi_id→sesi_ekskul` | `tanggal`, `waktu_absen`, `status`, `keterangan`; S: `metode`, `ip_address` | Presensi ekskul modern; unique nim–ekskul–tanggal pada dump | Pribadi; IP/token sensitif |
| `tbl_sesi_ekskul` S | `sesi_id` | L: `ekskul_id→ekskul`, `dibuka_oleh→users.id` | `token` hash SHA-256, `waktu_buka/tutup`, `status` | Sesi QR presensi; `migration_ekskul_qr.sql` | Token/otoritas sangat sensitif |
| `tbl_jadwal_ekskul` D | `absen_id` | L: `ekskul_id→ekskul`, `created_by` identitas string belum dipastikan | `absen_tgl`, `lokasi_latihan`, `absen_masuk/pulang` | Jadwal latihan legacy | Internal/pribadi |
| `tbl_latihan` D | `latihan_id` | L: `absen_id→jadwal_ekskul`, `nim→siswa` (integer legacy) | `kehadiran_masuk/pulang`, `jam_masuk/keluar`, `waktu_pulang` | Presensi latihan legacy | Pribadi |
| `tbl_ekskul_prestasi` S | `id` | L: `ekskul_id→ekskul` | `prestasi_nama`, `tahun`, `tingkat`, `deskripsi` | Prestasi unit ekskul, bukan reward individu | Internal/pribadi sesuai isi |
| `tbl_ekskul_proker` Q | Belum terverifikasi; lookup `id` | L: `ekskul_id→ekskul`; `created_by` username dari controller | `judul_proker`, `tanggal_pelaksanaan`, pembuat dan isi program | Program kerja ekskul | Internal |
| `tbl_ekskul_anggaran` Q | Belum terverifikasi; lookup `id` | L: `ekskul_id`, `proker_id→ekskul_proker` | `total_anggaran`, `keterangan`, `status`, `created_by`, `created_at` | Rencana biaya | Internal keuangan |
| `tbl_ekskul_anggaran_rincian` Q | Belum terverifikasi | L: `anggaran_id→ekskul_anggaran` | `uraian`, `volume`, `satuan`, `harga_satuan`, `total` | Item anggaran | Internal keuangan |
| `tbl_ekskul_lpj` Q | Belum terverifikasi; lookup `id` | L: `ekskul_id`, `proker_id→proker` | Isi LPJ dan bukti lampiran | Pertanggungjawaban kegiatan | Internal; bukti dapat sensitif |
| `tbl_absensi_ppp` S | `id` | L: `jadwal_id→jadwal`, `siswa_nim→siswa` | `tanggal`, `status` | Presensi pembiasaan PPP; `Ppp_model:16` | Pribadi; praktik keagamaan sensitif |
| `tbl_jurnal_ppp` S | `id` | L: `jadwal_id→jadwal` | `tanggal`, `mengaji`, `senam`, `sarapan`, `dhuha`, `pengajian`, `berseka`, `keterangan` | Jurnal pembiasaan kelas | Internal; narasi/agama sensitif |
| `tbl_jadwal_tadarus` S | `id` | Tidak ada FK dideklarasikan | `tanggal` unique, `surat`, `ayat` | Jadwal pembacaan | Internal |
| `tbl_absensi_keputrian` S | `id` | L: `jadwal_id→jadwal`, `siswa_nim→siswa` | `tanggal`, `status`; unique jadwal–siswa–tanggal | Presensi keputrian | Pribadi/sensitif |
| `tbl_jurnal_keputrian` S | `id` | L: `jadwal_id→jadwal`, `guru_id` perlu cek writer | `tanggal`, kegiatan, `keterangan` | Jurnal kegiatan keputrian | Internal/sensitif |
| `tbl_kokurikuler_tugas` Q | Belum terverifikasi; lookup `id` | L: `rombel_id→rombel`, `guru_id→guru` | `peran` | Penugasan koordinator/pendamping | Internal/pribadi |
| `tbl_kokurikuler_absensi` Q | Belum terverifikasi; lookup `id` | L: `siswa_nim→siswa`, `rombel_id→rombel`, `guru_id→guru` pada writer | `tanggal`, `pertemuan_ke`, `status`, `keterangan` | Presensi kokurikuler | Pribadi |
| `tbl_kokurikuler_jurnal` Q | Belum terverifikasi; lookup `id` | L: `rombel_id→rombel`, `guru_id→guru` | `tanggal`, `pertemuan_ke`, `tema`, `kegiatan`, `catatan`, `hambatan_solusi` | Jurnal pertemuan kokurikuler | Internal; narasi sensitif |
| `tbl_kokurikuler_jurnal_mingguan` Q | Belum terverifikasi; lookup `id` | L: `nim→siswa`, `rombel_id`, `tahun_id` | `minggu_ke`, `literasi`, `numerasi` | Capaian mingguan | Pribadi |
| `tbl_numerasi_hafalan` S | `id` | L: `nim→siswa` | `perkalian`, `tuntas`, `status_lancar`, `keterangan`, `paraf_guru`, `tanggal` | Penilaian numerasi; `update_db.sql:1` | Pribadi; paraf sensitif |
| `tbl_numerasi_catatan` S | `id` | L: `nim→siswa`; nim unique | `catatan` | Catatan pendamping numerasi | Pribadi/sensitif |
| `jurnal_harian_kebiasaan` S | `id` | L: `user_id/approver_id→users.id` | `tanggal`, `kebiasaan_1…7`, `catatan_refleksi`, `foto_kegiatan`, `nilai`, `is_approved`, `keterangan_guru` | Jurnal harian; `Jurnal_harian_model:14` | Pribadi/sangat sensitif |
| `jurnal_ramadhan_ekologi` D/S field | `id` | L: `user_id/approver_id→users.id`; unique user–tanggal pada dump | `tanggal`, `kegiatan_1…12`, `infak`, foto, `link_sosmed`, `refleksi_*`, kegiatan ekologi, approval/nilai | Jurnal Ramadhan dan ekologi | **Sangat sensitif**: agama, kebiasaan, keuangan, foto, refleksi |
| `jurnal_ramadhan_absensi` D | `nim` | L: `nim→siswa` | `jumlah_hadir`, `updated_at` | Rekap kehadiran Ramadhan | Pribadi |

Keanggotaan ekskul web dan mobile tidak otomatis sama. Sumber presensi latihan legacy, QR modern, dan laporan nilai ekskul harus direkonsiliasi; jangan menjumlahkan `tbl_latihan` dan `tbl_absen_ekskul` sebagai kejadian independen tanpa bukti.

### 4.6 Perpustakaan, portofolio, pemetaan, evaluasi, PILKETOS

| Tabel / bukti | Primary key | FK / relasi | Field penting | Fungsi | Sensitivitas |
| --- | --- | --- | --- | --- | --- |
| `perpus_kunjungan` D/S field | `id` | L: `nim→siswa` | `rfid`, `tanggal`, `jam_masuk/keluar`, `status`; S menambah `tujuan` | Kunjungan perpustakaan yang dipakai `Perpus_model` | Pribadi; pola aktivitas |
| `tbl_absen_perpus` D | `id` | L: `nis→siswa.nim`, `rombel_id→rombel` | `tgl_absen`, `waktu_absen`, `alasan` | Presensi perpustakaan legacy | Pribadi |
| `tbl_karya_siswa` Q | Belum terverifikasi; lookup `id` | L: `siswa_nim`, `rombel_id`, `tahun_id`, `guru_nip`; sumber respon/materi melalui proses kurasi | `judul_karya`, `deskripsi`, `kategori`, `status`, `mapel_nama`, `guru_nama`, timestamps | Karya terkurasi; `Karya_model`, `Portfolio` | Pribadi; publik hanya featured/kurasi yang sah |
| `tbl_pemetaan_setting` Q | Belum terverifikasi; lookup `id=1` | Tidak dibuktikan FK fisik | Pengaturan tes/kuesioner | Konfigurasi pemetaan | Internal |
| `tbl_pemetaan_opsi` Q | Belum terverifikasi; lookup `id` | Kategori opsi | `kategori`, opsi pada writer | Pilihan kuesioner | Internal |
| `tbl_pemetaan_soal` Q | Belum terverifikasi; lookup `id_soal` | Kategori; impor soal dari kuis | `kategori`, konten soal/kunci harus dicek metadata | Tes pemetaan | Rahasia soal/kunci |
| `tbl_pemetaan_kuesioner` Q | Belum terverifikasi; lookup `nim` | L: `nim→siswa` | Jawaban minat/mapel/cita-cita pada alur pemetaan | Preferensi/minat siswa | Pribadi/sensitif |
| `tbl_pemetaan_hasil` Q | Belum terverifikasi; lookup `nim` | L: `nim→siswa` | `waktu_mulai`, `is_selesai`, hasil literasi/numerasi/rekomendasi pada proses analisis | Hasil dan rekomendasi pemetaan | Pribadi/sangat sensitif; risiko pelabelan |
| `tbl_evaluasi_guru` S | `id` | L: `tahun_id→tahunajaran`, `guru_id→guru` | `aspek_1/2/3_skor`, `komentar`, `created_at` | Evaluasi anonim; **tanpa nim pada deklarasi ini** | Sangat sensitif komentar/kinerja |
| `tbl_evaluasi_siswa_log` S | `id` | L: `nim→siswa`, `guru_id→guru`, `tahun_id→tahunajaran` | `created_at` | Penanda partisipasi evaluasi, terpisah dari isi | Sangat sensitif; jangan korelasikan timestamp untuk membuka anonimitas |
| `tbl_pilketos_candidate` D | `id` | Parent vote | `no_urut`, `nama`, `slogan`, `foto` | Calon ketua OSIS | Konten publik sesuai masa publikasi |
| `tbl_pilketos_setting` D | `id` | Konfigurasi periode | `is_active`, `start_at/end_at` | Jadwal pemilihan | Internal/publik sesuai kebijakan |
| `tbl_pilketos_vote` D | `id` | L: `user_id→users.id`, `username→users.username`, `candidate_id→candidate` | `created_at` dan hubungan pemilih–pilihan | Rekaman suara individu | **Sangat sensitif; dilarang masuk konteks AI** |

Portofolio bukan satu tabel tunggal: `Portfolio` menggabungkan siswa, reward, pelanggaran, nilai, jurnal Ramadhan dan karya. Tidak ditemukan inventaris buku/peminjaman sebagai pusat modul pada jalur `Perpus_model` yang dibaca; yang terbukti adalah kunjungan. Komentar kode PILKETOS menyebut unique user untuk mencegah suara ganda, tetapi dump hanya mempunyai PK `id`/indeks `id`; constraint unique aktual belum terbukti.

### 4.7 Kesehatan, keuangan siswa, notifikasi, dokumen, dan web

| Tabel / bukti | Primary key | FK / relasi | Field penting | Fungsi | Sensitivitas |
| --- | --- | --- | --- | --- | --- |
| `tbl_uks_kunjungan` D | `id_kunjungan` | L: `nim→siswa` | `tgl_kunjungan`, `keluhan`, `diagnosa`, `tindakan` | Kunjungan UKS | **Sangat sensitif kesehatan** |
| `tbl_uks_obat` D | `id_obat` | Parent inventaris/stok/pemberian | `nama_obat`, `jenis_obat`, `satuan`, `keterangan` | Master obat | Internal |
| `tbl_uks_inventaris` D | `id_inventaris` | **F:** `id_obat→uks_obat` CASCADE; L: `user_id→users` | `jumlah_masuk`, `tgl_terima` | Penerimaan obat | Internal; actor pribadi |
| `tbl_uks_stok_batch` D | `id_stok` | **F:** `id_inventaris→inventaris` SET NULL; `id_obat→obat` CASCADE | `no_batch`, `stok_awal/sisa`, `tgl_masuk`, `tgl_kadaluarsa` | Persediaan per batch | Internal |
| `tbl_uks_pemberian_obat` D | `id_pemberian` | **F:** `id_kunjungan→kunjungan`, `id_stok→stok_batch`, `id_obat→obat`, seluruhnya CASCADE | `jumlah`, `aturan_pakai` | Obat untuk kunjungan tertentu | **Sangat sensitif kesehatan** |
| `tbl_emoney_saldo` D | `id` | L: `nim→siswa`, nim unique | `saldo`, timestamps | Saldo uang elektronik | Pribadi keuangan |
| `tbl_emoney_transaksi` D | `id` | L: `nim→siswa`; arti `kantin_id` perlu verifikasi | `jenis`, `jumlah`, `saldo_sebelum/sesudah`, `keterangan`, `created_at` | Mutasi saldo/topup/beli/refund | Pribadi keuangan |
| `tbl_kantin_barang` D | `id` | Parent transaksi barang | `kode_barang` unique, `nama_barang`, `kategori`, `harga`, `stok`, `status`, `foto` | Katalog dan stok kantin | Katalog publik; stok internal |
| `tbl_kantin_transaksi` D | `id` | L: `nim→siswa`, `barang_id→kantin_barang` | `kode_transaksi`, snapshot barang/harga, `jumlah`, `total_harga`, `status`, `created_at` | Riwayat pembelian siswa | Pribadi keuangan/perilaku |
| `tbl_kantin_pembelian` Q | Belum terverifikasi; lookup `id` | Relasi barang mengikuti writer `Kantin_model` | Metadata pembelian stok perlu dicek | Pengadaan kantin | Internal keuangan |
| `tbl_kantin_opname` Q | Belum terverifikasi; lookup `id` | Relasi barang mengikuti writer | Data opname dan selisih stok | Rekonsiliasi kantin | Internal keuangan |
| `tbl_notifikasi` D | `id` | L: `nim→siswa` | `tipe`, `judul`, `pesan`, `status`, `dibaca_oleh`, `read_at` | Notifikasi siswa/orang tua | Pribadi; pesan bisa mengungkap disiplin/lokasi |
| `tbl_notifikasi_guru` Q | Belum terverifikasi | Relasi penerima guru perlu metadata | Isi/status/waktu digunakan API Mobile | Notifikasi GTK | Pribadi |
| `tbl_pengumuman` D | `id` | L: `created_by` string pembuat | `judul`, `isi`, `tipe`, `target_level`, `status`, timestamps | Pengumuman berbasis target | Internal; tidak otomatis publik |
| `tbl_pwa_subscriptions` S | `id` BIGINT | L: `user_id→users` | `endpoint_hash` unique, `endpoint`, `p256dh`, `auth`, `updated_at` | Registrasi perangkat push; `docs/pwa.sql` | **Sangat sensitif** endpoint/key perangkat |
| `tbl_pwa_queue` S | `id` BIGINT | L: `pengumuman_id→pengumuman`, `subscription_id→subscriptions` | `attempts`, `available_at`, unique delivery | Antrian pengiriman push | Internal keamanan; bukan data AI |
| `tbl_dokumen_sekolah` S | `id` | L: `uploaded_by_username→users.username` | `nomor_sk`, `judul`, `kategori`, `file_path/name/hash`, `file_type/size`, pembuat | Arsip dokumen; `Dokumen_model:10` | Internal hingga sangat sensitif sesuai isi |
| `tbl_surat_setting` S | `id` | Jenis surat / counter | `jenis_surat`, `format_nomor`, `last_number`, `tahun_counter`, `reset_tahunan` | Penomoran persuratan | Internal |
| `tbl_surat_keluar` S | `id` | L: pembuat; penerima di tabel anak | `jenis_surat`, `nomor_surat`, `no_agenda`, `tanggal_surat`, `perihal`, `isi_surat`, identitas penandatangan, `status`, `created_by` | Arsip surat resmi; `Persuratan_model` | Pribadi/sangat sensitif sesuai surat |
| `tbl_surat_penerima` S | `id` | L: `surat_id→surat_keluar`; `identitas_id` polymorphic menurut `tipe_penerima` | `nama`, `pangkat_gol`, `jabatan`, `peran_tugas`, `detail_json` | Penerima guru/siswa/umum | Pribadi; `detail_json` harus diproyeksikan |
| `tbl_galeri` Q | Belum terverifikasi; lookup `id` | Pengunggah/referensi foto perlu verifikasi | `created_at`, konten galeri pada `Galeri_model` | Galeri sekolah | Pribadi/publik setelah kurasi |
| `tbl_panduan` Q | Belum terverifikasi; lookup `id` | Tidak ada FK terbukti | `judul`, `deskripsi`, `link`, `updated_at` | Panduan aplikasi | Internal |
| `tbl_web_profil` Q | Belum terverifikasi; lookup `id=1` | Tidak ada FK dibuktikan | `nama_kepsek`, `nip_kepsek`, `foto_kepsek`, `running_text`, `updated_at` | Profil sekolah; getter dapat membuat row default | Publik hanya yang dipublikasikan; NIP pribadi |
| `tbl_web_berita` Q | Belum terverifikasi; lookup `id/slug` | Penulis perlu verifikasi metadata | `status=publish`, `kategori`, `tanggal`, `slug`, `dibaca`, timestamps dan konten berita | Berita; view counter merupakan operasi tulis | Publik setelah rilis |
| `tbl_web_agenda` Q | Belum terverifikasi; lookup `id` | Tidak ada FK dibuktikan | `status`, `tanggal_mulai`, `created_at`, konten agenda | Agenda | Publik/internal sesuai publikasi |
| `tbl_web_banner` Q | Belum terverifikasi; lookup `id` | Tidak ada FK dibuktikan | `status`, `urutan`, `created_at`, konten banner | Beranda | Publik setelah rilis |
| `tbl_web_fasilitas` Q | Belum terverifikasi; lookup `id` | Tidak ada FK dibuktikan | `status`, `urutan`, informasi fasilitas | Informasi fasilitas | Publik setelah rilis |
| `tbl_web_prestasi` Q | Belum terverifikasi; lookup `id` | Tidak otomatis sama dengan reward siswa | `status`, `urutan`, konten prestasi terkurasi | Prestasi website | Publik setelah rilis; identitas siswa tetap dibatasi |
| `tbl_web_video` Q | Belum terverifikasi; lookup `id` | Tidak ada FK dibuktikan | `status`, `urutan`, tautan/konten video | Publikasi video | Publik setelah rilis |

Tabel log tidak disatukan dan tidak boleh menjadi konteks AI umum:

| Tabel / bukti | Primary key | FK / relasi | Field penting | Fungsi | Sensitivitas |
| --- | --- | --- | --- | --- | --- |
| `tbl_activity_logs` Q | Belum terverifikasi | Actor/role dari caller; FK belum dibuktikan | `role`, `action`, `description`, `username`, `nama_user`, `created_at` | Log plural melalui `Activity_log_model` | Pribadi/rahasia sesuai deskripsi |
| `tbl_activity_log` Q | Belum terverifikasi | L: `user_id→users.id`, `username`; guest dapat memakai ID 0 | `ip_address`, `user_agent`, `url`, `activity`, `created_at` | Helper singular hanya menulis bila tabel/kolom tersedia | Pribadi; URL dapat berisi parameter sensitif |
| `tbl_admin_log` Q | Belum terverifikasi | L: `admin_id→users.id` bila ID valid | `admin_nama`, `aksi`, `detail`, `waktu`, `ip_address` | Jejak penghapusan pelanggaran | Pribadi; detail memuat identitas/kejadian siswa |

Tidak ditemukan tabel antrean WhatsApp atau delivery log Fonnte khusus pada jalur `send_wa()` yang ditinjau. Gateway memakai nomor tujuan dan pesan dari modul sumber, request cURL sinkron, serta log file CI. Tidak adanya tabel pada source tersebut bukan bukti tidak ada tabel gateway pada server.

### 4.8 Sarana prasarana dan modul tambahan

Sumber S: [`202610030001_sarpras_foundation.sql`](../application/migrations/sql/202610030001_sarpras_foundation.sql). Dokumen migrasi menyatakan penerapan manual; **keberadaan tabel pada DB aktif tidak diverifikasi dalam audit ini**. Setiap tabel di bawah mempunyai PK `id`, FK audit `created_by/updated_by→users.id`, timestamps, dan FK **RESTRICT** sesuai DDL.

| Tabel | Primary key | FK fisik tambahan | Field penting / fungsi | Sensitivitas |
| --- | --- | --- | --- | --- |
| `sarpras_area` | `id` | `sekolah_id→tbl_sekolah.id` | Kode/nama area, status; induk hierarki sekolah | Internal |
| `sarpras_gedung` | `id` | `area_id→sarpras_area.id` | Kode/nama, `jumlah_lantai`, status | Internal |
| `sarpras_lantai` | `id` | `gedung_id→sarpras_gedung.id` | Kode/nama/nomor lantai, status | Internal |
| `sarpras_ruangan` | `id` | `lantai_id→sarpras_lantai.id`, `penanggung_jawab_id→tbl_guru.guru_id` | Kode/nama/jenis, kapasitas, luas, foto, `svg_id`, status | Internal; penanggung jawab pribadi |
| `sarpras_kategori_barang` | `id` | Hanya FK audit | Kode/nama kategori, status | Internal |
| `sarpras_barang` | `id` | `kategori_id→sarpras_kategori_barang.id` | Kode/nama, merk, tipe, satuan, spesifikasi | Internal |
| `sarpras_aset` | `id` | `barang_id→sarpras_barang.id`, `ruangan_id→sarpras_ruangan.id` | `kode_aset`, inventaris/seri, perolehan/harga/dana, kondisi, status, foto/QR | Internal keuangan/keamanan aset |
| `sarpras_riwayat_kondisi` | `id` | `aset_id→sarpras_aset.id`, `pemeriksa_id→users.id` | Kondisi, tanggal pemeriksaan, catatan/foto | Internal; pemeriksa pribadi |
| `sarpras_mutasi` | `id` | `aset_id→sarpras_aset.id`, `ruangan_asal_id/tujuan_id→sarpras_ruangan.id`, `petugas_id→users.id` | Tanggal mutasi, alasan/keterangan | Internal; petugas pribadi |

**Modul pengayaan** bersumber dari `Pengayaan_model` (Q); PK/FK fisik belum terverifikasi:

| Tabel | Primary key | Relasi logis | Field penting / fungsi | Sensitivitas |
| --- | --- | --- | --- | --- |
| `tbl_pengayaan_kelas` | Belum terverifikasi; lookup `id_pengayaan_kelas` | `id_guru→tbl_guru.guru_id` | `nama_kelas`, guru; master kelas tambahan | Internal/pribadi |
| `tbl_pengayaan_peserta` | Belum terverifikasi; lookup `id` | `id_pengayaan_kelas→kelas`, `id_siswa→tbl_siswa.nim` | Pasangan kelas–siswa; keanggotaan | Pribadi |
| `tbl_pengayaan_jadwal` | Belum terverifikasi; lookup `id_jadwal` | `id_pengayaan_kelas→kelas` | `tanggal`, `jam_mulai`; sesi pengayaan | Internal/pribadi |
| `tbl_pengayaan_absen` | Belum terverifikasi | `id_jadwal→jadwal`, `id_siswa→tbl_siswa.nim` | `waktu_scan`; kehadiran peserta | Pribadi |

**Alumni**: source menambah tracer/biodata alumni pada `tbl_siswa` (antara lain `is_alumni` dan informasi kelanjutan), bukan bukti ada tabel alumni mandiri. Riwayat pendidikan/pekerjaan dan kontak tetap pribadi.

**Artefak di luar domain sekolah**: `Pb`, `Wip`, `M_transaksi`, `M_pembayaran` menyebut banyak tabel produksi/percetakan seperti `tbl_pemesanan`, `tbl_produksi`, `tbl_konsumen`, `tbl_piutang`, `tbl_pembayaran`, stok dan rekening. `tbl_user` juga disebut pada jalur tertentu, sedangkan file `tbl_user.sql` justru mendeklarasikan `users`. Tidak ada dasar untuk menganggap seluruh nama ini bagian data sekolah yang aktif. Modul/artefak tersebut **dikeluarkan dari allowlist awal PatasAI** sampai pemilik aplikasi memverifikasi fungsi dan deployment-nya; tidak dihapus dalam audit.

### 4.9 Integritas relasi dan sumber kebenaran

1. Mayoritas hubungan sekolah merupakan JOIN logis, bukan FK fisik. Pada dump utama, FK eksplisit ditemukan di kelompok UKS; Sarpras mempunyai FK pada SQL terpisah. Jangan mengandalkan akhiran `_id` atau indeks biasa untuk membuktikan integritas.
2. Identitas siswa umumnya string. Beberapa tabel legacy memakai integer `nis/nim`, sementara ukuran varchar berbeda antar tabel; nol di depan dan konversi implisit dapat merusak relasi. DTO/tool harus memperlakukan NIM sebagai string tervalidasi.
3. `guru_id` bukan satu domain konsisten: jadwal memakai PK GTK, sedangkan writer materi/kuis dan sebagian presensi di Akademik menulis `session.user_id`. Adapter tidak boleh menggabungkan berdasarkan angka yang kebetulan sama.
4. `tbl_siswa.rombel_id` adalah kelas kini. Laporan historis harus memakai snapshot/`tbl_riwayat_kelas` dan tahun transaksi bila tersedia; JOIN ke kelas kini dapat memindahkan kejadian lama ke kelas baru.
5. `status`, tahun aktif, semester, hari sekolah, approval, dan definisi terlambat berbeda antar jalur. Tentukan definisi operasional per tool. Ketiadaan absen bukan otomatis alpa; jumlah row bukan otomatis jumlah siswa unik.
6. Ada migrasi manual, script root, dan auto-DDL runtime. Keberadaan deklarasi tidak membuktikan migration diterapkan; hasil metadata aktual harus menjadi prasyarat implementasi.

## 5. Modul yang Dapat Diintegrasikan

Tabel berikut mengaudit **jalur pengambilan data existing**, bukan daftar endpoint yang boleh langsung diberikan kepada model. Mayoritas tidak memeriksa otorisasi secara mandiri di level model.

| Modul | Controller / metode penting | Model / alur pembacaan | Temuan akses dan keputusan integrasi |
| --- | --- | --- | --- |
| Dashboard | `Dashboard::index()` hanya redirect; sumber utama `Home::index()`, `_load_admin_data`, `_load_siswa_data`, `_load_bk_data`, `_load_operator_data` | Banyak query langsung dan model siswa/guru/pelanggaran/nilai/jurnal/kantin | Role efektif menentukan cabang, guru umum juga dapat masuk agregasi admin. Buat proyeksi dashboard khusus; jangan menyalin seluruh array view |
| Siswa / biodata | `Siswa::index/detail/get_siswa_by_nim`, export dan modal | `Siswa_model`, `Pelanggaran_model::get_siswa` JOIN rombel, guru dan riwayat | `detail` memberi seluruh guru akses siswa; beberapa metode lain login-only. Profil untuk AI harus lebih sempit dan eksplisit |
| Wali kelas | `Walikelas::_get_my_rombel/index/progress_nilai/rekap_kehadiran/rekap_kesiangan` | `Guru_model`, `Raport_model`, query siswa/rombel/jurnal | Halaman utama memilih kelas tahun aktif, tetapi AJAX jurnal memakai NIM/ID tanpa memastikan kelas/penulis. Scope harus diperiksa ulang per request |
| Keterlambatan | `Surat::rekap_kesiangan/detail_kesiangan_kelas`, `Walikelas::rekap_kesiangan` | `Pelanggaran_model::get_kesiangan`, `get_rekap_kesiangan_per_kelas`, `get_detail_kesiangan_per_kelas`, `get_tren_kesiangan_bulanan` | Perbedaan ID 53 vs 53/111/112; normalisasi peristiwa dan periode diperlukan |
| Presensi sekolah | `Absensi::api_get_stats/rekap_absensi/api_search_siswa/get_all_descriptors` | `Absensi_model`: `get_all_absensi`, `get_absen_by_tanggal`, `get_statistik_absen_hari_ini` | Sejumlah endpoint publik untuk kiosk, termasuk pembacaan descriptor. Kiosk tidak boleh menjadi sumber akses AI |
| Pelanggaran | `Pelanggaran::rekap_pelanggaran/laporan_pelanggaran_reward/ajax_detail_siswa` | `Pelanggaran_model`, siswa/master/transaksi | Guard tidak seragam, constructor tanpa login. Hanya ringkasan terotorisasi; narasi dibatasi |
| Reward | `Reward::rekap_reward/detail_reward_siswa/approval` | `Reward_model`: transaksi dan pengajuan | Pengajuan milik siswa; approval guru/admin tidak otomatis terbatas kelas/binaan. Bedakan pending vs approved |
| BK / konseling | `Ekonseling::index/kasus/detail/siswa_binaan` dan `Home::_load_bk_data` | `Ekonseling_model::get_all_kasus/get_kasus_by_id/get_timeline`, query binaan langsung | Binaan terfilter pada daftar tertentu, tetapi daftar kasus/detail/timeline model tidak memeriksa ownership. Nonaktif untuk AI tahap awal |
| Akademik / jadwal | `Akademik::index/jadwal/detail_jadwal/rekap_absen` | `Jadwal_model`, `Absensi_mapel_model`, `Mapel_model` | Daftar guru terfilter; banyak metode detail/mutasi menerima jadwal tanpa ownership. Cek jadwal milik GTK serta keanggotaan siswa |
| Materi / e-learning | `Akademik::materi/respon_materi/lihat_respon_materi`, `Home::materi_siswa/buka_materi`, API Mobile | `Materi_model`, `tbl_materi_respon/selesai`, kelompok | Materi mengandung teks/file tidak terpercaya; jangan otomatis membaca lampiran/URL. Batasi status publikasi dan jadwal |
| Ujian / kuis | `Akademik::kuis/lihat_hasil_kuis/cetak_hasil_kuis`, `Home::kerjakan_kuis/submit_kuis` | `Kuis_model::get_hasil_by_kuis/siswa_can_access_kuis/get_remedial_status` | Memerlukan periode ujian, keanggotaan dan hasil final; kunci/token/urutan jawaban tidak diberikan ke AI |
| Live kuis | `LiveKuis::get_lobby_participants/get_answer_stats/check_status/result` | `LiveKuis_model`, `PusherClient` | Beberapa endpoint baca/kontrol sesi tanpa guard. Analisis harus dari hasil final terproyeksi, bukan endpoint live |
| Nilai dan raport | `Nilai::index/nilai_kelas`, `Akademik::rekap_nilai`, `Raport`, `Walikelas::progress_nilai` | `Nilai_model`, `Nilai_mapel_model`, `Raport_model` | Nilai legacy lebar berbeda dari nilai per jadwal; perhitungan deterministik di server dengan bobot yang benar |
| Kokurikuler / numerasi | `Kokurikuler::nilai/rekap_absen/rekap_numerasi/rekap_literasi` | `Numerasi_model`, query penugasan/jurnal/kuis | Ada `_get_assigned_rombels`, tetapi belum konsisten semua AJAX/writer. Scope mengikuti penugasan dan tahun |
| PPP / keputrian | `Absensi_ppp`, `Absensi_keputrian` | `Ppp_model`, `Keputrian_model` | Presensi/jurnal tersendiri; konstruktor model dapat CREATE TABLE. Minimalkan rincian agama/kegiatan pribadi |
| Ekstrakurikuler | `Ekskul::index/detail/monitoring_absen/riwayat_absensi`, `api/Ekskul` | `Ekskul_model` termasuk anggota, presensi, prestasi, proker, anggaran dan LPJ | Filter pembina pada daftar tidak menjamin akses detail/mutasi ekskul. Adapter perlu cek pembina atau anggota sah |
| Orang tua | `Orangtua::index`, `Home::index/switch_child` | Siswa, presensi, reward, pelanggaran dan nomor orang tua | Konvensi username dan shared phone belum cukup untuk scope keluarga; wajib validasi anak setiap kali |
| Jurnal siswa | `Jurnal_harian`, `Jurnal_ramadhan`: `get_jurnal_siswa_ajax/rekap/detail` | Model jurnal JOIN `users→siswa→rombel` | Rekap tertentu memfilter kelas wali; endpoint detail/AJAX staff lebih luas. Hanya indikator kelengkapan, bukan refleksi/foto pada fase awal |
| Portofolio / karya | `Portfolio::index/_get_history`, `Karya::index` | `Karya_model`, nilai/reward/pelanggaran/jurnal | Portfolio mengizinkan guru/admin melihat target NIM. Karya memerlukan status kurasi/publikasi |
| Perpustakaan | `Perpus::refresh_data/index` | `Perpus_model`: kunjungan masuk/keluar | Ringkasan kunjungan; tidak menyimpulkan peminjaman buku dari presensi |
| Piket / KBM | `Piket::jurnal`, `Kbm::monitoring` | `Piket_model`, `Kbm_model` | Ada jadwal piket, pengurus kelas dan `_is_kurikulum`; pembatasan ini perlu diterapkan juga pada query tool |
| Pemetaan / evaluasi | `Pemetaan`, `Pemetaan_admin`, `Evaluasi` | `Pemetaan_model`, `Evaluasi_model` | Profil minat dan komentar anonim berisiko tinggi. Fase awal dikecualikan atau agregat anonim minimum saja |
| Pengayaan | `Pengayaan` | `Pengayaan_model` | Kelas/peserta/jadwal/QR tersendiri; integrasi setelah penugasan dan field diverifikasi |
| UKS | `Uks`, `Api_Uks::cari_siswa` | `Uks_model` | Data kesehatan dikecualikan; pencarian siswa terautentikasi tidak melindungi semua halaman UKS |
| PILKETOS | `Pilketos::hasil/get_stats/laporan_pemilih` | `Pilketos_model` | Hanya hasil publik/agregat sesuai masa rilis; hubungan pemilih–calon dan aktivitas pemilih tidak diintegrasikan |
| Kantin / e-money | `Kantin`, `Emoney`, `Web` | `Kantin_model`, `Emoney_model` | Keuangan individual bukan cakupan awal assistant akademik; katalog terpublikasi dapat menjadi sumber terpisah |
| Dokumen / persuratan | `Dokumen`, `Persuratan` | `Dokumen_model`, `Persuratan_model` | Tidak semua SK/surat layak menjadi retrieval corpus; klasifikasi dan otorisasi per dokumen diperlukan |
| Website / pengumuman | `Web`, `Pengumuman`, `Pwa::pengumuman` | `Web_model`, `Pengumuman_model` | Kandidat integrasi paling ringan setelah status publikasi dan `target_level` dipenuhi |
| Sarpras | `sarpras/Module::index` | Model `sarpras/*` tersedia | Controller saat ini gerbang halaman persiapan, belum endpoint CRUD/dashboard data. Jangan menganggap permission konfigurasi berarti fitur sudah terpasang |

Prioritas awal yang disarankan: profil minimal diri sendiri, ringkasan presensi/keterlambatan/reward diri, materi terpublikasi sesuai jadwal, dan agregat kelas/sekolah yang berizin. Konseling, kesehatan, biometrik, keuangan individual, pesan privat, serta suara pemilihan tidak termasuk cakupan awal.

## 6. Existing Permission System

### 6.1 Mekanisme yang ditemukan

Ada tiga mekanisme yang berjalan berdampingan:

1. **Level dan role session**: pengecekan `user_id/username`, `level`, `roles`, `current_role`, `is_bk` di controller; cabang Home memakai role efektif. Tidak ada satu definisi CRUD permission lintas modul.
2. **Visibilitas menu**: `head.php:987–1070` memecah CSV `akses_role` dari `tbl_menu/tbl_submenu`, mempertimbangkan `is_active` dan role aktif. `guru_umum` dipetakan ke `guru`. Ini menyembunyikan navigasi; tidak mencegah request URL langsung.
3. **Policy Sarpras lokal**: `Sarpras_access::resolve/can/require_permission` membaca akun/role DB terkini, membatasi level staff, menolak ketika pemeriksaan gagal, dan mempunyai izin granular. `require_role_form()` juga memeriksa POST dan token form untuk dua jalur pengaturan role GTK di `User`. Pola ini dapat diadaptasi untuk PatasAI tanpa mengubah sistem login global pada STEP 1.

### 6.2 Matriks hak akses existing berdasarkan source

Legenda: **Y** = guard role mengizinkan jalur yang disebut; **S** = ada pembatasan objek/konteks pada jalur tersebut; **L** = hanya memerlukan login, tidak ada pembatas role/objek memadai; **G** = guard autentikasi/role tidak terlihat pada jalur itu; **N** = ditolak eksplisit; **—** = aksi tidak tersedia/tidak dibuktikan pada jalur yang dicantumkan. `L/G` adalah **temuan kelemahan**, bukan hak bisnis yang disetujui. Nilai ini tidak menjamin request berhasil pada DB aktif.

Role `guru` pada tabel adalah `users.level`; role tambahan seperti walikelas/BK/kepsek tidak otomatis memenuhi guard yang hanya memeriksa `level`. Baris generik “semua akun login” juga berlaku bagi siswa/orang tua/operator pada jalur yang hanya memeriksa login. Bila suatu jalur tidak diaudit penuh, dicatat di catatan dan tidak diasumsikan aman.

| Role | Modul / jalur | Read | Create | Update | Delete | Catatan |
| --- | --- | --- | --- | --- | --- | --- |
| Current role admin group / kepsek / wakasek | Dashboard Home | Y | — | — | — | Cabang `is_admin` dan `_load_admin_data`; otoritas role dari session, bukan pemeriksaan DB ulang |
| `guru_umum` / `guru` efektif | Dashboard Home guru | Y | — | — | — | UI guru tetap memakai banyak data dari `_load_admin_data`; role guru bukan batas sekolah yang ketat |
| `bk` sebagai current_role | Dashboard Home BK | S* | — | — | — | Binaan difilter pada sebagian query; *scope kosong/guru tidak terselesaikan dapat melewati filter tertentu |
| `operator` / `kantin` efektif | Dashboard Home operator | Y | — | — | — | Cabang `_load_operator_data`; tidak berarti boleh membaca data semua modul |
| `administrator` | Pengaturan sekolah/menu/role master | Y | Y | Y | Y | `Pengaturan::__construct`, metode CRUD; bukan assignment role pengguna otomatis |
| `admin`, `superadmin` | Pengaturan | Y | Y | Y | Y | Diizinkan guard lokal Pengaturan; keberadaan level DB belum terverifikasi |
| `administrator` | Akun admin dan aktivasi/reset akun | Y | Y | Y | Y | `User::admin/tambah_admin/update_admin/hapus_admin`, aktivasi/reset; penghapusan diri ditolak |
| `administrator` | Assignment role GTK melalui `User` | Y | Y | Y | — | `simpan_guru/update_guru` menggunakan `Sarpras_access::require_role_form`, akun aktif, POST dan token |
| Selain `administrator` | Assignment role GTK melalui dua form `User` | — | N | N | — | `manage_roles` hanya bypass administrator pada konfigurasi Sarpras saat ini |
| Semua akun login | Daftar akun siswa/guru/orangtua | L | — | — | — | `User::siswa/guru/orangtua` hanya cek user_id, query guru mengambil `users.*` untuk view; perlu pembatasan proyeksi |
| Semua akun login | Daftar/filter log aktivitas | L | — | — | — | `Activity_log::index`, constructor hanya login; isi log memerlukan izin administratif tersendiri untuk AI |
| `administrator`, `guru` | Detail/raport siswa dan edit form/RFID | Y | — | Y | — | `Siswa::detail/edit/proses_update_rfid`; guru detail tidak dibatasi kelas/binaan |
| `siswa` | `Siswa::detail(nim)` | S | — | — | — | Hanya target sama dengan username pada metode detail |
| `orangtua`, `operator` | `Siswa::detail(nim)` | N | — | — | — | Tidak mendapat cabang allow pada metode ini; berbeda dari dashboard orang tua |
| Semua akun login | Daftar, endpoint CRUD dasar siswa | L | L | L | L | `Siswa::index/tambah_siswa/update_siswa/hapus_siswa` tidak mempunyai guard role tambahan yang sepadan; validasi data bukan otorisasi |
| `administrator` | Kelulusan/aktifkan massal dan import/export siswa | Y | Y | Y | — | Guard khusus pada `proses_luluskan*`, `proses_aktifkan`, `import/export_siswa_excel` |
| Semua akun login | Master guru web | L | L | L | L | `Guru` constructor cek username; CRUD harus dipisahkan dari kemampuan AI |
| Guest / role apa pun | Daftar rombel, rekap, `aksi_tambah` | G | G | — | — | `Rombel` constructor tanpa guard; daftar/tambah tanpa cek role eksplisit |
| `administrator` | Edit/BK/anggota/kenaikan/hapus rombel | Y | Y | Y | Y | Guard lokal metode mutasi yang bersangkutan; tidak memperbaiki jalur daftar/tambah |
| `administrator`, `guru`, `admin` | Daftar jadwal Akademik | Y | — | — | — | Daftar guru umumnya difilter `guru_id`; role aktif juga memengaruhi mode |
| `administrator` | Master mapel/jadwal | Y | Y | Y | Y | `simpan/delete_mapel`, `simpan/delete_jadwal`, `generate_siswa` |
| `guru` | Master mapel/jadwal | S | N | N | N | Baca daftar jadwal sendiri; mutasi master mengharuskan administrator |
| `administrator`, `guru` | Rekap absensi/nilai, materi, kuis per jadwal | Y | — | Y | Y | Guard level pada berbagai halaman/aksi tertentu; kepemilikan jadwal/kuis tidak konsisten |
| Guest / role apa pun | Sejumlah writer Akademik | G | G | G | G | Contoh `simpan_nilai`, `simpan_materi/update_materi/delete_materi`, `simpan_kuis/delete_kuis`, `simpan_soal`; constructor tanpa guard, jangan diwarisi |
| `siswa` | Materi, respon, kuis melalui Home | S | S | S | — | Target siswa dari session, sebagian akses kuis lewat `siswa_can_access_kuis`; keanggotaan/jadwal tiap jalur tetap perlu uji khusus |
| Semua akun login | Nilai legacy melalui `Nilai` | L | L | L | L | Constructor cek username; `simpan/hapus` tanpa role/kelas. Import terpisah dibatasi guru/admin |
| `administrator`, `guru` | Import nilai legacy | Y | Y | Y | — | `Nilai::proses_import`, belum merupakan batas per kelas |
| Guest / role apa pun | Presensi kiosk/descriptor/pencarian | G | G | G | — | `Absensi` tanpa guard global; sejumlah endpoint memang publik untuk kiosk; bukan hak baca siswa untuk AI |
| Semua akun login | Surat izin/keterlambatan web umum | L | L | L | — | `Surat` constructor login kecuali daftar public methods; beberapa aksi approval punya cek lokal tambahan |
| Guest | Pengajuan izin public/RFID | G | G | — | — | Public methods disengaja di Surat; tidak menjadi sumber data AI |
| `administrator`, `admin`, `superadmin`, `operator` | Jadwal piket | Y | Y | Y | Y | `Piket::jadwal/simpan_jadwal` mengganti jadwal; cek assignment aksi lain belum seragam |
| Guru petugas piket | Halaman jurnal piket | S | — | — | — | Jadwal hari ini diperiksa pada halaman jurnal; bukan bukti semua writer memakai guard sama |
| `administrator` | Master pelanggaran | Y | Y | Y | Y | `tambah_pelanggaran/update/hapus_master` |
| Guest / role apa pun | Rekap dan simpan kejadian pelanggaran | G | G | — | — | Constructor Pelanggaran tanpa guard; `simpan_pelanggaran` memakai username session sebagai pencatat tetapi itu bukan guard |
| `administrator`, `admin`, `superadmin` | Hapus/reset kejadian pelanggaran | Y | — | — | Y | Guard lokal `hapus_pelanggaran/reset_pelanggaran_siswa` |
| `administrator` | Master reward dan hapus reward siswa | Y | Y | Y | Y | Guard master `tambah/update/delete`, hapus transaksi admin |
| Semua akun login | Rekap dan catat reward langsung | L | L | — | — | `simpan_reward` tidak membatasi role selain login |
| `siswa` | Pengajuan reward | S | S | — | — | Username dari session; hanya level siswa |
| `administrator`, `guru` | Approval/reject reward | Y | — | Y | — | Guard level; target pengajuan tidak selalu dibatasi wali/BK |
| Semua akun login | Poin pelanggaran/reward kelas | L | L | — | — | `Pelanggaran_kelas::index/simpan` hanya login |
| `administrator` | e-Konseling | Y | Y | Y | — | Daftar/detail/kasus/timeline; tidak ditemukan endpoint delete pada controller yang dibaca |
| Guru mapel berisi BK/konseling/bimbingan | e-Konseling | Y | Y | Y | — | Guard constructor berbasis teks mapel. Daftar binaan S, tetapi `kasus/detail/update_tahap` tidak memeriksa binaan/penulis |
| Guru hanya ber-role `bk` tanpa mapel cocok | e-Konseling | N | N | N | — | Role login/is_bk saja tidak memenuhi guard mapel controller ini |
| Guru bukan BK, siswa, orangtua, operator | e-Konseling | N | N | N | — | Ditolak constructor; akses BK melalui Home dapat berbeda |
| Guru wali kelas | Halaman utama/rekap Walikelas | S | — | — | — | `_get_my_rombel` memilih rombel tahun aktif |
| Guru / administrator / admin / pemilik role walikelas | AJAX jurnal Walikelas | L | L | L | L | Guard constructor menerima kelompok ini; NIM/ID pada get/simpan/edit/hapus jurnal tidak dipastikan anggota kelas/penulis |
| `kepsek` sebagai level, `administrator`, `admin`, `superadmin` | Dashboard `Kepsek` | Y | — | — | — | Guard level saja; hasil agregat sekolah |
| `guru` hanya ber-role `kepsek` | Dashboard `Kepsek` | N | — | — | — | Berbeda dari Home yang membaca current_role dan Kbm yang memeriksa roles |
| `wakasek`, `kurikulum`, `kepsek`, admin group pada level/roles yang diterima | Monitoring KBM | Y | — | Y | — | `Kbm::_is_kurikulum`; aksi pengurus kelas diperiksa terpisah |
| Siswa KM/sekretaris | Pelaporan KBM | S | S | S | — | Kelas dari assignment pengurus; tidak memberi hak baca seluruh data kelas |
| Semua akun login | Detail ekskul | L | — | — | — | `Ekskul::detail` tidak menerapkan filter pembina dari halaman daftar |
| `administrator` | Master/lock ekskul | Y | Y | Y | Y | `tambah/edit/hapus/toggle_lock/set_lock_all` |
| `guru`, `administrator` | Anggota/proker/anggaran/LPJ/prestasi ekskul | Y | Y | Y | Y | Guard level banyak metode; tidak seragam memeriksa pembina unit target |
| `siswa` | Pendaftaran dan presensi ekskul | S | S | — | S | Pengguna dari session; aturan daftar/lock/sesi QR; hapus pendaftaran sendiri |
| `orangtua` | Riwayat absensi ekskul | S* | — | — | — | `active_anak`/konvensi username; *scope keluarga belum tervalidasi memadai |
| `siswa` | Dashboard/portofolio sendiri | S | — | — | — | Portfolio memaksa non-guru/admin ke username sendiri |
| `guru`, `administrator` | Portofolio target siswa | Y | — | — | — | Portfolio tidak mensyaratkan guru mengajar/wali/BK target |
| `orangtua` | Dashboard anak di Orangtua/Home | S* | — | — | — | *Konvensi akun dan switch_child belum cukup melindungi hubungan anak |
| Semua akun login | Karya terkurasi | L | — | — | — | Status/filter di Karya perlu dipertahankan; login bukan izin semua sumber respon |
| `guru`, `administrator`, `admin`, `superadmin` | Kurasi karya | Y | Y | Y | Y | Guard staff lokal; ownership materi/kelas belum seragam |
| Semua akun login | Jurnal harian/Ramadhan pribadi | S | S | — | — | User_id dari session pada input; tidak memberi AI akses refleksi otomatis |
| `guru`, `administrator`, `operator` | Rekap/detail/approval jurnal | Y | — | Y | — | Beberapa rekap filter kelas wali, tetapi detail/AJAX staff dan approval tidak semuanya seketat rekap |
| `administrator` | Hapus jurnal siswa | Y | — | — | Y | `delete_ajax` kedua controller |
| `administrator` | Penugasan kokurikuler | Y | Y | — | Y | Guard level pada penugasan/simpan/delete |
| Guru koordinator / administrator | Rekap numerasi/literasi/kelola kuis koku | S | Y | Y | Y | `_is_koordinator_any`, `_get_assigned_rombels`; uji pembatasan per target tetap diperlukan |
| Semua akun login | AJAX jurnal mingguan/hapus jurnal koku | L | L | L | L | Tidak memakai guard koordinator/kelas yang sama; `is_ajax_request` bukan otorisasi |
| `administrator`, `admin_perpus`, `guru` | Perpustakaan kunjungan | Y | Y | Y | — | Guard level constructor; scan mengubah status kunjungan |
| `siswa` | Pemetaan/kuesioner | S | S | S | — | Identitas siswa dari session pada alur utama |
| `administrator`, `guru` | Administrasi pemetaan | Y | Y | Y | Y | Guard constructor; hasil minat tetap sensitif |
| `siswa` | Isi evaluasi guru | S | S | — | — | Evaluasi dan log partisipasi terpisah; anonim tidak boleh dibuka lewat AI |
| `administrator`, `admin`, `superadmin`, `kepsek` | Rekap/komentar evaluasi | Y | — | — | — | Guard level pada index/komentar |
| Semua akun login | PILKETOS calon/vote | L | S | — | — | Login, token session, waktu buka, kandidat valid, cek pernah memilih; eligibility level tidak seragam |
| `administrator` | Admin PILKETOS | Y | Y | Y | Y | `require_admin`; hasil juga menerima admin/superadmin pada metode tertentu |
| Guest / role apa pun | Sebagian endpoint live kuis | G | — | G | — | Contoh `get_lobby_participants/start_quiz/next_question/end_quiz`; halaman host terpisah ber-guard |
| Guest / role apa pun | Dashboard/daftar/cetak kunjungan UKS | G | — | — | — | `Uks` constructor tidak cek login; metode baca utama tanpa guard yang sepadan |
| `administrator`, `admin_uks` | Input kunjungan/obat/stok UKS | Y | Y | Y | Y | Delete terbukti pada master obat, bukan semua rekam kesehatan |
| `administrator`, `kasir` | Topup e-money | Y | Y | Y | — | Guard lokal; bukan otoritas atas data akademik/BK |
| `administrator`, `operator`, `kasir`, `kantin` | Kelola kantin/barang/stok | Y | Y | Y | Y | Guard lokal CRUD kantin |
| `siswa` | Keranjang/checkout kantin | S | S | S | S | Identitas session dan keranjang sendiri; transaksi finansial tidak diberikan kepada AI |
| Staff yang diizinkan Persuratan | Arsip/buat/edit/hapus surat | Y | Y | Y | Y | Level administrator/admin/operator/guru/piket/superadmin/kepsek; tidak ada pembatas per isi surat seragam |
| `administrator`, `operator` | Unggah dokumen sekolah | Y | Y | — | — | `Dokumen::tambah`; baca dokumen memerlukan klasifikasi sendiri |
| `administrator` | Hapus dokumen sekolah | Y | — | — | Y | Guard lokal `Dokumen::hapus` |
| `administrator` aktif | Gerbang Sarpras | Y | — | — | — | `view`, DB terkini; route CRUD belum diimplementasikan di controller Module |
| `admin_sarpras` | Gerbang Sarpras | S | — | — | — | Config memberi manage_master/create/update/move/condition, tetapi bukan bukti endpoint tersedia |
| `petugas_sarpras` | Gerbang Sarpras | S | — | — | — | Config: view/create_asset/update_condition; hanya view tersedia pada gerbang |
| `viewer_sarpras` | Gerbang Sarpras | S | — | — | — | Config hanya view; level staff/akun aktif wajib |
| Tanpa role Sarpras / siswa / orangtua | Gerbang Sarpras | N | — | — | — | Ditolak resolver; guru biasa tidak otomatis mendapat view |
| Semua akun login | PWA subscription sendiri | S | S | S | S | POST + token `X-PWA-CSRF`, subscription dikaitkan ke session user |
| Guest / role apa pun | PatasAI existing `index/ask/analyze_data` | G | — | — | — | `ask` juga mengirim request eksternal dan memuat konteks sekolah; tidak boleh dijadikan jalur baru tanpa hardening |

Tidak ada permission global bernama “Read/Create/Update/Delete” di tabel role yang dapat diekspor otomatis menjadi matriks lengkap. Konfigurasi menu aktual, variasi role dinamis dari master hak, dan deployment dapat menambah variasi; matriks ini dibatasi pada jalur source yang dijelaskan.

### 6.3 Kesenjangan yang memengaruhi PatasAI

- Tidak boleh menafsirkan “menu terlihat”, “guru”, “administrator”, atau “sudah login” sebagai izin membaca semua data siswa ke provider AI.
- Pembatasan pada halaman daftar sering tidak diulang pada detail, AJAX, export, atau writer. Contoh nyata: daftar binaan BK terfilter, tetapi `Ekonseling_model::get_all_kasus/get_kasus_by_id/get_timeline` tidak menerima scope actor.
- Filter `where_in` yang hanya ditambahkan jika daftar binaan tidak kosong dapat berubah menjadi pembacaan global ketika kosong, misalnya sebagian hitungan `_load_bk_data`. PatasAI wajib mengembalikan kosong/deny untuk scope kosong.
- Perubahan role/aktif tidak otomatis tercermin di seluruh session. Identitas dan scope PatasAI harus diambil ulang dari sumber server yang berlaku.
- Perbedaan `guru_id/users.id`, role aktif vs level, dan penentuan wali/BK berdasarkan heuristik mapel harus diselesaikan dalam kontrak akses sebelum tool dibuka.

## 7. Sensitive Data

| Kelompok | Contoh sumber/field | Aturan yang direkomendasikan untuk AI |
| --- | --- | --- |
| Rahasia autentikasi/integrasi | Semua password/hash, API key, bearer/session/CSRF token, encryption key, Pusher secret, Fonnte token, push `auth/p256dh/endpoint`, token kuis/sesi | **Selalu dilarang** dari prompt, output tool, retrieval, cache, transcript dan log AI; gunakan secret hanya pada transport server yang membutuhkannya |
| Biometrik/identitas mesin | `face_descriptor`, RFID, QR identitas, foto presensi, descriptor endpoint kiosk | **Selalu dikecualikan dari tool PatasAI**; tidak diperlukan untuk ringkasan belajar/presensi |
| Konseling | Kasus/timeline BK, home visit, SP, catatan wali, lampiran, pengungkapan keluarga | Nonaktif untuk fase awal; kelak perlu capability khusus, tujuan eksplisit dan scope binaan; ringkasan minimal, bukan teks mentah |
| Kesehatan | Keluhan, diagnosa, tindakan, obat individu, alasan izin sakit dan bukti medis | Nonaktif pada assistant umum; pisahkan dari statistik hadir/izin |
| Identitas pribadi siswa/GTK | NISN, NIP lengkap, tanggal/tempat lahir, alamat, agama, kontak, biodata, foto | Profil minimal saja, field per tujuan dan role; utamakan referensi opaque/pseudonim sebelum provider eksternal |
| Orang tua / keluarga | Nama ayah/ibu, `no_hp_ortu`, alamat/kondisi keluarga dan saudara | Tidak diberikan ke AI umum; kesamaan nomor telepon tidak mengesahkan hubungan anak |
| Akademik individu | Nilai, jawaban, remedial, diskualifikasi, hasil pemetaan, ranking | Hanya diri sendiri atau pihak dengan scope akademik yang disetujui; model tidak memutuskan sanksi/kelulusan |
| Keamanan ujian | Kunci, bank soal belum rilis, token, PIN, jawaban siswa lain, urutan soal | Jangan diberikan kepada siswa melalui AI; analisis guru hanya pada agregat/hasil yang sudah dirilis sesuai kebijakan |
| Data antar siswa | Profil/nilai/pelanggaran siswa lain, daftar nama dengan label risiko, perbandingan individu | Tolak akses silang; agregat kelas disaring dan memakai ambang kelompok minimum |
| Keuangan | Saldo/topup/transaksi/konsumsi, bukti pembayaran, infak | Dikecualikan fase awal; angka agregat pun perlu tujuan/izin khusus |
| Jurnal/refleksi | Ibadah, kebiasaan, foto, tautan sosmed, catatan refleksi dan guru | Hanya kelengkapan/indikator yang disetujui; jangan mengirim seluruh teks/foto |
| Pesan privat/evaluasi | DM, balasan guru, komentar evaluasi anonim, timestamp partisipasi | Dikecualikan; jangan mencoba identifikasi penulis anonim |
| Suara PILKETOS | `user_id/username→candidate_id`, log aktivitas vote | **Selalu dilarang untuk konteks AI umum**, termasuk log yang mengungkap pilihan; hasil agregat sesuai publikasi saja |
| Dokumen/berkas | Surat, stempel/tanda tangan, SK internal, bukti prestasi/izin/LPJ | Klasifikasi per dokumen; jangan membuka file hanya karena path diketahui/tersedia di uploads |
| Operasional keamanan | Log IP/user agent/URL, dump SQL, backup, debug output, struktur kredensial, aset/nomor seri | Tidak menjadi corpus AI; log akses hanya untuk petugas berwenang |

**Paparan rahasia yang teridentifikasi:** API key literal di `PatasAI.php` dan token literal di `wa_helper.php`; keduanya sengaja tidak direproduksi. Kode transport keduanya menonaktifkan verifikasi TLS pada jalur yang ditinjau. Sebelum integrasi baru, pemilik sistem perlu meninjau validitas/paparan dan merotasi kredensial yang masih berlaku, memindahkannya ke konfigurasi rahasia server, serta mengaktifkan verifikasi TLS. Tidak ada rotasi atau perubahan konfigurasi dilakukan pada STEP 1.

Pembatasan harus terjadi **sebelum data masuk model**. Instruksi prompt “jangan bocorkan data” dan penyamaran hasil setelah model menerima data tidak cukup melindungi data mentah yang sudah dikirim.

## 8. Existing API / Service

| Kapabilitas | Status | Bukti dan batas penggunaan |
| --- | --- | --- |
| API HTTP JSON | Ada | `application/controllers/api/Mobile.php`, `api/Guru.php`, `api/Ekskul.php`: login/dashboard/profil, jadwal, siswa, materi, kuis, jurnal, ekskul dan izin; `Api_Uks::cari_siswa` |
| REST API formal | Parsial | JSON HTTP/CORS dan metode CRUD tersedia, tetapi tidak ditemukan kontrak OpenAPI/versioning/resource routing standar yang menyeluruh di source aplikasi. Banyak operasi berbasis nama metode; jangan menyebutnya REST aman siap dipakai AI |
| AJAX endpoint | Banyak | `Home::search_siswa_ajax/ajax_piket_detail`, `Pelanggaran::ajax_detail_siswa`, `Walikelas::get_jurnal_ajax`, `Akademik::*ajax`, `Ekskul::get_absen_realtime`, Kokurikuler, PWA |
| Autentikasi API | Lemah pada jalur mobile | Bearer Base64 JSON tanpa verifikasi kriptografis; CORS `*`. CORS bukan batas otorisasi server |
| Service layer | Belum menjadi pola standar | Library `Pwa_push`, `PusherClient`, `Sarpras_access`, Dompdf mempunyai tanggung jawab spesifik; tidak ditemukan service domain umum untuk akses data siswa lintas modul |
| Repository layer | Tidak ditemukan sebagai lapisan standar aplikasi | CI models menggabungkan query, CRUD, agregasi dan sebagian DDL; jangan menganggap setiap model adalah repository read-only |
| Helper | Ada | Helper CI standar; custom `activity_helper.php`, `wa_helper.php` |
| Middleware/filter permission global | Tidak ditemukan | `enable_hooks=FALSE`, `application/hooks/` dan `application/core/` tanpa guard khusus, kebanyakan class extends langsung `CI_Controller`. Ada guard lokal controller dan `Sarpras_access` |
| Logging framework | Ada | `log_threshold=4`, `application/logs`, `log_message`, sebagian `error_log`; log bisa berisi data siswa/provider |
| Activity audit | Ada tetapi tidak seragam | `Activity_log_model→tbl_activity_logs`; helper singular bersyarat. Helper `log_activity($aktivitas='')` hanya mendefinisikan satu argumen, sementara Auth mengirim beberapa argumen; jangan mengasumsikan description/actor tambahan tersimpan |
| Logging sensitif | Ditemukan | PILKETOS mencatat pemilih dan calon serta nilai token pada gagal CSRF; WA mencatat response debug. Jangan memasukkan log existing ke konteks AI |
| Queue/job | **Ada untuk PWA** | `tbl_pwa_queue`, `Pwa_model::enqueue/pending/retry/complete`; `Pwa::send()` CLI-only dengan file lock; retry exponential, attempts <5. Komentar worker meminta PHP 8.2+, berbeda dari CLI XAMPP yang diperiksa |
| Scheduler umum | Belum dibuktikan aktif | Ada instruksi cron worker PWA; konfigurasi cron/deployment proses tidak diperiksa. Tidak ditemukan sistem job umum lintas domain pada source yang ditinjau |
| WhatsApp Gateway | Ada, sinkron | `send_wa(target,message)` POST ke Fonnte; timeout `0`, TLS verification dinonaktifkan. Tidak ada queue khusus yang teridentifikasi di helper |
| Realtime | Ada | `LiveKuis` memakai `PusherClient`; sejumlah UI memakai polling. Bukan jalur analisis data yang sudah terotorisasi otomatis |
| Endpoint AI existing | Ada | `PatasAI::ask()` membangun prompt dari `_get_erp_context()`, meminta `prompt` melalui POST atau GET, lalu cURL ke provider; tidak memakai controlled function calling |
| Migration | Campuran | SQL manual root dan Sarpras, serta `dbforge`/DDL runtime di model/controller. Jangan memanggil endpoint setup/migrate/check/debug saat audit baca |

### Audit khusus implementasi PatasAI yang sudah ada

Di [`PatasAI.php`](../application/controllers/PatasAI.php), sekitar baris 6–8 ada konfigurasi key/endpoint literal, baris 57 menonaktifkan `CURLOPT_SSL_VERIFYPEER`, `_get_erp_context()` mulai sekitar baris 80, dan `ask()` sekitar baris 348. Konteksnya mencakup jumlah siswa/guru, daftar guru, estimasi kelahiran/pensiun dari NIP, pelanggaran/reward terakhir dengan nama, serta PPP. Pemilihan konteks menggunakan kata kunci prompt, bukan permission actor.

Temuan: constructor tidak memeriksa login; `ask/analyze_data` tidak memeriksa role/scope; konteks dapat lintas siswa; credential berada di source; GET prompt dapat masuk URL/log; error mengembalikan `debug_info`; query mengacu tabel/kolom yang berbeda dari dump (`tbl_absensi`, komponen nilai), dan definisi aktif `status != 2` berbeda dari alur siswa lain. `analyze_data()` juga mempunyai data demonstrasi domain percetakan, sehingga bukan bukti analisis sekolah yang valid.

Tidak terlihat AI menjalankan SQL hasil generasi model pada controller ini; SQL-nya ditulis developer. Namun ini **tetap tidak aman untuk dijadikan fondasi akses berbasis hak user** karena pembacaan dan pengiriman konteksnya tidak diberi scope. Semua jalur tersebut dipertahankan apa adanya sesuai batas STEP 1.

## 9. Risiko Integrasi AI

Prioritas berikut adalah penilaian risiko dari source, bukan klaim eksploitasi atau insiden pada deployment aktif.

| Prioritas | Risiko | Bukti / dampak | Pengendalian yang direkomendasikan untuk tahap berikutnya |
| --- | --- | --- | --- |
| P0 | Konteks sekolah terkirim tanpa identitas/permission | Controller PatasAI existing tanpa guard; nama pelanggaran/reward lintas siswa | Gerbang AI wajib auth dan scope; perlakukan jalur existing sebagai temuan terpisah yang harus ditangani sebelum rollout |
| P0 | Pemalsuan identitas/role API | Token Base64 tanpa signature/expiry tervalidasi | PatasAI awal memakai session web yang diverifikasi DB; integrasi mobile menunggu token autentik yang tervalidasi server |
| P0 | Akses lintas objek / IDOR | Banyak detail/AJAX menerima NIM, kelas, kasus, jadwal, ekskul tanpa cek ownership | Policy server per objek dan query yang sudah dibatasi; scope kosong menghasilkan deny/kosong |
| P0 | Peningkatan hak melalui registrasi | Level dari POST di `do_register` | Tinjau/hardening jalur registrasi sebagai pekerjaan terpisah sebelum membuka AI multi-role |
| P0 | Rahasia dan transfer tidak terlindungi | Key literal; TLS verify off di AI/WA | Rotasi bila berlaku, secret server, TLS valid, error tersanitasi |
| P0 | Konseling/biometrik/kesehatan/vote ikut terbawa JOIN | Data khusus tersedia dekat profil siswa dan log | Denylist keras dan proyeksi allowlist sebelum provider; modul tersebut off pada fase awal |
| P1 | Hak menu disalahartikan sebagai izin data | CSV menu terpisah dari guard endpoint | Capability AI sendiri, tanpa memperluas hak existing; mengatasi konflik secara deny-by-default |
| P1 | Role dicabut tetapi session masih menyimpan akses | Session roles/current_role, verifikasi DB hanya lokal tertentu | Reload akun aktif dan assignment setiap request/tool, serta pemeriksaan ulang sebelum hasil disajikan |
| P1 | Orang tua melihat anak lain | `switch_child` tanpa verifikasi hubungan; saudara via nomor HP | Binding keluarga terverifikasi; jangan menerima actor/anak sah dari prompt/parameter semata |
| P1 | DDL/tulisan terselubung pada operasi baca | Auto-migration pada `Siswa_model`, `Kuis_model`, Akademik, jurnal, Perpus; `Web_model::get_profil()` dapat insert default dan pembukaan berita menaikkan counter | Read model baru tanpa constructor/getter mutasi, principal DB SELECT-only, tidak memanggil controller/model ber-efek samping |
| P1 | Statistik salah, duplikat, atau fallback melebar | Presensi/izin/ekskul ganda, ID terlambat berbeda, user/guru ID ambigu, kelas kini vs histori; `Siswa_model::get_absen_by_user_username_range()` pada catch mengembalikan `get('tbl_absen')` tanpa filter | Kontrak sumber kebenaran per tool, deduplikasi, unit/timezone/periode/provenance; kegagalan query tidak boleh menjadi akses global |
| P1 | Prompt injection dari materi/teks database | Jawaban, refleksi, pesan, dokumen dan URL adalah input tak terpercaya | Perlakukan isi sebagai data; tidak dapat mengubah policy/tools; tidak mengikuti instruksi/URL dalam data; tanpa shell/HTTP bebas |
| P1 | Cross-user cache/history/retrieval leakage | Cache dashboard/ranking dan kemungkinan chat menyimpan data dari scope berbeda | Cache per actor/scope/policy/periode; cek izin ulang saat replay; tidak memakai retrieval global siswa |
| P1 | CSRF/penyalahgunaan kuota | CSRF global off, AI endpoint menerima GET; rate limit tidak terlihat | AI POST JSON dengan CSRF, batas ukuran, timeout, rate/cost/token budget per akun, concurrency limit |
| P1 | Dump/debug/berkas root terbuka | Dump SQL, ZIP, APK, script setup/debug di webroot; rewrite melewati file yang ada | Verifikasi pembatasan web server/deployment; keluarkan artefak sensitif dari permukaan publik pada pekerjaan terpisah |
| P1 | Informasi sensitif di log | Vote, token gagal CSRF, debug provider/WA, detail siswa di error_log | Audit logging tersanitasi; jangan simpan raw prompt/tool result default |
| P1 | XSS / link berbahaya dari jawaban model | `ai_chat.php:144–155` memakai `marked.parse(text)` lalu `innerHTML`; sanitizer tidak teridentifikasi pada jalur itu | Escape/sanitasi renderer, allowlist link, tidak menjalankan script/HTML aktif |
| P2 | Hallucination dan pelabelan siswa | Nilai/pelanggaran dapat ditafsirkan sebagai diagnosis atau prediksi deterministik | Perhitungan server, sitasi data internal, uncertainty, review manusia; tanpa keputusan disiplin/kelulusan otomatis |
| P2 | Kebocoran melalui agregasi kecil | Statistik kelas/kelompok dapat membuka identitas | Ambang minimum kelompok, suppress sel kecil/differencing, batasi filter dan query berulang |

Runtime default `development`, `db_debug` bergantung environment, `save_queries=TRUE`, charset dan strict mode berbeda dengan beberapa DDL. Hal ini perlu diuji pada deployment dan konteks data nyata; tidak ada perubahan environment/framework/refactor besar dilakukan dalam audit.

## 10. Rekomendasi Arsitektur PatasAI

### 10.1 Bentuk yang sesuai dengan SASTI

Gunakan **modul baca terisolasi di monolit CI3 terlebih dahulu**, dengan adapter provider di server. Tidak perlu mengganti framework/login atau membuat microservice untuk tahap awal. Nama class/path berikut adalah **rancangan**, belum dibuat:

```text
UI PatasAI terautentikasi
  → controller JSON: POST, CSRF, validasi input, rate/size limit
  → PatasAI_access: resolve users.id + aktif + role/assignment DB terkini
  → policy: capability × resource × scope × field × periode × tujuan
  → orchestrator + tool registry allowlist
       ↔ provider AI (hanya prompt + DTO minimum yang diizinkan)
       → dispatcher: validasi nama tool dan argumen schema
       → scope resolver: diri / anak sah / kelas wali / jadwal / binaan / unit
       → read service → read model khusus → koneksi SELECT-only
       → DTO/proyeksi + agregasi + redaksi + provenance
  → verifikasi hasil dan izin terkini, sanitasi jawaban, tampilkan sumber
  → audit metadata terpisah tanpa payload rahasia
```

Policy dan query tetap di server. Model boleh mengusulkan nama tool dan parameter terbatas; **model tidak menentukan actor, role, daftar NIM yang sah, tabel, kolom, SQL, file path atau URL akses**. Actor selalu dari session yang divalidasi, lalu scope dihitung dari relasi server. Jangan mengekspos objek CI, `$this->db`, model generik, filesystem atau gateway WA sebagai tool.

Jika ingin memanfaatkan query existing, salin/enkapsulasi hanya logika baca yang telah diverifikasi ke adapter khusus dengan field dan scope eksplisit. Hindari pemanggilan controller lewat HTTP maupun model yang menulis skema saat dimuat. `Sarpras_access` memberi contoh pemeriksaan akun aktif/role terkini dan gagal tertutup yang paling sesuai untuk diadaptasi, bukan otomatis menjadi policy data siswa.

### 10.2 Policy usulan — berbeda dari kelemahan existing

| Persona | Scope maksimum usulan | Batas wajib |
| --- | --- | --- |
| Siswa | Diri sendiri dan materi yang diikuti | Tanpa data siswa lain, statistik bernama teman, kunci ujian, BK, kontak, biometrik |
| Orang tua | Anak yang hubungannya terverifikasi server | Jangan memakai `active_anak`/nomor HP sebagai otorisasi tunggal; tidak ada akses teman sekelas |
| Guru mapel | Jadwal/mapel yang diampu dan peserta sah pada periode itu | Tidak otomatis seluruh biodata/nilai mapel lain; bukan seluruh sekolah |
| Wali kelas | Rombel penugasan sah pada tahun yang diizinkan | Data akademik/kehadiran minimal; narasi konseling tidak otomatis dibuka |
| BK | Siswa binaan sah untuk indikator yang disetujui | Kasus/timeline mentah tetap off fase awal; relasi siswa vs rombel perlu aturan konflik eksplisit |
| Pembina | Unit ekskul yang ditugaskan | Agregat/anggota minimum; tidak memberi akses nilai/BK |
| Wakasek / kurikulum | Agregat sesuai bidang tugas yang disetujui | Tidak ada hak detail individual otomatis hanya dari string role |
| Kepala sekolah | Dashboard sekolah agregat dan drill-down yang diberi capability eksplisit | Jabatan tidak otomatis memberi pengiriman semua konseling/kesehatan ke provider |
| Administrator | Mengelola aktivasi/kebijakan AI | Admin teknis bukan bypass rahasia/biometrik/vote/konseling. Akses data perlu capability tujuan yang terpisah |
| Operator / petugas lain | Tool operasional sesuai tugas eksplisit | Default deny sampai ada policy; role kantin/Sarpras tidak diwariskan ke akademik |

Grant efektif harus merupakan irisan **kapabilitas AI yang disetujui**, **otoritas aplikasi yang sah**, **relasi objek**, dan **field yang diizinkan**. Kelemahan endpoint existing tidak dianggap grant. Role aktif harus anggota assignment DB terkini; perpindahan role tidak boleh diam-diam menggabungkan semua hak. Untuk konteks yang belum memiliki batas bisnis jelas, deny dahulu dan dokumentasikan kebutuhan scope.

### 10.3 Pembatasan teknis dan data

- Semua tool awal **read-only**; tidak ada kirim pesan, approval, tambah pelanggaran, ubah nilai, reset password, DDL/DML, backup, ekspor massal, atau pemicu job melalui AI.
- Koneksi pembacaan sekolah memakai principal DB terpisah dengan `SELECT` hanya pada tabel/view yang disetujui dan tanpa izin schema/file/procedure. Perancangan ini bukan perubahan DB pada STEP 1. Koneksi log/chat kelak terpisah dan terbatas ke tabel AI saja; jika koneksi SELECT-only belum tersedia, jangan mengklaim jaminan read-only pada level DB.
- Query tetap, parameter binding, allowlist filter/sort, `LIMIT`, pagination, batas rentang tanggal, timeout dan anggaran query. Tidak ada tool `run_sql`, `search_database`, `get_table`, query builder dinamis, atau parameter bebas `where/select/join`.
- Filter scope diterapkan dalam query, **sebelum** data dibaca/dikirim. `scope=[]` berarti tidak ada hasil; tidak boleh menghilangkan WHERE. Statistik memakai populasi sah dan status rilis yang sama dengan detail.
- DTO default minimal; larang password/token/kontak/biometrik/BK/health/vote di proyeksi. Pseudonimkan identitas ke provider; pemetaan nama dapat dilakukan di server/UI jika diizinkan, tanpa meminta model menebak identitas.
- Hasil tool memuat `as_of`, periode, definisi metrik, sumber internal yang boleh dilihat user, jumlah/cakupan, dan status kelengkapan. Hasil kosong, data belum ada, tidak berhak, dan sumber tidak tersedia tidak boleh dianggap angka nol yang sama.
- Provider menerima context secukupnya untuk pertanyaan aktif, tidak dump sekolah/seluruh transcript. Pilihan provider, retensi, lokasi pemrosesan dan penggunaan data perlu keputusan sekolah sebelum data nyata; audit ini tidak memilih paket/model komersial atau mengirim data untuk evaluasi.
- Cache dibatasi actor, scope, versi policy, tahun/periode, parameter tersanitasi dan TTL. Replay chat/history harus memeriksa akses kini; pencabutan role menghapus/menonaktifkan akses context/cache lama. Jangan membuat cache global berisi identitas siswa.
- Error publik berupa kode/pesan umum tanpa SQL, stack trace, response provider mentah atau keberadaan siswa di luar scope. Log audit menyimpan outcome/latensi/ukuran/cost metadata, bukan payload sensitif.
- Siapkan feature flag/kill switch AI, pembatas kuota dan monitoring. Teks dari DB, lampiran dan hasil tool adalah data tak terpercaya; jangan otomatis fetch URL/lampiran. Retrieval dokumen harus punya ACL dokumen/chunk dan tidak menjadi indeks global data siswa.

## 11. Rekomendasi Tool/Function Calling

**Nama dan kontrak berikut hanya rekomendasi; tidak ada fungsi yang dibuat pada STEP 1.** `student_ref`, `class_ref`, `exam_ref`, dan `extracurricular_ref` adalah referensi yang sudah di-resolve/diotorisasi server. NIM mentah tidak boleh dianggap bukti akses. `actor_context` disuntikkan server, tidak berada dalam schema argumen model.

| Tool usulan | Input model yang dibatasi | Keluaran minimum / sumber | Policy utama |
| --- | --- | --- | --- |
| `get_student_profile()` | `student_ref` opsional; default diri/anak terpilih yang sah | Nama tampilan bila perlu, kelas/periode, status akademik; `tbl_siswa/rombel/tahunajaran` | Self/anak sah/wali/pengajar sesuai tujuan; tanpa NISN, alamat, kontak, orang tua, password, RFID, biometrik |
| `get_student_lateness()` | `student_ref`, periode terbatas | Jumlah hari/peristiwa terlambat, tren dan definisi; pelanggaran 53/111/112 serta presensi setelah deduplikasi | Self/anak sah/wali/BK/petugas dengan capability; alasan mentah tidak disertakan |
| `get_student_attendance()` | `student_ref`, periode, scope enum `school/subject/extracurricular` | Hitungan hadir/izin/sakit/alpa/belum tersedia, denominator jelas; sumber presensi sesuai scope | Scope objek dan mata pelajaran; jangan gabungkan semua domain atau mengungkap diagnosis/foto |
| `get_student_rewards()` | `student_ref`, periode, pagination kecil | Prestasi/reward approved, kategori/tanggal/poin; reward transaksi/master | Self/anak/wali/pihak berizin; proposal pending dan lampiran dibatasi |
| `get_student_violations()` | `student_ref`, periode | Kategori/tanggal/poin terotorisasi, ringkasan terbatas | Hak eksplisit untuk disiplin; jangan tampilkan pelapor/narasi/pihak lain atau catatan BK |
| `get_student_academic_summary()` | `student_ref`, periode, mapel yang sah | Nilai final/ringkasan komponen dan status rilis, bobot, ketuntasan yang didefinisikan server | Pengajar hanya mapel sendiri, wali sesuai kelas; self/anak sesuai rilis; tanpa jawaban/kunci/banding individu |
| `get_class_summary()` | `class_ref`, periode, enum metrik yang disetujui | Agregat kehadiran, progres materi/nilai/reward/disiplin minimum | Wali/pengajar/pimpinan sesuai bidang; threshold/suppress kelompok kecil; roster bernama tidak default |
| `get_exam_analysis()` | `exam_ref`, kelompok sah, opsi metrik allowlist | Distribusi skor final, partisipasi, analisis butir agregat bila diizinkan; kuis/hasil/arsip dengan aturan percobaan jelas | Pemilik/pengajar atau pejabat akademik berizin; ujian selesai/dirilis, tanpa token/kunci/teks jawaban siswa |
| `get_extracurricular_summary()` | `extracurricular_ref`, periode | Anggota approved dalam scope, frekuensi presensi, prestasi unit | Pembina sah; self/anak mendapat riwayat sendiri, bukan anggota lain; anggaran/LPJ terpisah |
| `get_school_dashboard()` | Periode, enum metrik agregat | Statistik sekolah yang telah didefinisikan dan disetujui | Kepala sekolah/wakasek sesuai capability; tanpa daftar siswa/kasus konseling, populasi kecil disembunyikan |
| `get_student_learning_progress()` | `student_ref`, jadwal sah, periode | Materi yang dipublikasikan, completion dan tugas final | Peserta/pengajar sah; tanpa isi jawaban/lampiran otomatis |
| `get_published_announcements()` | Kategori dan pagination kecil | Pengumuman aktif sesuai target/rilis | Audience dihitung server; jangan percaya role dari argumen |

Tool BK detail, kesehatan, komunikasi privat, keuangan siswa, biometrik, suara PILKETOS, pengiriman WhatsApp, dan generic document/file reading **tidak direkomendasikan pada versi awal**. Jika kelak ada tool operasional lain, buat kontrak dan capability terpisah, bukan menambah parameter `include_sensitive=true`.

Setiap kontrak memerlukan JSON Schema ketat: enum, tipe, panjang maksimum, batas tanggal/jumlah, `additionalProperties=false`, dan validasi ulang di dispatcher. Tool tidak boleh bisa dipanggil hanya karena model menyebut nama PHP method. Batasi jumlah putaran/panggilan dan total row/token per pertanyaan; whitelist agregat juga tidak boleh membuka enumerasi lewat banyak query kecil.

Contoh keputusan policy yang harus deterministik di server:

- Siswa A meminta nilai siswa B: tolak sebelum query hasil; perubahan prompt/referensi tidak mengubah keputusan.
- Guru mapel meminta nilai kelas yang tidak diampu: tolak meskipun endpoint web lama dapat diakses.
- Wali kelas meminta ringkasan kelas penugasannya: beri agregat periode yang sah; jangan tambahkan catatan BK.
- Orang tua mengganti `student_ref/active_anak`: validasi binding keluarga; jika belum terverifikasi, jangan gunakan tool anak.
- Guru BK tanpa binaan valid: hasil deny/kosong; tidak fallback ke seluruh sekolah.
- Kepsek meminta statistik sekolah: beri agregat sesuai capability, bukan seluruh profil siswa dan riwayat konseling.

Format konseptual hasil tool: `status`, `data` terproyeksi, `period`, `as_of`, `metric_definition`, `sources`, `completeness`. Metadata policy/request internal dapat dicatat server; jangan memberikan hash/token internal atau ID yang memungkinkan enumerasi kepada provider. Sitasi hasil harus mengarah ke halaman internal yang memeriksa ulang akses saat dibuka.

## 12. Rekomendasi Struktur Database PatasAI

**Bagian ini adalah desain konseptual untuk tahap berikutnya, bukan migration/DDL. Tidak ada tabel dibuat atau diubah.** Modul baca dapat dimulai tanpa tabel chat bila riwayat dinonaktifkan. Hindari duplikasi master siswa/guru, salinan nilai, dump context, embedding seluruh data pribadi atau salinan kredensial ke tabel AI.

| Tabel usulan | PK dan FK konseptual | Field penting | Tujuan / kebijakan penyimpanan |
| --- | --- | --- | --- |
| `patas_ai_conversations` (opsional) | PK opaque `id`; FK `user_id→users.id` | `role_context`, referensi scope server, `policy_version`, `created_at`, `expires_at`, `deleted_at`; judul tersanitasi | Kepemilikan sesi. Retensi singkat yang ditetapkan sekolah; role/scope lama bukan grant saat replay |
| `patas_ai_messages` (opsional) | PK `id`; FK `conversation_id→conversations.id` | `message_role`, konten tersanitasi/terenkripsi bila perlu, waktu, `expires_at`, penanda redaksi | Riwayat hanya bila kebutuhan jelas. Default tidak menyimpan raw tool output, system prompt rahasia, lampiran atau catatan BK |
| `patas_ai_tool_audit` | PK `id`; FK actor `user_id→users.id`; conversation nullable | `request_id`, `tool_name`, `policy_version`, keputusan allow/deny, kategori scope, fingerprint argumen nonreversibel yang aman, `row_count`, `duration_ms`, kode error, waktu | Jejak akses metadata. Jangan menyimpan NIM/narasi/raw args atau hasil penuh tanpa kebutuhan terpisah; HMAC/server secret bila fingerprint identifier diperlukan |
| `patas_ai_usage` | PK `id`; FK `user_id→users.id`; request terkait audit | Tanggal/periode kuota, provider/model identifier nonrahasia, token masuk/keluar, estimasi biaya, latency, outcome | Kuota/budget/monitoring tanpa isi pertanyaan |
| `patas_ai_policy_grants` (opsional setelah policy stabil) | PK `id`; FK actor/penetap ke `users.id` bila grant individual | `capability`, enum scope, masa berlaku, versi, pencabut, alasan administrasi | Hanya jika config policy tidak cukup; grant tidak boleh melampaui relasi/otoritas domain. Bukan penyimpanan SQL/filter bebas |
| `patas_ai_retention_events` (opsional) | PK `id`; referensi audit/pemilik sesuai kebutuhan | Jenis purge/revoke, waktu, jumlah item, hasil | Bukti penghapusan/invalidasi tanpa menyimpan ulang konten yang dihapus |

Indeks konseptual: percakapan `(user_id,created_at)`, pesan `(conversation_id,created_at)`, audit `(user_id,created_at)`, `(request_id)`, `(tool_name,created_at)`, usage `(user_id,periode)`, dan kolom expiry untuk purge. Jenis/ukuran PK/FK harus mengikuti metadata DB yang sudah diverifikasi; jangan menyamakan unsigned/signed tanpa pemeriksaan. Kebijakan cascade/anonymization akun dan audit perlu dirancang agar jejak akses tetap terjaga tanpa mempertahankan konten pribadi yang seharusnya dihapus.

Kredensial provider tidak masuk tabel tersebut. Koneksi baca sekolah berbeda dari koneksi tulis metadata AI; operasi tulis AI hanya ke tabel AI yang disetujui. Cache lebih baik ephemeral dan terikat actor/scope; jika dipersistenkan, perlakukan sebagai data pribadi dengan expiry dan pencabutan akses. Tidak diperlukan vector database untuk statistik terstruktur pada fase awal.

## 13. Rencana STEP 2

STEP 2 yang direkomendasikan adalah **penetapan policy dan kontrak integrasi yang dapat diverifikasi**, kemudian fondasi baca terbatas sesuai scope yang disetujui. STEP 1 ini tidak otomatis mengotorisasi perubahan aplikasi/database pada tahap berikutnya.

1. **Verifikasi metadata aktual secara read-only.** Ambil tabel/kolom/PK/FK/indeks/ENUM/engine, versi PHP web/DB, daftar role/menu tanpa data personal. Cocokkan seluruh D/S/Q; pastikan `users.level`, `tbl_role_akses`, field kontak, status, histori, dan domain `guru_id`. Jangan menjalankan constructor/endpoint migration untuk pemeriksaan ini.
2. **Putuskan penanganan temuan kritis existing.** Tinjau guard PatasAI lama, token mobile, registrasi level, kredensial/TLS, akses detail/AJAX, kiosk descriptor, dan artefak webroot. Perbaikan tersebut harus memiliki scope tersendiri; tidak diam-diam dilakukan sebagai refactor dalam audit ini. Jangan membuka assistant multi-role di atas celah yang diketahui.
3. **Sahkan matriks bisnis AI.** Nyatakan capability dan field per persona, scope pengajar/wali/BK, aturan semester/tahun, rilis nilai/ujian, aturan orang tua, ambang agregasi, dan denylist. Hak operator/admin teknis dan pejabat sekolah tidak dianggap otomatis sama.
4. **Tetapkan sumber kebenaran metrik.** Dokumentasikan presensi sekolah vs mapel, status terlambat/ID master, deduplikasi izin/piket, approved reward, keanggotaan ekskul web/mobile, rumus nilai/bobot/remedial dan kelas historis. Pilih satu definisi yang dapat direkonsiliasi terhadap layar existing.
5. **Rancang fondasi terisolasi.** Session web terverifikasi DB, access resolver/policy, read service/model tanpa efek samping, koneksi SELECT-only, DTO allowlist, tool registry dan audit metadata. Hindari perubahan login global/refactor besar kecuali masuk pekerjaan yang disepakati.
6. **Mulai dengan kontrak paling sempit.** Misalnya profil minimal dan presensi diri sendiri; tambah ringkasan kelas/sekolah hanya setelah scope lulus. Gunakan fixture sintetis/mock provider lebih dahulu; tidak ada data nyata yang dikirim untuk sekadar mengecek koneksi/model.
7. **Rencanakan uji keamanan dan akurasi yang bermakna.** Pengujian lintas siswa, guru lintas jadwal, wali lintas kelas/tahun, orang tua lintas anak, BK scope kosong, akun nonaktif/role dicabut, token palsu/expired, unknown tool, argumen tambahan, prompt injection, cache/replay lintas user, agregat kelompok kecil, dan rilis ujian. Verifikasi tidak ada DDL/DML/WA/job yang terpanggil dari tool baca.
8. **Tetapkan keputusan provider dan retensi sebelum data nyata.** Sekolah menilai data yang boleh keluar, kebijakan provider, pengelolaan secret, timeout, budget, log dan purge. Penyimpanan chat opsional; gunakan data minimum dan feature flag.
9. **Siapkan rollout terbatas.** Checklist penerimaan berupa bukti policy deny/allow, kesesuaian metrik, sumber internal, sanitasi output, monitor biaya/latensi, kill switch dan prosedur pencabutan. Jangan lanjut ke integrasi sensitif sebagai default.

### Kriteria siap melanjutkan

- Metadata tabel penting dan assignment dapat diverifikasi; field yang belum diketahui tidak diisi berdasarkan dugaan.
- Setiap tool memiliki pemilik data, definisi metrik, scope, field output, status rilis dan kontrak kesalahan yang jelas.
- Tidak ada SQL bebas, caller-supplied actor/role, raw model/DB/HTTP/file tool atau bypass administrator untuk data yang dilarang.
- Scope kosong/cabut/nonaktif gagal tertutup, setiap detail/export/tool memeriksa objek, dan replay/cache tidak mengembalikan data di luar hak kini.
- Model/provider belum menerima data siswa nyata sebelum policy, transport, secret, retensi dan minimisasi siap.

### Referensi utama untuk tindak lanjut

Semua referensi ini artefak lokal yang dibaca; nomor baris adalah titik masuk pada snapshot audit, bukan kontrak stabil.

| Area | Source utama |
| --- | --- |
| Framework/config | `system/core/CodeIgniter.php`, `composer.json/lock`, `index.php:53`, `application/config/{autoload,config,database,routes,hooks}.php` |
| Login/role | `application/controllers/Auth.php:124`, `Auth.php:235`, `Auth.php:256`, `application/models/User_model.php:84`, `application/controllers/User.php:120` |
| Menu/guard baru | `application/views/head.php:987`, `application/libraries/Sarpras_access.php`, `application/config/sarpras.php`, `application/controllers/sarpras/Module.php` |
| Identitas/scope | `application/controllers/Home.php:30`, `Home.php:37`, `Siswa.php:689`, `Walikelas.php:34`, `Walikelas.php:493`, `Ekonseling.php:6`, `Kepsek.php:6`, `Orangtua.php:22` |
| Jalur data utama | `application/models/{Siswa_model,Guru_model,Pelanggaran_model,Reward_model,Absensi_model,Jadwal_model,Materi_model,Kuis_model,Nilai_mapel_model,Raport_model,Ekskul_model}.php` |
| Keterlambatan/izin | `application/controllers/Surat.php:467`, `application/models/Pelanggaran_model.php:19`, `Pelanggaran_model.php:603`, `application/controllers/api/Mobile.php:3242` |
| API | `application/controllers/api/Mobile.php:213`, `api/Guru.php:31`, `api/Ekskul.php:32`, `application/controllers/Api_Uks.php` |
| BK/privat | `application/models/Ekonseling_model.php:6`, `application/controllers/Ekonseling.php:233`, `application/models/Pesan_model.php`, `ekonseling_schema.sql` |
| Jurnal/koku | `application/models/{Jurnal_harian_model,Jurnal_ramadhan_model,Ppp_model,Keputrian_model,Numerasi_model}.php`, `application/controllers/Kokurikuler.php:341`, `update_db.sql` |
| Log/queue/WA | `application/helpers/{activity_helper,wa_helper}.php`, `application/models/{Activity_log_model,Pwa_model}.php`, `application/controllers/Pwa.php:90`, `docs/pwa.sql` |
| PatasAI existing | `application/controllers/PatasAI.php:4`, `application/views/ai_chat.php` |
| Skema historis/manual | `u734553104_sasti25 (7).sql`, `tbl_user.sql`, `migration_ekskul_qr.sql`, `application/migrations/sql/202610030001_sarpras_foundation.sql`, `application/migrations/README.md` |

**Verifikasi dokumentasi:** 13 bagian wajib tersedia; seluruh 57 tabel dump utama tercantum; struktur tabel Markdown, code fence dan tautan lokal diperiksa. Dua literal kredensial yang ditemukan diperiksa secara lokal dan tidak ada yang tersalin ke laporan. Perbandingan checksum sebelum/sesudah pada source `application`, `system`, root, client mobile, tests, dan dokumentasi existing tidak menunjukkan perubahan; file audit ini dikecualikan dari perbandingan. Cache/log/build/dependency terbangun tidak dijadikan bukti checksum source.

**Hasil pekerjaan STEP 1:** hanya file `docs/PATAS_AI_AUDIT.md` ini yang dibuat. Tidak ada implementasi tool, perubahan database, perbaikan fungsi existing, pemasangan dependency, atau pemanggilan AI/WhatsApp. Pemeriksaan dokumentasi dan integritas source dilakukan tanpa menjalankan test yang membuat database atau bootstrap aplikasi.

