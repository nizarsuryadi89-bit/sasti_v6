# SASTI PWA dan notifikasi pengumuman

PWA ditambahkan ke template bersama `application/views/head.php`, sehingga halaman login dan dashboard yang memakai template tersebut memiliki manifest dan service worker. Halaman cetak dan portal mandiri tidak ditambahkan tombol pemasangan. Folder Flutter/React Native tidak diubah.

## Menjalankan PWA

1. Unggah perubahan aplikasi, `manifest.webmanifest`, `sw.js`, dan aset PWA dengan struktur folder yang sama.
2. Gunakan HTTPS untuk server yang diakses dari HP. `http://localhost` dapat dipakai untuk pengujian di komputer yang sama; HTTP dengan alamat IP LAN tidak mendukung service worker.
3. Domain tujuan: **https://siaga.sman4-tsm.sch.id/**. Jika memakai reverse proxy atau menjalankan cron, set `APP_BASE_URL=https://siaga.sman4-tsm.sch.id/`. Gunakan nilai yang sama untuk proses web dan cron. Pengembangan lokal tetap mengikuti alamat localhost selama environment tersebut tidak dipasang.
4. Android/Chrome: buka aplikasi, lalu gunakan **Pasang SASTI** jika browser menyediakan prompt atau menu **Install app/Tambahkan ke layar utama**. Kemunculan prompt bergantung pada browser.
5. iPhone/iPad: di Safari pilih **Bagikan → Tambahkan ke Layar Utama**, lalu buka dari ikonnya. Push memerlukan iOS/iPadOS 16.4+.

Manifest dan worker memakai scope direktori aplikasi, sehingga mendukung pemasangan di root maupun subfolder. Hanya halaman offline, ikon, CSS PWA, dan JS PWA yang disimpan di Cache Storage. Halaman login, data pengguna, nilai, API, unggahan, serta respons POST tidak disimpan oleh service worker. Saat offline, data sekolah tetap membutuhkan koneksi dan pengiriman formulir tidak diantrekan otomatis.

Jika aset publik PWA diubah, naikkan `VERSION` di `sw.js`. Worker baru aktif ketika tab yang memakai worker lama ditutup; sesi dan formulir tidak dipaksa dimuat ulang.

## Aktivasi push pengumuman di server

Kode integrasi tersedia, tetapi **push belum aktif secara default**. Aktivasi membutuhkan konfigurasi server berikut. Aplikasi web tetap dapat memakai PHP 7.4; proses pengirim CLI memakai PHP 8.2+ dan dependensi terpisah. Tidak diperlukan Firebase project atau layanan push berbayar.

1. Terapkan `docs/pwa.sql` pada database SASTI yang benar. Skrip hanya menambahkan tabel `tbl_pwa_subscriptions` dan `tbl_pwa_queue`.
2. Dengan PHP 8.2+ dan Composer, jalankan dari root proyek:

   ```sh
   composer install --working-dir=application/third_party/web-push --no-dev --no-plugins --no-scripts
   php application/third_party/web-push/generate-keys.php
   ```

   Pastikan Composer menggunakan PHP 8.2+. Ekstensi cURL, OpenSSL, dan mbstring diperlukan. Pembuat kunci menolak menimpa kunci lama. Jangan mengganti kunci setelah ada langganan perangkat. File kunci harus dapat dibaca oleh proses web dan cron; gunakan pemilik/grup server yang tepat dengan izin terbatas. Direktori `application/` harus tetap diblokir dari akses HTTP, termasuk pada konfigurasi Nginx.

3. Atur environment untuk web **dan** cron:

   ```text
   APP_BASE_URL=https://siaga.sman4-tsm.sch.id/
   PWA_VAPID_SUBJECT=https://siaga.sman4-tsm.sch.id/
   PWA_PUSH_ENABLED=1
   ```

   Kunci juga dapat diberikan melalui `PWA_VAPID_PUBLIC_KEY` dan `PWA_VAPID_PRIVATE_KEY`, sebagai pengganti file lokal. Private key tidak pernah dikirim ke browser.

   Untuk Apache, contoh environment tersedia di `docs/pwa-apache.conf.example`. Tempelkan pada VirtualHost atau konfigurasi hosting domain tersebut. File contoh tidak diaktifkan otomatis. `subject` sudah memakai domain ini sebagai nilai bawaan.

