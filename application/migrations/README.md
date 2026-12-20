# SASTI Sarana Prasarana — Step 1.3

Migration manual:
[sql/202610030001_sarpras_foundation.sql](sql/202610030001_sarpras_foundation.sql),
then [sql/202612070001_sarpras_barang_foto.sql](sql/202612070001_sarpras_barang_foto.sql)
to enable photos in the master goods catalog, and
[sql/202612070002_sarpras_aset_jumlah.sql](sql/202612070002_sarpras_aset_jumlah.sql)
to store aggregated asset quantities.

File ini memakai pola SQL manual yang sudah digunakan proyek. Konfigurasi
`application/config/migration.php` tetap tidak berubah. SQL ini tidak dijalankan
otomatis oleh library migration CodeIgniter, model, controller, atau browser.
Belum diterapkan pada database SASTI yang dikonfigurasi aplikasi.

## Skema remedial kuis

`sql/202612100001_kuis_hasil_arsip.sql` membuat tabel arsip yang mengikuti
struktur `tbl_kuis_hasil`. `sql/202612100002_kuis_remedial.sql` membuat tabel
whitelist batas waktu remedial. Periksa tabel yang sudah ada dan jalankan hanya
file untuk tabel yang masih belum tersedia; file tidak dirancang untuk dijalankan
ulang. Buat backup database terlebih dahulu. Migration ini manual dan tidak
dijalankan otomatis oleh aplikasi.

## Struktur

| Tabel | Relasi utama |
| --- | --- |
| `sarpras_area` | `sekolah_id` → `tbl_sekolah.id` |
| `sarpras_gedung` | `area_id` → `sarpras_area.id` |
| `sarpras_lantai` | `gedung_id` → `sarpras_gedung.id` |
| `sarpras_ruangan` | `lantai_id` → `sarpras_lantai.id`; penanggung jawab → `tbl_guru.guru_id` |
| `sarpras_kategori_barang` | Master kategori |
| `sarpras_barang` | `kategori_id` → `sarpras_kategori_barang.id` |
| `sarpras_aset` | `barang_id` → `sarpras_barang.id`; `ruangan_id` nullable → `sarpras_ruangan.id` |
| `sarpras_riwayat_kondisi` | `aset_id` → `sarpras_aset.id`; pemeriksa → `users.id` |
| `sarpras_mutasi` | Aset, ruangan asal/tujuan nullable, petugas → `users.id` |

`sarpras_barang.foto` menyimpan nama/path relatif foto katalog barang. Foto aset
individual tetap disimpan terpisah pada `sarpras_aset.foto`. Modal Live memakai
foto aset individual lebih dahulu, lalu foto katalog sebagai fallback melalui
folder `assets/uploads/sarpras_aset/` dan `assets/uploads/sarpras_barang/` pada
base URL aplikasi.

Semua field minimal pada spesifikasi Step 1 tersedia. `created_by` dan `updated_by`
ditambahkan pada seluruh tabel. `sekolah_id` pada area menghubungkan hierarki ke
identitas sekolah existing, tanpa membuat master sekolah atau login baru.

Tabel memakai InnoDB dan `utf8mb4_general_ci`. PK Sarpras adalah `INT UNSIGNED`;
FK ke tabel Sarpras juga unsigned. FK ke `users.id`, `tbl_guru.guru_id`, dan
`tbl_sekolah.id` adalah `INT SIGNED`, sesuai metadata existing pada Step 1.2.
Seluruh 32 FK menggunakan `ON DELETE RESTRICT ON UPDATE RESTRICT`.

## Peninjauan setelah analisis identitas

Metadata database konfigurasi diperiksa kembali melalui transaksi READ ONLY:
server MariaDB 11.8.9, tiga parent InnoDB, dan ketiga PK `INT` signed. Tidak ada
tabel `sarpras_*` pada database tersebut. SQL yang sudah tersedia digunakan
kembali; tidak dibuat migration kedua atau perubahan pada tabel existing.

