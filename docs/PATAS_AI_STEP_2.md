# PATASAI STEP 2 REPORT

Tanggal: **30 Oktober 2026 (Asia/Jakarta)**

## 1. Summary

Fondasi modul **PatasAI — Asisten Cerdas Ekosistem SASTI** telah dibangun mengikuti pola CodeIgniter 3 dan layout existing. Implementasi lama yang memanggil Gemini, memuat data sekolah lintas modul, dan menyediakan endpoint `ask()`/`analyze_data()` telah diganti dengan halaman placeholder yang terautentikasi dan tidak mengakses provider AI maupun data analitik.

STEP 2 menyediakan route, controller GET-only, permission guard berbasis akun aktif dan role/menu existing, user context internal, UI responsif, chat placeholder, enam quick action disabled, status development, serta migration manual untuk tabel percakapan dan audit tool.

Migration lulus pengujian pada database sementara. **Migration belum diterapkan ke database SASTI aktif** karena eksekusi DDL persisten ditolak oleh kontrol keamanan lingkungan setelah preflight. Tidak ada upaya bypass dilakukan. Karena itu menu dan tabel belum tersedia pada database aktif sampai migration diterapkan secara eksplisit.

## 2. Files Created

- `application/libraries/Patas_ai_access.php` — resolver akun aktif, role terkini, izin menu, dan user context minimal.
- `application/migrations/sql/202610300001_patas_ai_foundation.sql` — tiga tabel foundation dan seed menu `PatasAI`.
- `tests/patas_ai/foundation_test.php` — pemeriksaan statis route, guard, placeholder, dan larangan integrasi AI.
- `tests/patas_ai/schema_test.php` — integration test migration pada database sementara dengan cleanup.
- `docs/PATAS_AI_STEP_2.md` — laporan implementasi ini.

## 3. Files Modified

- `application/controllers/PatasAI.php` — implementasi provider/data lama diganti controller fondasi terautentikasi dengan `index()` dan status modul.
- `application/views/ai_chat.php` — chat AI lama diganti UI placeholder aman dan responsif.
- `application/config/routes.php` — route bernama `/patas-ai` ditambahkan.

Tidak ada controller/model/modul lain yang direfactor. `application/views/head.php` tidak perlu diubah karena sidebar existing sudah membaca `tbl_menu` secara dinamis.

## 4. Routes

| URL | Handler | Method | Akses |
| --- | --- | --- | --- |
| `/patas-ai` | `PatasAI::index()` | GET | Akun aktif dan role yang diizinkan oleh baris `tbl_menu` |

Tidak ada route `ask`, provider, tool, SQL, analitik, atau action. Method selain GET menerima HTTP 405. Routing default tidak memberi fungsi publik lain karena controller hanya memiliki `index()` sebagai method public selain constructor.

## 5. Database Changes

Migration: `application/migrations/sql/202610300001_patas_ai_foundation.sql`.

| Tabel | Fungsi | Relasi utama |
| --- | --- | --- |
| `tbl_ai_conversations` | Metadata percakapan | `user_id → users.id` |
| `tbl_ai_messages` | Pesan percakapan masa depan | `conversation_id → tbl_ai_conversations.conversation_id`; `user_id → users.id` |
| `tbl_ai_tool_logs` | Audit metadata tool masa depan | conversation nullable dan `user_id → users.id` |

Semua FK menggunakan `RESTRICT`. Role message dibatasi `user`, `assistant`, `system`, dan `tool`. Status conversation serta tool log memakai CHECK allowlist. Indeks tersedia untuk actor, conversation, tool, dan waktu. Tabel tidak memiliki field password, session, API key, authentication token, credential DB, atau credential WhatsApp.

Migration juga menambahkan satu baris `tbl_menu`:

- title: `PatasAI`;
- URL: `patas-ai`;
- icon existing: `bi bi-stars`;
- active: `1`;
- role disimpan dalam `akses_role`, sehingga dapat dikelola melalui pengaturan menu existing.

Preflight read-only database aktif menemukan MariaDB 11.8.9, `users.id INT(11)` signed, parent InnoDB, dan belum ada ketiga tabel maupun menu tersebut. Penerapan live tidak dilakukan karena kontrol keamanan menolak DDL persisten. Migration berhasil dijalankan dan dibersihkan pada database test acak.

## 6. Authentication Integration

`Patas_ai_access` mengambil `user_id` hanya dari session existing, lalu memeriksa ulang akun pada `users` dan menolak akun yang tidak ditemukan atau `aktif != 1`.

- guest HTML diarahkan ke `auth`;
- akun nonaktif ditolak;
- kegagalan pemeriksaan DB gagal tertutup;
- controller tidak menerima actor/user ID dari request;
- session role tidak cukup sendiri: base role, `tbl_role_akses`, dan assignment dinamis wali/BK diperiksa ulang.

Pengujian HTTP lokal terhadap `/index.php/patas-ai` sebagai guest menghasilkan `307 Temporary Redirect` ke `/auth`.

## 7. Permission Integration

Izin halaman menggunakan sistem existing:

1. mengambil konfigurasi menu aktif dari `tbl_menu.url = 'patas-ai'`;
2. membaca `akses_role` dari baris tersebut;
3. memvalidasi `current_role` terhadap akun/assignment DB terkini;
4. mengizinkan hanya bila role aktif ada dalam `akses_role`.

Tidak ada user ID yang di-hardcode. Controller tidak memiliki daftar role akses sendiri. Seed awal role berada pada data permission menu dan selanjutnya dapat dikelola melalui UI pengaturan menu existing. Sidebar existing otomatis menampilkan menu berdasarkan baris `tbl_menu` dan role aktif.

