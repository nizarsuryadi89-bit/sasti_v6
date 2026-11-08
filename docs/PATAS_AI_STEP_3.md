# PATASAI STEP 3 REPORT

Tanggal: **30 Oktober 2026 (Asia/Jakarta)**

## 1. Summary

STEP 3 menambahkan tiga controlled data tools tanpa provider AI, LLM, RAG, vector database, AI-generated SQL, WhatsApp, atau keputusan otomatis. Semua panggilan melewati registry allowlist, validasi parameter, autentikasi akun aktif, authorization berbasis relasi objek, query read-only terproyeksi, structured result, dan audit metadata minimal.

Sumber keterlambatan yang dipakai adalah transaksi `tbl_pelanggaran_siswa` dengan master terverifikasi `53`, `111`, dan `112`. Master `151` berisi keterlambatan pengumpulan tugas dan sengaja tidak dihitung sebagai keterlambatan hadir sekolah.

Migration fondasi STEP 2 belum dapat diterapkan ke database SASTI aktif karena kontrol keamanan lingkungan menolak DDL persisten. Tool gagal tertutup dengan `DATA_NOT_AVAILABLE` bila `tbl_ai_tool_logs` belum tersedia; quick action tidak akan mengembalikan data tanpa audit log. Migration dan seluruh jalur data berhasil diuji pada database sementara.

## 2. Architecture

```text
Authenticated user
  → PatasAI controller / quick action
  → Patas_ai_tool_registry (fixed allowlist + schema validation)
  → Patas_ai_authorization (actor, capability, object scope)
  → Patas_ai_tool_model (fixed CI Query Builder reads)
  → SASTI database
  → minimal structured result
  → tbl_ai_tool_logs (sanitized metadata)
```

Tidak ada service layer global yang konsisten pada SASTI. Karena itu implementasi mengikuti pola existing berupa CI library untuk policy/registry dan CI model untuk akses data. Controller tidak membentuk query dan model tidak menerima SQL, nama tabel, select, join, where, order, atau sort dari request.

## 3. Files Created

- `application/libraries/Patas_ai_authorization.php`
- `application/libraries/Patas_ai_tool_registry.php`
- `application/models/Patas_ai_tool_model.php`
- `tests/patas_ai/controlled_tools_test.php`
- `tests/patas_ai/data_model_test.php`
- `docs/PATAS_AI_STEP_3.md`

## 4. Files Modified

- `application/controllers/PatasAI.php` — endpoint controlled tool, token form, status tools.
- `application/libraries/Patas_ai_access.php` — token form tool berbasis session.
- `application/views/ai_chat.php` — quick action keterlambatan tanpa AI dan status STEP 3.
- `application/config/routes.php` — route POST controlled tool.
- `tests/patas_ai/foundation_test.php` — ekspektasi quick action STEP 3.

Tidak ada modul keterlambatan, BK, akademik, kuis, ekskul, PILKETOS, perpustakaan, atau WhatsApp existing yang diubah.

## 5. Tool Registry

Registry hanya memuat tiga nama berikut:

| Tool | Permission | Handler | Status |
| --- | --- | --- | --- |
| `get_current_user_context` | authenticated | fixed internal handler | active |
| `get_lateness_summary` | student or authorized class scope | fixed internal handler | active |
| `get_class_summary` | authorized class scope | fixed internal handler | active |

Definisi yang diekspos registry tidak menyertakan callable bebas. Nama asing ditolak dengan `INVALID_PARAMETER`. Handler tidak dapat ditentukan melalui request.

## 6. Tools Implemented

### get_current_user_context

Menghasilkan identitas internal minimal dari resolver STEP 2. Tidak mengambil password, token, session secret, API key, NIK, NISN, telepon, alamat, biometrik, atau data orang tua.

Contoh sintetis:

```json
{
  "success": true,
  "tool": "get_current_user_context",
  "data": {
    "user_id": 101,
    "name": "User Uji",
    "role": "walikelas",
    "guru_id": 7,
    "siswa_id": null,
    "kelas_id": 33,
    "wali_kelas_id": 7
  },
  "meta": {
    "requested_by": 101,
    "generated_at": "2026-10-30T08:00:00+07:00"
  }
}
```

### get_lateness_summary

Input allowlist: `date_from`, `date_to`, `kelas_id`, `student_id`. Default periode adalah hari ini. Rentang maksimum 31 hari. `kelas_id` harus integer positif; `student_id` mengikuti domain NIM SASTI dan hanya menerima alfanumerik/hyphen maksimum 20 karakter.