Sesi pemeriksaan database utama memakai mode
`NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION`, tanpa strict mode. Karena itu file
SQL mengaktifkan `STRICT_ALL_TABLES` pada **sesi import yang sama**, dengan tetap
mempertahankan mode lainnya. Ini bukan perubahan SQL mode global dan tidak
mengatur sesi aplikasi berikutnya. Validasi backend dan strict mode pada koneksi
CRUD tetap diperlukan saat implementasi tulis.

Enam master memiliki CHECK untuk `status` selain ENUM, supaya nilai kosong atau
invalid tidak tersimpan walaupun koneksi berikutnya memakai mode permisif.
Perbedaan collation pada username existing tidak memengaruhi FK Sarpras, karena
relasi identitas memakai PK integer. Collation tabel existing tidak diubah.

## Keputusan data

- Kode area, gedung, ruangan, kategori, barang, dan aset unik secara global dalam
  database ini. Kode tidak membedakan huruf besar/kecil. Aplikasi nantinya harus
  melakukan trim dan normalisasi kode sebelum menyimpan.
- Kode lantai dan nomor lantai unik **per gedung**. `L01` boleh digunakan pada
  gedung berbeda. Nomor lantai 0 dan negatif didukung.
- `jumlah_lantai` pada gedung adalah jumlah deklaratif/rencana, minimal 1. Jumlah
  lantai yang sudah didaftarkan dihitung dari relasi, bukan dianggap sama dengan
  field tersebut. Validasi konsistensi pada CRUD dikerjakan pada step berikutnya.
- Status master: `AKTIF` / `NONAKTIF`. Tidak ada kolom soft delete; penonaktifan
  mempertahankan relasi. `status_aset` terpisah dari `kondisi` dan memakai pilihan
  persis sesuai spesifikasi. `DIHAPUSKAN` adalah status, bukan penghapusan fisik.
- Kapasitas, luas, harga, dan tahun boleh NULL jika belum diketahui. Kapasitas
  tidak negatif; luas/harga tidak negatif; harga memakai `DECIMAL(18,2)` Rupiah,
  bukan floating point. Tahun 1000–9999; jika tanggal dan tahun sama-sama diisi,
  tahunnya harus konsisten.
- Jenis ruangan memakai `VARCHAR`, supaya penambahan jenis tidak membutuhkan
  perubahan ENUM. Pilihan jenis akan divalidasi aplikasi.
- `svg_id` nullable, terindeks, dan case-sensitive sesuai ID SVG. Belum ada denah,
  pemetaan, atau kewajiban mengisi field ini. Keunikan pemetaan per dokumen denah
  ditentukan pada Step 2. `qr_code` juga nullable dan belum digunakan.
- Foto menyimpan path relatif, bukan isi berkas. Validasi unggahan ditambahkan
  saat CRUD, bukan dalam SQL.
- Penanggung jawab nullable mengacu ke GTK, termasuk TU. Pemilih form nanti
  menawarkan GTK aktif; GTK nonaktif pada data lama tetap dapat ditampilkan.
- Pemeriksa, petugas, dan audit mengacu ke akun. Actor nullable mendukung impor
  histori lama; aksi aplikasi yang sudah login nanti wajib mengisi actor dari
  identitas server, bukan menerima `created_by` dari form.
- Waktu pemeriksaan/mutasi memakai `DATETIME` agar kejadian pada hari yang sama
  dapat diurutkan. Urutan histori memakai waktu lalu ID. Aplikasi menulis waktu
  Asia/Jakarta, mengikuti SASTI.
- Mutasi NULL → ruangan dan ruangan → NULL didukung. Asal dan tujuan tidak boleh
  sama, termasuk NULL → NULL. Riwayat tetap melindungi ruangan yang pernah dipakai.
- Tidak ada data contoh, seed akun, atau assignment role. Permission disiapkan
  pada Step 1.5.

Indeks disediakan untuk JOIN lokasi/kategori, kode unik, kondisi, status, tahun,
nomor inventaris, nomor seri, SVG ID, dan histori per aset/waktu. Indeks B-tree
tidak menjamin pencarian substring `LIKE '%kata%'` bebas scan. Pagination,
whitelist sorting, dan batas pencarian server-side diterapkan pada Step 1.18.