## 8. User Context

Context internal yang disediakan:

- `user_id`;
- `nama`;
- `role`;
- `guru_id` bila akun guru dapat dipetakan;
- `siswa_id` bila akun siswa dapat dipetakan;
- `kelas_id` bila relasi langsung tersedia;
- `wali_kelas_id` bila relasi rombel tersedia.

Context tidak dikirim ke provider, tidak disimpan ke database, dan tidak digunakan untuk query analitik. Parent-child mapping tidak ditebak dari pola username/nomor telepon pada STEP 2.

## 9. UI Implementation

Halaman menggunakan `head`, `components/header`, dan `footer` existing serta Bootstrap/Bootstrap Icons yang sudah dimuat SASTI. Fitur UI:

- judul `PatasAI` dan subjudul `Asisten Cerdas Ekosistem SASTI`;
- greeting nama user yang di-escape;
- tagline yang diminta;
- chat input placeholder maksimum 500 karakter;
- submit hanya menampilkan pemberitahuan development di browser dan tidak mengirim request;
- enam quick action disabled dengan badge `Segera Hadir`;
- sembilan indikator status development;
- layout Bootstrap responsif untuk desktop, tablet, dan smartphone.

Tidak ada library frontend baru. Library Markdown lama dihapus. Input tidak dirender dengan `innerHTML`.

## 10. Security Checks

- Tidak ada API key atau credential baru.
- Literal provider/API key dan pemanggilan cURL dari PatasAI lama tidak lagi berada pada controller PatasAI.
- Tidak ada OpenAI, Gemini, Claude, LLM, RAG, vector database, function calling, AI SQL, query data siswa, WhatsApp AI, atau AI action.
- Tidak ada endpoint public PatasAI.
- Tidak ada raw SQL dari input user.
- Tidak ada POST server pada chat placeholder; CSRF global existing tidak diperluas atau dilewati.
- Data output UI memakai `html_escape`; perubahan notice memakai `textContent`.
- Parameter route tidak tersedia dan method HTTP dibatasi GET.
- Foreign key mengarah ke akun existing, tanpa membuat tabel user baru.
- Tool log hanya fondasi skema; tidak ada tool yang dijalankan.

## 11. Tests Performed

| Test | Hasil |
| --- | --- |
| PHP lint controller, access library, view, route, dan test | PASS |
| Static foundation test | PASS, 15 pemeriksaan |
| Migration pada database sementara MariaDB lokal | PASS |
| Tiga tabel foundation dibuat | PASS |
| Seed menu dibuat tepat satu kali pada database test | PASS |
| Empat role message valid diterima | PASS |
| Role message asing ditolak | PASS |
| FK user asing ditolak | PASS |
| `ON DELETE RESTRICT` user | PASS |
| Rollback transaksi tool log | PASS |
| Cleanup database test | PASS |
| Guest `/patas-ai` redirect ke `/auth` | PASS, HTTP 307 |
| Scan provider/API/SQL bebas pada modul PatasAI | PASS, tidak ditemukan |

Pengujian browser dengan akun authorized belum dilakukan karena tidak ada credential test yang digunakan atau dibuat. Rendering dilindungi oleh lint/static checks dan jalur guard, tetapi verifikasi visual login nyata tetap perlu dilakukan setelah migration diterapkan dan akun uji resmi tersedia.

## 12. Issues / Technical Debt

1. **Migration belum diterapkan ke database aktif.** Akibatnya acceptance criterion menu/tabel live belum dapat dinyatakan selesai. Terapkan migration hanya setelah approval eksplisit, backup, dan pemeriksaan target.
2. Proyek memakai SQL migration manual, bukan CI Migration dengan `up/down`; rollback DDL otomatis tidak tersedia. Integration test membuktikan rollback DML dan menghapus seluruh database test. Pada database aktif, rollback skema harus berupa change terencana dan tidak boleh DROP bila sudah berisi histori.
3. `tbl_menu.akses_role` adalah CSV dan bukan permission CRUD granular. STEP 2 menggunakannya karena itulah convention sidebar existing; policy tool/data STEP 3 tetap harus lebih ketat.
4. Mapping orang tua–anak existing belum cukup kuat, sehingga tidak dimasukkan ke context pada fondasi ini.
5. Assignment wali/BK existing tidak sepenuhnya seragam terhadap tahun aktif. Fondasi hanya mengenali role halaman; itu belum boleh dianggap scope akses data.
6. Database aktif memakai collation `tbl_menu` berbeda dari tabel AI; tidak ada FK string sehingga tidak mengganggu migration, tetapi normalisasi role tetap perlu dijaga.

## 13. Recommendation for STEP 3

Jangan mulai provider AI atau tool data sampai migration aktif, akses authorized diuji, serta policy data disahkan. STEP 3 sebaiknya:

1. menetapkan capability, object scope, field allowlist, periode, dan denylist per persona;
2. membuat dispatcher tool read-only dengan schema ketat, tanpa generic SQL/table/file/HTTP tool;
3. memulai satu tool berisiko rendah memakai fixture sintetis dan koneksi SELECT-only;
4. menambahkan audit allow/deny tanpa menyimpan payload sensitif;
5. menguji lintas siswa, lintas kelas, role dicabut, akun nonaktif, scope kosong, cache/replay, dan prompt injection;
6. menetapkan provider, retensi, secret management, minimisasi, dan persetujuan sekolah sebelum data nyata keluar.

STEP 3 tidak dikerjakan dalam perubahan ini.