Query memakai CI Query Builder, fixed table/join/fields, fixed lateness IDs, active student filter, authorization scope, agregasi DB, maksimum 200 baris detail, dan tanpa N+1. Tanpa filter kelas/siswa eksplisit, hasil hanya agregat dan `students` kosong.

Contoh sintetis terotorisasi:

```json
{
  "success": true,
  "tool": "get_lateness_summary",
  "data": {
    "period": {"from": "2026-10-30", "to": "2026-10-30"},
    "total_late": 2,
    "students": [
      {"student_id": "A", "name": "Student A", "kelas_id": 33, "kelas": "XI-3", "late_count": 2}
    ],
    "definition": "Catatan pelanggaran keterlambatan master 53, 111, dan 112; siswa aktif.",
    "scope": "authorized_detail"
  },
  "meta": {"requested_by": 101, "generated_at": "2026-10-30T08:00:00+07:00"}
}
```

Contoh agregat memuat `total_late` tetapi `students: []`.

### get_class_summary

Menghasilkan identitas kelas, tahun ajaran, jumlah siswa aktif, dan total keterlambatan hari ini. Domain lain sengaja tidak dipaksakan:

```json
{
  "success": true,
  "tool": "get_class_summary",
  "data": {
    "kelas_id": 33,
    "kelas": "XI-3",
    "tahun_ajaran": "2026/2027",
    "total_students": 1,
    "attendance_summary": {"status": "not_available"},
    "lateness_summary": {"status": "available", "date": "2026-10-30", "total_late": 2},
    "violation_summary": {"status": "not_available"},
    "reward_summary": {"status": "not_available"},
    "academic_summary": {"status": "not_available"}
  }
}
```

## 7. Authorization Rules

| Actor | Lateness | Class summary |
| --- | --- | --- |
| Guest / akun tidak aktif | deny | deny |
| Siswa | hanya NIM dirinya; kelas lain ditolak | deny karena memuat agregat siswa lain |
| Wali kelas | kelas aktif dengan `rombel.walikelas_id = guru_id` | hanya kelas binaan aktif |
| Guru mapel | rombel aktif yang ada pada `tbl_jadwal` miliknya | hanya rombel jadwal aktif |
| BK | rombel aktif dengan `gurubp_id`, atau siswa dengan `siswa.gurubp_id` yang sama | hanya rombel binaan aktif |
| Role lain termasuk admin/wakasek/kepsek | deny tanpa relasi/capability objek eksplisit | deny tanpa relasi/capability objek eksplisit |

Jabatan tidak menjadi bypass. Actor, role, guru ID, siswa ID, dan scope kelas selalu berasal dari server/session yang diverifikasi ulang ke DB, bukan parameter tool.

## 8. Data Filtering

- Hanya siswa `status = 1`.
- Hanya fixed lateness IDs `53`, `111`, `112`.
- Tanggal dibatasi 31 hari dan menggunakan kolom DATE.
- Filter kelas/siswa selalu berada di query sebelum data diambil.
- Scope kosong berarti deny, bukan menghilangkan WHERE.
- Tidak ada alamat, NIK/NISN, nomor telepon, orang tua, kesehatan, biometrik, password, konseling, foto, alasan, keterangan pelanggaran, atau identitas pencatat.
- Daftar nama hanya muncul bila pemanggil meminta filter kelas/siswa eksplisit dan authorization objek lulus.

## 9. Audit Logging

Setiap panggilan authenticated berusaha menulis `tbl_ai_tool_logs`. Data yang ditulis:

- conversation ID tervalidasi atau null;
- authoritative `users.id`;
- fixed tool name;
- tanggal dan boolean keberadaan filter, tanpa NIM/kelas mentah;
- ringkasan seperti `2 lateness records returned`;
- status `success`, `denied`, atau `failed`;
- timestamp.

Raw result, nama siswa, prompt, SQL, stack trace, dan payload data tidak dicatat. Hasil sukses tidak dikembalikan bila audit log belum tersedia/gagal; respons menjadi `DATA_NOT_AVAILABLE`. Guest tidak dapat dicatat pada tabel STEP 2 karena `user_id` adalah FK wajib dan menerima `UNAUTHENTICATED` sebelum query data.

## 10. Structured Response Format

Sukses:

```json
{"success":true,"tool":"get_lateness_summary","data":{},"meta":{"requested_by":101,"generated_at":"..."}}
```

Gagal:

```json
{"success":false,"tool":"get_lateness_summary","error":{"code":"FORBIDDEN","message":"Anda tidak memiliki izin untuk mengakses data tersebut."}}
```