Indeks waktu global pada riwayat kondisi dan mutasi memakai `(tanggal, id)`,
sesuai urutan model waktu DESC lalu ID DESC. Indeks per aset tetap memakai
`(aset_id, tanggal, id)` untuk halaman detail aset.

## Penerapan manual

1. Buat backup database tujuan. Pilih database tujuan secara eksplisit di
   phpMyAdmin atau client SQL yang biasa digunakan proyek.
2. Verifikasi versi server yang menjalankan CHECK constraint. SQL diuji pada
   MariaDB 10.4.27 lokal; skema existing sebelumnya diperiksa pada MariaDB 11.8.9.
   Server lain harus diuji terlebih dahulu; jangan menganggap CHECK didukung hanya
   karena sintaks diterima.
3. Periksa prasyarat berikut sebelum menjalankan DDL:

   ```sql
   SELECT DATABASE() AS database_tujuan, VERSION() AS versi,
          @@SESSION.sql_mode AS sql_mode,
          @@SESSION.foreign_key_checks AS foreign_key_checks;

   SELECT TABLE_NAME, ENGINE
   FROM information_schema.TABLES
   WHERE TABLE_SCHEMA = DATABASE()
     AND TABLE_NAME IN ('users', 'tbl_guru', 'tbl_sekolah');

   SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, COLUMN_KEY
   FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA = DATABASE()
     AND ((TABLE_NAME IN ('users', 'tbl_sekolah') AND COLUMN_NAME = 'id')
       OR (TABLE_NAME = 'tbl_guru' AND COLUMN_NAME = 'guru_id'));

   SELECT TABLE_NAME
   FROM information_schema.TABLES
   WHERE TABLE_SCHEMA = DATABASE() AND LEFT(TABLE_NAME, 8) = 'sarpras_';
   ```

   Tiga parent harus InnoDB dengan PK `INT` signed. Semua tabel Sarpras dari
   migration ini harus belum ada. `foreign_key_checks` harus 1 dan server harus
   menjalankan CHECK constraint. Jika engine/PK/tabel/FK berbeda, hentikan
   import dan evaluasi lingkungan; jangan menonaktifkan FK atau menimpa tabel.
   File SQL sendiri mengaktifkan strict mode untuk koneksi import; pastikan
   statement `SET SESSION sql_mode` berhasil sebelum CREATE TABLE dijalankan.
4. Jalankan file SQL sekali. Jika ada error, hentikan dan simpan pesan error.
   File tidak memakai `IF NOT EXISTS`, agar skema yang sudah ada tidak dilewati
   diam-diam. DDL dapat melakukan implicit commit; jangan mengandalkan
   `START TRANSACTION` untuk membatalkan sebagian CREATE TABLE yang sudah berhasil.
5. Verifikasi terdapat sembilan tabel baru dan seluruh constraint:

   ```sql
   SELECT TABLE_NAME, ENGINE, TABLE_COLLATION
   FROM information_schema.TABLES
   WHERE TABLE_SCHEMA = DATABASE() AND LEFT(TABLE_NAME, 8) = 'sarpras_';

   SELECT TABLE_NAME, CONSTRAINT_NAME, DELETE_RULE, UPDATE_RULE
   FROM information_schema.REFERENTIAL_CONSTRAINTS
   WHERE CONSTRAINT_SCHEMA = DATABASE() AND LEFT(TABLE_NAME, 8) = 'sarpras_';
   ```

Tidak ada script rollback destruktif. Jika import parsial, periksa tabel yang
sudah terbentuk dan lanjutkan hanya setelah kondisinya dipahami. Jangan menghapus
tabel yang sudah berisi inventaris atau histori.

## Batas Step 1.3 dan pekerjaan berikutnya

FK melindungi referensi, tetapi belum membatasi akses user atau otomatis membuat
histori saat kondisi/lokasi aset diubah. Pada langkah model/service berikutnya,
perubahan aset dan insert riwayat harus dilakukan dalam satu transaksi, dengan
penguncian yang sesuai untuk mencegah perubahan bersamaan kehilangan histori.
Histori awal perlu dibuat saat input aset. Riwayat tidak boleh dihapus oleh CRUD.

