<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once __DIR__ . '/Sarpras_model.php';

class Sarpras_aset_model extends Sarpras_model
{
    protected $table = 'sarpras_aset';
    protected $alias = 'a';
    protected $relations = [
        ['sarpras_barang b', 'b.id = a.barang_id', 'inner'],
        ['sarpras_kategori_barang k', 'k.id = b.kategori_id', 'inner'],
        ['sarpras_ruangan r', 'r.id = a.ruangan_id', 'left'],
        ['sarpras_lantai l', 'l.id = r.lantai_id', 'left'],
        ['sarpras_gedung g', 'g.id = l.gedung_id', 'left'],
        ['sarpras_area ar', 'ar.id = g.area_id', 'left'],
        ['tbl_sekolah s', 's.id = ar.sekolah_id', 'left']
    ];
    protected $relatedFields = [
        'b.kode_barang, b.nama_barang, b.merk, b.tipe, b.satuan, b.spesifikasi, b.status AS status_barang',
        'k.id AS kategori_id, k.kode_kategori, k.nama_kategori, k.status AS status_kategori',
        'r.kode_ruangan, r.nama_ruangan, r.status AS status_ruangan, r.penanggung_jawab_id',
        'l.id AS lantai_id, l.kode_lantai, l.nama_lantai, l.nomor_lantai, l.status AS status_lantai',
        'g.id AS gedung_id, g.kode_gedung, g.nama_gedung, g.status AS status_gedung',
        'ar.id AS area_id, ar.kode_area, ar.nama_area, ar.status AS status_area, ar.sekolah_id, s.sekolah AS nama_sekolah'
    ];
    protected $filters = [
        'barang_id' => ['a.barang_id', 'id'], 'kategori_id' => ['k.id', 'id'],
        'ruangan_id' => ['a.ruangan_id', 'nullable_id'], 'lantai_id' => ['l.id', 'id'],
        'gedung_id' => ['g.id', 'id'], 'area_id' => ['ar.id', 'id'], 'sekolah_id' => ['ar.sekolah_id', 'signed_id'],
        'kondisi' => ['a.kondisi', self::KONDISI], 'status_aset' => ['a.status_aset', self::STATUS_ASET],
        'tahun_perolehan' => ['a.tahun_perolehan', 'tahun']
    ];
    protected $sorts = ['id' => 'a.id', 'kode_aset' => 'a.kode_aset', 'nomor_inventaris' => 'a.nomor_inventaris', 'nama_barang' => 'b.nama_barang', 'nama_kategori' => 'k.nama_kategori', 'merk' => 'b.merk', 'tipe' => 'b.tipe', 'nama_ruangan' => 'r.nama_ruangan', 'nama_gedung' => 'g.nama_gedung', 'kondisi' => 'a.kondisi', 'status_aset' => 'a.status_aset', 'tahun_perolehan' => 'a.tahun_perolehan'];
    protected $searchFields = ['a.kode_aset', 'a.nomor_inventaris', 'b.nama_barang', 'a.nomor_seri'];
    protected $codeColumn = 'kode_aset';
    protected $dependencies = [['sarpras_riwayat_kondisi', 'aset_id'], ['sarpras_mutasi', 'aset_id']];
    protected $defaultDirection = 'DESC';
}