Kode internal: `UNAUTHENTICATED`, `FORBIDDEN`, `INVALID_PARAMETER`, `NOT_FOUND`, `DATA_NOT_AVAILABLE`, dan `INTERNAL_ERROR`. Respons tidak memuat SQL, schema, stack trace, password, credential, atau path server.

## 11. Security Testing

- Guest endpoint nyata: HTTP 401 + `UNAUTHENTICATED`.
- Student A meminta dirinya: allow.
- Student A meminta Student B: `FORBIDDEN`.
- Wali XI-3 meminta kelas 33: allow.
- Wali XI-3 meminta kelas 34: `FORBIDDEN`.
- `kelas_id = "1 OR 1=1"`: `INVALID_PARAMETER` sebelum query.
- Parameter asing `where=1=1`: ditolak.
- Rentang tanggal >31 hari: ditolak.
- Quick action memakai POST, token session 256-bit, XHR, dan fixed tool name.
- Tidak ada endpoint test/debug production; skenario developer dijalankan melalui automated CLI tests.

## 12. Performance Notes

Lateness memakai agregasi database, join tunggal per query, fixed projections, bounded date range, dan tidak menjalankan query per siswa. Detail dibatasi 200 grup. Class summary melakukan query terpisah yang jumlahnya konstan, bukan bergantung jumlah siswa.

Metadata aktif menunjukkan `tbl_pelanggaran_siswa` hanya memiliki primary key; belum ada indeks komposit untuk tanggal/pelanggaran/NIM. Query periode besar dapat membutuhkan indeks di tahap terpisah setelah `EXPLAIN` dan pengukuran produksi. Cache belum ditambahkan. Cache masa depan wajib terikat actor, scope, policy, parameter, dan TTL.

## 13. Test Results

| Suite | Hasil |
| --- | --- |
| PHP lint seluruh file PatasAI/STEP 3 | PASS |
| Foundation static checks | PASS |
| Authorization/payload scenarios | PASS, 8 checks |
| Data model integration dengan fixture sintetis | PASS, 7 checks |
| Migration schema test database sementara | PASS, 8 checks |
| Guest HTTP controlled-tool endpoint | PASS, HTTP 401 JSON |
| Database test cleanup | PASS; database sementara dihapus |

Data model test membuktikan ID 151 tidak ikut dihitung, agregat tidak membawa nama, detail dikelompokkan, jumlah siswa active-only, identitas kelas minimal, dan audit summary tersimpan.

## 14. Known Limitations

1. Migration STEP 2 belum diterapkan ke database aktif karena DDL persisten ditolak kontrol lingkungan. Menu PatasAI, conversation tables, dan audit table belum live. Controlled tools sengaja gagal tertutup sampai tersedia.
2. Authorized end-to-end UI dengan akun sekolah nyata tidak dijalankan; tidak ada credential test yang digunakan/dibuat.
3. `tbl_menu` hanya mengatur akses modul. Tool data memakai relasi objek konservatif; role admin/wakasek/kepsek belum diberi school-wide capability.
4. Mapping orang tua–anak belum dapat dipercaya, sehingga tool data orang tua belum diaktifkan.
5. `get_class_summary` belum menggabungkan presensi, reward, pelanggaran umum, atau akademik karena sumber/periode/rilis belum disahkan.
6. Keterlambatan mendefinisikan satu transaksi pelanggaran sebagai satu catatan; belum menduplikasi/merekonsiliasi `absensi_siswa.keterangan = kesiangan` agar tidak double-count.
7. Audit guest tidak dapat masuk `tbl_ai_tool_logs` karena FK user wajib; web access log tetap berada di luar scope STEP 3.

## 15. Recommendation for STEP 4

Sebelum provider AI:

1. dapatkan approval eksplisit untuk menerapkan migration STEP 2, backup, dan verifikasi postflight;
2. uji UI/tool menggunakan akun uji resmi untuk siswa, wali, guru mapel, dan BK;
3. tetapkan capability terpisah untuk agregat sekolah bagi wakasek/kepsek/admin tanpa bypass otomatis;
4. sahkan definisi presensi dan rekonsiliasi pelanggaran vs `absensi_siswa.kesiangan`;
5. ukur query dengan `EXPLAIN`, lalu usulkan indeks dalam migration terpisah bila diperlukan;
6. baru setelah itu rancang adapter provider dengan minimisasi, retensi, secret management, kill switch, dan tool-call schema fixed.

STEP 4 tidak dikerjakan.