Saat integrasi, guard Sarpras harus memeriksa `users.aktif` dan role terkini.
Level utama akun tetap dipertahankan; role Sarpras disimpan di `tbl_role_akses`.
Audit menggunakan `Activity_log_model`/`tbl_activity_logs`, bukan helper existing
yang mengarah ke tabel singular yang tidak ditemukan pada pemeriksaan Step 1.2.

FK RESTRICT juga berarti penghapusan akun/GTK pada modul existing akan ditolak
jika sudah direferensikan Sarpras. Gunakan nonaktif/pensiun dan tangani error
referensi secara jelas saat integrasi.

## Pengujian

### Migration foto master barang

Setelah migration foundation berhasil diterapkan, lakukan backup database tujuan
dan periksa apakah kolom `foto` sudah ada:

```sql
SHOW COLUMNS FROM sarpras_barang LIKE 'foto';
```

Jika hasilnya kosong, jalankan
`sql/202612070001_sarpras_barang_foto.sql` satu kali pada database tujuan yang
sama. File ini hanya menambahkan kolom nullable dan tidak mengubah data barang
yang sudah ada. Jangan jalankan ulang jika kolom sudah tersedia. Aplikasi
memeriksa keberadaan kolom agar halaman inventaris lama tetap dapat dibuka, dan
akan memberi pesan jika unggahan dicoba sebelum migration diterapkan.

### Kuantitas inventaris aset

Lakukan backup database tujuan, lalu periksa apakah kolom kuantitas sudah tersedia:

```sql
SHOW COLUMNS FROM sarpras_aset LIKE 'jumlah';
```

Jika hasilnya kosong, jalankan
`sql/202612070002_sarpras_aset_jumlah.sql` satu kali. Migration ini menambahkan
`jumlah` sebagai bilangan bulat positif dengan nilai awal `1`, sehingga setiap
aset lama tetap terhitung satu. Jika kolom sudah ada, jangan jalankan migration
ini ulang; pastikan tipenya `INT UNSIGNED`, tidak nullable, dan memiliki default
`1`. Form inventaris menyimpan beberapa unit pada satu baris dan menolak nilai
jumlah yang tidak valid.

```sh
/Applications/XAMPP/xamppfiles/bin/php -l tests/sarpras/schema_test.php
/Applications/XAMPP/xamppfiles/bin/php tests/sarpras/schema_test.php
/Applications/XAMPP/xamppfiles/bin/php tests/sarpras/models_test.php
```

Jalankan dari root proyek. Test hanya mengizinkan host lokal, tidak membaca
`application/config/database.php`, dan membuat database acak `test_sarpras_*`.
User test memerlukan izin CREATE/DROP database sementara. Default menggunakan
socket XAMPP lokal dan user root tanpa password; gunakan environment
`SARPRAS_TEST_HOST`, `SARPRAS_TEST_SOCKET`, `SARPRAS_TEST_PORT`,
`SARPRAS_TEST_USER`, dan `SARPRAS_TEST_PASSWORD` bila lingkungan lokal berbeda.
Jangan menyimpan password pada command yang akan masuk shell history.

Test membuat fixture minimal untuk tiga PK existing dengan tipe yang telah
diperiksa, menerapkan SQL, dan menguji keunikan kode, parent wajib/valid,
nilai kondisi/status, angka/tanggal, RESTRICT, histori, pemetaan SVG, JOIN lokasi,
agregasi kuantitas dan foto Live, dan rollback transaksi. Fixture tidak
mengambil data personal dari SASTI.
Database sementara dibersihkan pada akhir test, termasuk ketika assertion gagal.
ID akun, GTK, dan sekolah juga dibuat berbeda untuk membuktikan bahwa penanggung
jawab memakai GTK, sedangkan pemeriksa/petugas/audit memakai akun. Status master
diuji pada mode permisif dan aktivasi strict mode pada sesi import diuji.

Hasil verifikasi terkini: **175 pemeriksaan skema lulus** dan **179 pemeriksaan
integrasi model lulus** di MariaDB lokal 10.4.27; database sementara berhasil
dibersihkan. Syntax check PHP test juga lulus. Test CRUD/controller belum
dilakukan pada langkah ini.
