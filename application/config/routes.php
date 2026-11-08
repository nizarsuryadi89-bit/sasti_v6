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

$route['raport/pdf'] = 'pelanggaran/cetak_pdf_semua';

// PatasAI STEP 2: halaman fondasi terautentikasi, tanpa endpoint provider AI.
$route['patas-ai'] = 'PatasAI/index';
$route['patas-ai/tools/run'] = 'PatasAI/run_tool';

// Sarpras Step 1.5: gerbang berizin; route CRUD diganti bertahap berikutnya.
$route['sarpras'] = 'sarpras/module/index/dashboard';
$route['sarpras/dashboard'] = 'sarpras/module/index/dashboard';
$route['sarpras/area'] = 'sarpras/module/index/area';
$route['sarpras/gedung'] = 'sarpras/module/index/gedung';
$route['sarpras/lantai'] = 'sarpras/module/index/lantai';
$route['sarpras/ruangan'] = 'sarpras/module/index/ruangan';
$route['sarpras/kategori_barang'] = 'sarpras/module/index/kategori_barang';
$route['sarpras/barang'] = 'sarpras/module/index/barang';
$route['sarpras/inventaris'] = 'sarpras/module/index/inventaris';

// Persuratan Kedinasan & Penomoran Surat Berurutan
$route['persuratan'] = 'persuratan';
$route['surat/persuratan'] = 'persuratan';
$route['surat/persuratan/(:any)'] = 'persuratan/$1';
