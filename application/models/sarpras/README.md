# Model relasi Sarpras — Step 1.4

Model memakai `CI_Model`, Loader dan Query Builder bawaan CodeIgniter 3. Semua
model berada pada subfolder `sarpras/`. Model tidak dimuat otomatis, tidak
menerapkan migration, dan tidak mengubah database ketika di-load.

| Model | Relasi / hasil tambahan |
| --- | --- |
| `Sarpras_area_model` | Sekolah, jumlah gedung |
| `Sarpras_gedung_model` | Area/sekolah, jumlah lantai terdaftar dan ruangan |
| `Sarpras_lantai_model` | Gedung/area/sekolah, jumlah ruangan |
| `Sarpras_ruangan_model` | Lokasi lengkap, GTK penanggung jawab, jumlah aset, ringkasan kondisi |
| `Sarpras_kategori_barang_model` | Jumlah barang dan aset kategori |
| `Sarpras_barang_model` | Kategori, jumlah aset |
| `Sarpras_aset_model` | Barang/kategori dan lokasi lengkap sampai sekolah |
| `Sarpras_riwayat_kondisi_model` | Aset, akun pemeriksa |
| `Sarpras_mutasi_model` | Aset, hierarki asal/tujuan sampai sekolah, akun petugas |

`Sarpras_model` adalah base abstract khusus modul, tidak mengubah base model atau
model existing. Ia menyediakan pagination, filter/sort whitelist, pencarian,
lookup ID, actor audit pada detail, dan pengecekan referensi.

## Cara memuat

Contoh untuk controller pada langkah berikutnya:

```php
$this->load->model('sarpras/Sarpras_aset_model', 'sarpras_aset');
$this->load->model('sarpras/Sarpras_ruangan_model', 'sarpras_ruangan');
$this->load->model('sarpras/Sarpras_riwayat_kondisi_model', 'sarpras_kondisi');

$aset = $this->sarpras_aset->get_by_id(15);
$daftar = $this->sarpras_aset->get_list(
    ['gedung_id' => 1, 'kondisi' => 'BAIK', 'search' => 'PC'],
    25,
    0,
    'kode_aset',
    'ASC'
);
$jumlah = $this->sarpras_aset->count_list(['gedung_id' => 1]);
$tanpaLokasi = $this->sarpras_aset->get_list(['ruangan_id' => null]);
$riwayat = $this->sarpras_kondisi->get_list(['aset_id' => 15], 25, 0);
$ringkasan = $this->sarpras_ruangan->get_condition_summary(1);
```

Ini contoh pemanggilan, bukan route baru. ID filter lokasi/kategori wajib positif.
Model tidak melakukan pengecekan permission; controller tetap harus memeriksa
user aktif dan izin Sarpras sebelum memanggil model.

## API bersama

- `get_by_id($id)` → satu array detail atau `null` jika tidak ditemukan.
  Detail menambahkan username/nama `created_by` dan `updated_by` melalui FK akun.
  Detail tidak memfilter parent nonaktif, sehingga lokasi/GTK lama tetap terlihat.
- `get_list($filters = [], $limit = 25, $offset = 0, $order = null,
  $direction = null)` → array daftar. Limit 1–100; offset >= 0. Tidak ada opsi
  mengambil semua data. Sorting harus terdaftar pada `$sorts` model. Sorting
  selain ID diberi tie-breaker ID agar pagination deterministik.
- `count_list($filters = [])` → jumlah integer tanpa batas pagination, menggunakan
  JOIN/filter yang sama dengan daftar dan tanpa subquery hitungan anak.
- `code_exists($code, $excludeId = null, $scopeId = null)` → boolean untuk form
  create/edit pada model berkode. Untuk lantai, `scopeId` adalah ID gedung dan wajib
  diisi. Pemeriksaan aplikasi ini melengkapi, bukan menggantikan, UNIQUE database.
- `has_dependents($id)` → boolean referensi anak langsung. Ruangan juga memeriksa
  asal/tujuan mutasi; aset memeriksa kedua tabel histori. Gunakan setelah lookup
  memastikan record ada. Tidak ada metode DELETE pada model-model ini.

Metode mengembalikan array sesuai pola `result_array()` existing; nilai numerik
dari driver umumnya string, kecuali hasil `count_list()` dan ringkasan kondisi
yang sudah dikonversi ke integer. Teks belum di-escape HTML; view/controller
nantinya wajib melakukan escaping saat menampilkan hasil.

`InvalidArgumentException` menandai ID/filter/pagination/sorting tidak valid.
Controller nanti perlu memetakan ini ke respons 400 atau pesan validasi. Jika
database mengembalikan `false`, model melempar `RuntimeException`; hasil SQL gagal
tidak dianggap sebagai inventaris kosong. Jika CI memakai `db_debug = TRUE`,
penanganan debug database bawaan CI tetap berlaku.

## Filter dan relasi nullable

Filter yang didukung didefinisikan eksplisit pada `$filters` masing-masing model.
Filter kosong dari form harus dihilangkan oleh controller; `''` bukan ID atau
nilai status yang sah. `null` bermakna SQL `IS NULL` hanya pada filter nullable:
lokasi aset, penanggung jawab, pemeriksa, petugas, dan asal/tujuan mutasi.
`search` menerima teks maksimal 200 byte. Query Builder meng-escape nilai dan
wildcard LIKE; SQL mentah untuk hitungan anak selalu berasal dari kode model.

