<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['permissions'] = ['view', 'manage_master', 'create_asset', 'update_asset', 'update_condition', 'move_asset', 'manage_roles'];
$config['staff_levels'] = ['administrator', 'guru', 'operator'];
$config['roles'] = [
    'admin_sarpras' => [
        'label' => 'Admin Sarpras',
        'permissions' => ['view', 'manage_master', 'create_asset', 'update_asset', 'update_condition', 'move_asset']
    ],
    'petugas_sarpras' => ['label' => 'Petugas Sarpras', 'permissions' => ['view', 'create_asset', 'update_condition']],
    'viewer_sarpras' => ['label' => 'Viewer Sarpras', 'permissions' => ['view']]
];
$config['existing_roles'] = ['guru_umum', 'walikelas', 'bk', 'wakasek', 'kepsek', 'admin', 'administrator', 'operator', 'kantin', 'pembina'];
$config['menu'] = [
    'dashboard' => ['label' => 'Dashboard Sarpras', 'url' => 'sarpras/dashboard', 'step' => '1.17'],
    'area' => ['label' => 'Master Area', 'url' => 'sarpras/area', 'step' => '1.6'],
    'gedung' => ['label' => 'Master Gedung', 'url' => 'sarpras/gedung', 'step' => '1.7'],
    'lantai' => ['label' => 'Master Lantai', 'url' => 'sarpras/lantai', 'step' => '1.8'],
    'ruangan' => ['label' => 'Master Ruangan', 'url' => 'sarpras/ruangan', 'step' => '1.9'],
    'kategori_barang' => ['label' => 'Kategori Barang', 'url' => 'sarpras/kategori_barang', 'step' => '1.10'],
    'barang' => ['label' => 'Master Barang', 'url' => 'sarpras/barang', 'step' => '1.11'],
    'inventaris' => ['label' => 'Data Inventaris', 'url' => 'sarpras/inventaris', 'step' => '1.12']
];
