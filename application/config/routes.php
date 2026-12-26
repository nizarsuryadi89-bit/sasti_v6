<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$http_host = isset($_SERVER['HTTP_HOST']) ? strtolower($_SERVER['HTTP_HOST']) : '';

// Jika diakses dari subdomain siaga.sman4-tsm.sch.id atau siaga.*
if (strpos($http_host, 'siaga.') === 0) {
    $route['default_controller'] = 'auth';
} else {
    // Website utama sman4-tsm.sch.id atau akses root default
    $route['default_controller'] = 'web';
}

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Shortcut routes untuk website utama & portal
$route['web'] = 'web';
$route['profil'] = 'web/profil';
$route['profil/(:any)'] = 'web/profil/$1';
$route['berita'] = 'web/berita';
$route['berita/(:any)'] = 'web/berita_detail/$1';
$route['agenda-sekolah'] = 'web/agenda';
$route['direktori-guru'] = 'web/guru';
$route['fasilitas-sekolah'] = 'web/fasilitas';
$route['prestasi-sekolah'] = 'web/prestasi';
$route['ekskul-sekolah'] = 'web/ekskul';
$route['galeri-sekolah'] = 'web/galeri';
$route['galeri-aksi'] = 'web/galeri_aksi';
$route['galeri-aksi-siswa'] = 'web/galeri_aksi';
$route['kontak-sekolah'] = 'web/kontak';
$route['alumni'] = 'web/alumni';
$route['e-alumni'] = 'web/alumni';
$route['tracer-study'] = 'web/alumni';
$route['kantin'] = 'web/kantin';
$route['e-kantin'] = 'web/kantin';
$route['siaga'] = 'auth';
$route['sasti'] = 'auth';
$route['dashboard'] = 'home';

// Landing Page Mini Soccer (I-League Style)
$route['liga'] = 'minisoccer/liga';
$route['patas-league'] = 'minisoccer/liga';

// Layanan Lapor & Pengaduan Kebersihan Sekolah
$route['lapor'] = 'lapor/index';
$route['lapor/kirim'] = 'lapor/kirim';
$route['lapor/sukses'] = 'lapor/sukses';
$route['lapor/poster'] = 'lapor/poster_qr';
$route['lapor/poster_qr'] = 'lapor/poster_qr';
$route['lapor-kebersihan'] = 'lapor/index';
$route['kebersihan'] = 'pelanggaran_kelas';
$route['laporan-kebersihan'] = 'pelanggaran_kelas';

$route['pesan'] = 'pesan/index';
$route['pesan/(:any)'] = 'pesan/$1';

$route['raport/pdf'] = 'pelanggaran/cetak_pdf_semua';

// PatasAI STEP 2: halaman fondasi terautentikasi, tanpa endpoint provider AI.
$route['patas-ai'] = 'PatasAI/index';
$route['patas-ai/tools/run'] = 'PatasAI/run_tool';

// Pakai nama controller unik agar Sarpras.php tidak menutupi direktori sarpras/Module.php.
$route['sarpras'] = 'sarpras_module/index/dashboard';
$route['sarpras/dashboard'] = 'sarpras_module/index/dashboard';
$route['sarpras/area'] = 'sarpras_module/index/area';
$route['sarpras/gedung'] = 'sarpras_module/index/gedung';
$route['sarpras/lantai'] = 'sarpras_module/index/lantai';
$route['sarpras/ruangan'] = 'sarpras_module/index/ruangan';
$route['sarpras/kategori_barang'] = 'sarpras_module/index/kategori_barang';
$route['sarpras/barang'] = 'sarpras_module/index/barang';
$route['sarpras/inventaris'] = 'sarpras_module/index/inventaris';
$route['sarpras/module/index/(:any)'] = 'sarpras_module/index/$1';
$route['sarpras/module/save/(:any)'] = 'sarpras_module/save/$1';
$route['sarpras/module/delete/(:any)/(:num)'] = 'sarpras_module/delete/$1/$2';
$route['sarpras/module/sync_campus_rooms'] = 'sarpras_module/sync_campus_rooms';
$route['sarpras/module/seed_school_assets'] = 'sarpras_module/seed_school_assets';

// Persuratan Kedinasan & Penomoran Surat Berurutan
$route['persuratan'] = 'persuratan';
$route['surat/persuratan'] = 'persuratan';
$route['surat/persuratan/(:any)'] = 'persuratan/$1';

// Portal Kuis Siswa Umum / Eksternal
$route['kuis_umum'] = 'kuis_umum/index';
$route['kuis_umum/index'] = 'kuis_umum/index';
$route['kuis_umum/index/(:any)'] = 'kuis_umum/index/$1';
$route['kuis_umum/cari'] = 'kuis_umum/cari';
$route['kuis_umum/ikut'] = 'kuis_umum/ikut';
$route['kuis_umum/ikut/(:any)'] = 'kuis_umum/ikut/$1';
$route['kuis_umum/ikuti'] = 'kuis_umum/ikuti';
$route['kuis_umum/ikuti/(:any)'] = 'kuis_umum/ikuti/$1';
$route['kuis_umum/(:any)'] = 'kuis_umum/$1';
$route['kuis_umum/(:any)/(:any)'] = 'kuis_umum/$1/$2';

// Dukungan URL Casing Kuis_umum
$route['Kuis_umum'] = 'kuis_umum/index';
$route['Kuis_umum/index'] = 'kuis_umum/index';
$route['Kuis_umum/index/(:any)'] = 'kuis_umum/index/$1';
$route['Kuis_umum/cari'] = 'kuis_umum/cari';
$route['Kuis_umum/ikut'] = 'kuis_umum/ikut';
$route['Kuis_umum/ikut/(:any)'] = 'kuis_umum/ikut/$1';
$route['Kuis_umum/ikuti'] = 'kuis_umum/ikuti';
$route['Kuis_umum/ikuti/(:any)'] = 'kuis_umum/ikuti/$1';
$route['Kuis_umum/(:any)'] = 'kuis_umum/$1';
$route['Kuis_umum/(:any)/(:any)'] = 'kuis_umum/$1/$2';

// Modul Kurikulum Center SASTI v6
$route['kurikulum'] = 'kurikulum/index';
$route['kurikulum/index'] = 'kurikulum/index';
$route['kurikulum/(:any)'] = 'kurikulum/$1';
$route['kurikulum/(:any)/(:any)'] = 'kurikulum/$1/$2';

// Live 3D Monitoring Sekolah & KBM
$route['live'] = 'live/index';
$route['live/(:any)'] = 'live/$1';

// Modul Simulasi Pembelajaran Game 3D (EduQuest 3D)
$route['game3d'] = 'game3d/index';
$route['game3d/(:any)'] = 'game3d/$1';
$route['game3d/(:any)/(:any)'] = 'game3d/$1/$2';
$route['game3d/(:any)/(:any)/(:any)'] = 'game3d/$1/$2/$3';