ID tabel Sarpras divalidasi sebagai `INT UNSIGNED` (1–4294967295). Relasi ke
parent existing dibatasi sesuai tipe sebenarnya: `sekolah_id`,
`penanggung_jawab_id`, `pemeriksa_id`, dan `petugas_id` adalah `INT` signed
(1–2147483647). Nilai NULL hanya diterima untuk relasi yang nullable di SQL.

Inventaris mendukung filter barang, kategori, gedung, lantai, ruangan, area,
sekolah, kondisi, status aset, dan tahun perolehan. Pencarian mencakup kode aset,
nomor inventaris, nama barang, dan nomor seri. Aset tanpa ruangan tetap muncul
karena rantai lokasi memakai LEFT JOIN. Filter sekolah/lokasi secara eksplisit
akan mengecualikan aset tanpa lokasi; ini bukan sistem multi-tenant atau guard
permission.

Master lokasi menyediakan filter status dirinya dan ancestor. Contohnya dropdown
ruangan aktif dapat menggunakan:

```php
$filters = [
    'status' => 'AKTIF',
    'status_lantai' => 'AKTIF',
    'status_gedung' => 'AKTIF',
    'status_area' => 'AKTIF'
];
$pilihan = $this->sarpras_ruangan->get_list($filters, 25, 0, 'nama_ruangan', 'ASC');
```

Tidak ada penyaringan status secara diam-diam. Hitungan anak mencakup semua
record, termasuk master nonaktif dan aset DIHAPUSKAN. Ini menjaga angka inventaris
total tetap lengkap; kebijakan card aset aktif ditetapkan pada Step 1.17.
`jumlah_lantai_terdaftar` berbeda dari `jumlah_lantai` deklaratif gedung.
Count anak memakai subquery berkorelasi pada FK berindeks, tanpa JOIN 1:N yang
menggandakan baris induk. Per halaman maksimal 100 induk; tidak ada query per
baris pada loop PHP. Optimasi lebih lanjut dinilai pada data aktual.

`get_condition_summary($ruanganId)` mengembalikan keenam kondisi dengan angka dari
database; bucket kosong bernilai 0. Untuk ID ruangan yang tidak ada, hasil juga
nol; controller harus memakai `get_by_id()` dahulu untuk membedakan 404.

Histori default diurutkan waktu DESC, lalu ID DESC. Indeks global waktu juga
memuat ID sebagai kolom kedua agar sesuai dengan urutan deterministik. Akun nullable/nonaktif tetap
ditampilkan melalui LEFT JOIN. Hanya nama, username, dan status actor dipilih;
password akun/GTK tidak diambil. Nama kosong dapat diberi fallback username oleh
view. Nilai `svg_id` dapat difilter secara case-sensitive, tanpa implementasi SVG.

Mutasi mengembalikan kode/nama ruangan, lantai, gedung, area, dan sekolah untuk
asal dan tujuan secara terpisah. Filter hierarki tersedia untuk kedua sisi.
Relasi ini membaca nama master terkini; tabel mutasi menyimpan ID lokasi, bukan
snapshot label. Jika nama atau parent ruangan diubah kemudian, tampilan histori
akan mengikuti master terbaru. CRUD lokasi nanti harus membatasi perubahan parent
yang dapat mengaburkan histori atau menambahkan snapshot melalui migration baru.

## Batas implementasi

Step 1.4 menyediakan pembacaan relationship dan pemeriksaan referensi. Belum ada
controller, route, view CRUD, metode tulis, atau proses kondisi/mutasi otomatis.
Metode tulis aset harus ditambahkan bersama transaksi, penguncian dan pencatatan
histori pada langkah CRUD/histori berikutnya; hindari update kondisi/lokasi yang
melewati histori. Audit transaksi nantinya memakai sistem logging existing.

Migration Step 1.3 tetap diperlukan sebelum model digunakan pada database tujuan.
Model tidak menjalankan CREATE/ALTER TABLE secara otomatis. Database SASTI yang
dikonfigurasi aplikasi belum diubah pada Step 1.4.

## Pengujian

```sh
/Applications/XAMPP/xamppfiles/bin/php tests/sarpras/models_test.php
```

Test menggunakan Loader, CI_Model dan adapter mysqli/Query Builder asli dari
folder `system/`, dengan superobject minimal dan database sementara lokal. Ia
tidak menjalankan autoload/login atau membaca konfigurasi koneksi DB aplikasi.
Helper logging test tidak menulis log aplikasi. Konteks HTTP_HOST localhost
disediakan agar config framework yang dibaca Loader dapat digunakan dari CLI.

Environment koneksi lokal sama seperti `tests/sarpras/schema_test.php`:
`SARPRAS_TEST_HOST`, `SARPRAS_TEST_SOCKET`, `SARPRAS_TEST_PORT`,
`SARPRAS_TEST_USER`, `SARPRAS_TEST_PASSWORD`. Host dibatasi lokal; nama database
acak `test_sarpras_models_*` dibuat dan dibersihkan setelah test.

Pengujian mencakup relasi seluruh model, hitungan yang tidak berlipat, NULL dan
parent/actor nonaktif, pemisahan deklarasi/relasi lantai, filter/search/sorting,
pagination inventaris, histori dengan waktu sama, dependensi lokasi historis,
penolakan input SQL injection, password tidak terpilih, pemetaan key SVG,
isolasi Query Builder, transaksi rollback dan kegagalan jika skema belum ada.

Hasil Step 1.4: **167 pemeriksaan integrasi model lulus** pada MariaDB lokal 10.4.27.
Database sementara berhasil dibersihkan; syntax check seluruh model juga lulus.