4. Tambahkan cron setiap menit. Gunakan executable PHP 8.2+ dan environment yang sama seperti langkah sebelumnya:

   ```cron
   * * * * * cd /path/ke/sasti_v6 && /path/ke/php82 index.php pwa send >> /path/ke/log/pwa.log 2>&1
   ```

   Pastikan `application/cache/` dapat ditulis. File lock mencegah dua pengirim pada satu server berjalan bersamaan. Untuk banyak server, jalankan cron pada satu server pengirim saja. Setiap proses menangani maksimal 50 pesan; tambah frekuensi/kapasitas sesuai jumlah pelanggan. Gangguan pengiriman dicoba ulang hingga lima kali dengan jeda bertambah. Pantau log dan tabel antrean untuk baris `attempts = 5`; tidak ada pengiriman ulang otomatis setelah batas tersebut. Bersihkan antrean lama dan langganan akun/pengumuman yang sudah dihapus secara berkala sesuai kebijakan retensi.

5. Login di perangkat, tekan **Aktifkan notifikasi**, lalu berikan izin. Tanpa konfigurasi lengkap tombol tidak muncul. Pengguna bisa memilih **Matikan notifikasi** atau logout untuk melepas langganan perangkat. Panel yang ditutup dapat dibuka kembali lewat **Profil → Pengaturan aplikasi & notifikasi**. Izin browser tetap dapat dicabut melalui pengaturan perangkat. Setelah logout dan login kembali, langganan browser yang masih berizin dapat ditautkan kembali ke akun yang baru login.

## Perilaku pengumuman

- Pengumuman baru dengan status `aktif`, atau perubahan draft menjadi `aktif`, membuat antrean untuk perangkat yang sudah berlangganan. Publikasi saat push dimatikan tidak dikirim mundur setelah aktivasi.
- Target mengikuti `target_level`: `semua` atau level akun penerima. Pengirim memeriksa kembali status pengumuman, status akun bila tersedia, dan target sebelum mengirim. Perubahan isi pengumuman yang sudah aktif tidak memicu kirim ulang.
- Notifikasi layar kunci hanya berisi pemberitahuan umum. Ketukan membuka detail pengumuman melalui `pwa/pengumuman/{id}`, yang memeriksa login dan hak penerima. Jika sesi berakhir, pengguna harus login; ketuk kembali notifikasi setelah login untuk membuka detail.
- Pengiriman memakai antrean agar penyimpanan pengumuman tidak menunggu koneksi ke seluruh perangkat. Berhasil dikirim ke layanan push belum menjamin perangkat langsung menampilkannya; koneksi, izin, dan pengaturan OS memengaruhi penerimaan.
- Endpoint langganan hanya menerima akun login, POST, dan token CSRF khusus sesi. URL layanan push dibatasi ke provider browser; browser tidak dapat meminta server mengirim ke URL sembarang.

## Verifikasi sebelum digunakan

- Di DevTools → Application, periksa manifest, scope worker, dan tiga ukuran ikon.
- Pasang di Android dan iPhone yang didukung. Uji online → offline → coba lagi. Pastikan cache hanya memuat daftar aset publik.
- Dengan akun uji pada server staging, aktifkan notifikasi. Publikasikan pengumuman `siswa`: siswa menerima, guru/orang tua tidak menerima. Ulangi untuk `semua`.
- Draft dan edit pengumuman aktif tidak membuat pesan baru. Pengumuman yang dinonaktifkan sebelum cron berjalan tidak dikirim.
- Uji saat PWA di latar belakang, ketuk notifikasi, matikan notifikasi, logout, serta ganti akun pada perangkat yang sama.
- Jalankan pengujian lokal tanpa pengiriman: `node --test tests/pwa/service-worker.test.cjs`, `php tests/pwa/push-test.php`, dan `php tests/pwa/publication-test.php`. Dengan PHP 8.2+ dan dependensi terpasang, jalankan `php tests/pwa/sender-test.php` serta `php tests/pwa/crypto-smoke.php`.

Referensi: [MDN instalasi PWA](https://developer.mozilla.org/en-US/docs/Web/Progressive_web_apps/Guides/Making_PWAs_installable), [WebKit Web Push iOS](https://webkit.org/blog/13878/web-push-for-web-apps-on-ios-and-ipados/), [pustaka Web Push PHP](https://github.com/web-push-libs/web-push-php).

Validasi lokal: pemeriksaan sintaks PHP 7.4, lima pengujian service worker/manifest, pemeriksaan autentikasi dan CSRF, siklus publikasi, penargetan pengirim, retry, serta enkripsi Web Push dengan HTTP tiruan lulus. Chrome memverifikasi worker aktif pada scope subfolder, enam aset publik dalam cache, panel pemasangan, halaman offline, dan pemulihan lewat Coba lagi. Audit dependensi tidak menemukan advisori kerentanan. Belum dilakukan migrasi database aplikasi atau pengiriman push ke perangkat nyata.
