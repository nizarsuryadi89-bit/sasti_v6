# SASTI Mobile (Expo)

Aplikasi mobile untuk guru, siswa, dan orang tua yang terhubung ke REST API SASTI.

## 1) Menjalankan Backend API

API sudah ditambahkan pada project CodeIgniter ini dengan endpoint:

- `POST /api/mobile/login`
- `GET /api/mobile/me`
- `GET /api/mobile/dashboard`
- `GET /api/mobile/absensi`
- `GET /api/mobile/reward`
- `GET /api/mobile/pelanggaran`
- `GET /api/mobile/notifikasi`
- `POST /api/mobile/notifikasi/read`
- `GET /api/mobile/siswa` (khusus guru)

Contoh base URL lokal:

- `http://localhost/sasti_v5`
- `http://192.168.1.10/sasti_v5` (agar bisa diakses HP dalam Wi-Fi yang sama)

## 2) Menjalankan Aplikasi Mobile

Masuk ke folder:

```bash
cd mobile-app
```

Install dependency:

```bash
npm install
```

Jalankan Expo:

```bash
npm run start
```

Lalu scan QR dari Expo Go.

## 3) Login Role

- Siswa: username/password dari tabel `users` (level `siswa`)
- Guru: username/password dari tabel `users` (level `guru`)
- Orang tua: `username = NIM siswa`, `password = tanggal lahir (YYYY-MM-DD)`

## Catatan

- Untuk role guru, saat membuka menu `Absensi/Reward/Pelanggaran`, isi NIM siswa yang ingin dilihat.
- Token API berlaku 7 hari.
