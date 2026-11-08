<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once __DIR__ . '/Sarpras_model.php';

class Sarpras_gedung_model extends Sarpras_model
{
    protected $table = 'sarpras_gedung';
    protected $alias = 'g';
    protected $relations = [
        ['sarpras_area ar', 'ar.id = g.area_id', 'inner'],
        ['tbl_sekolah s', 's.id = ar.sekolah_id', 'inner']
    ];
    protected $relatedFields = ['ar.kode_area, ar.nama_area, ar.status AS status_area, ar.sekolah_id, s.sekolah AS nama_sekolah'];
    protected $counts = [
        '(SELECT COUNT(*) FROM sarpras_lantai l WHERE l.gedung_id = g.id) AS jumlah_lantai_terdaftar',
        '(SELECT COUNT(*) FROM sarpras_ruangan r JOIN sarpras_lantai l ON l.id = r.lantai_id WHERE l.gedung_id = g.id) AS jumlah_ruangan'
    ];
    protected $filters = ['area_id' => ['g.area_id', 'id'], 'sekolah_id' => ['ar.sekolah_id', 'signed_id'], 'status' => ['g.status', self::STATUS_MASTER], 'status_area' => ['ar.status', self::STATUS_MASTER]];
    protected $sorts = ['id' => 'g.id', 'kode_gedung' => 'g.kode_gedung', 'nama_gedung' => 'g.nama_gedung', 'nama_area' => 'ar.nama_area', 'jumlah_lantai' => 'g.jumlah_lantai', 'jumlah_lantai_terdaftar' => 'jumlah_lantai_terdaftar', 'jumlah_ruangan' => 'jumlah_ruangan', 'status' => 'g.status'];
    protected $searchFields = ['g.kode_gedung', 'g.nama_gedung', 'ar.nama_area'];
    protected $codeColumn = 'kode_gedung';
    protected $dependencies = [['sarpras_lantai', 'gedung_id']];
}
