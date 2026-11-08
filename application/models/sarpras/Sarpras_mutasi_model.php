<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once __DIR__ . '/Sarpras_model.php';

class Sarpras_mutasi_model extends Sarpras_model
{
    protected $table = 'sarpras_mutasi';
    protected $alias = 'm';
    protected $relations = [
        ['sarpras_aset a', 'a.id = m.aset_id', 'inner'],
        ['sarpras_ruangan asal', 'asal.id = m.ruangan_asal_id', 'left'],
        ['sarpras_lantai la', 'la.id = asal.lantai_id', 'left'],
        ['sarpras_gedung ga', 'ga.id = la.gedung_id', 'left'],
        ['sarpras_area ara', 'ara.id = ga.area_id', 'left'],
        ['tbl_sekolah sa', 'sa.id = ara.sekolah_id', 'left'],
        ['sarpras_ruangan tujuan', 'tujuan.id = m.ruangan_tujuan_id', 'left'],
        ['sarpras_lantai lt', 'lt.id = tujuan.lantai_id', 'left'],
        ['sarpras_gedung gt', 'gt.id = lt.gedung_id', 'left'],
        ['sarpras_area art', 'art.id = gt.area_id', 'left'],
        ['tbl_sekolah st', 'st.id = art.sekolah_id', 'left'],
        ['users p', 'p.id = m.petugas_id', 'left']
    ];
    protected $relatedFields = [
        'a.kode_aset, asal.kode_ruangan AS kode_ruangan_asal, asal.nama_ruangan AS nama_ruangan_asal',
        'la.kode_lantai AS kode_lantai_asal, la.nama_lantai AS nama_lantai_asal, ga.kode_gedung AS kode_gedung_asal, ga.nama_gedung AS nama_gedung_asal',
        'ara.kode_area AS kode_area_asal, ara.nama_area AS nama_area_asal, ara.sekolah_id AS sekolah_asal_id, sa.sekolah AS nama_sekolah_asal',
        'tujuan.kode_ruangan AS kode_ruangan_tujuan, tujuan.nama_ruangan AS nama_ruangan_tujuan',
        'lt.kode_lantai AS kode_lantai_tujuan, lt.nama_lantai AS nama_lantai_tujuan, gt.kode_gedung AS kode_gedung_tujuan, gt.nama_gedung AS nama_gedung_tujuan',
        'art.kode_area AS kode_area_tujuan, art.nama_area AS nama_area_tujuan, art.sekolah_id AS sekolah_tujuan_id, st.sekolah AS nama_sekolah_tujuan',
        'p.username AS username_petugas, p.nama AS nama_petugas, p.aktif AS aktif_petugas'
    ];
    protected $filters = [
        'aset_id' => ['m.aset_id', 'id'],
        'ruangan_asal_id' => ['m.ruangan_asal_id', 'nullable_id'], 'ruangan_tujuan_id' => ['m.ruangan_tujuan_id', 'nullable_id'],
        'lantai_asal_id' => ['la.id', 'id'], 'lantai_tujuan_id' => ['lt.id', 'id'],
        'gedung_asal_id' => ['ga.id', 'id'], 'gedung_tujuan_id' => ['gt.id', 'id'],
        'area_asal_id' => ['ara.id', 'id'], 'area_tujuan_id' => ['art.id', 'id'],
        'sekolah_asal_id' => ['ara.sekolah_id', 'signed_id'], 'sekolah_tujuan_id' => ['art.sekolah_id', 'signed_id'],
        'petugas_id' => ['m.petugas_id', 'nullable_signed_id']
    ];
    protected $sorts = [
        'id' => 'm.id', 'tanggal_mutasi' => 'm.tanggal_mutasi',
        'nama_ruangan_asal' => 'asal.nama_ruangan', 'nama_ruangan_tujuan' => 'tujuan.nama_ruangan',
        'nama_area_asal' => 'ara.nama_area', 'nama_area_tujuan' => 'art.nama_area'
    ];
    protected $searchFields = [
        'a.kode_aset', 'm.alasan', 'asal.nama_ruangan', 'tujuan.nama_ruangan',
        'ga.nama_gedung', 'gt.nama_gedung', 'ara.nama_area', 'art.nama_area'
    ];
    protected $defaultOrder = 'tanggal_mutasi';
    protected $defaultDirection = 'DESC';
}
