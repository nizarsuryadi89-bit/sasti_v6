<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once __DIR__ . '/Sarpras_model.php';

class Sarpras_lantai_model extends Sarpras_model
{
    protected $table = 'sarpras_lantai';
    protected $alias = 'l';
    protected $relations = [
        ['sarpras_gedung g', 'g.id = l.gedung_id', 'inner'],
        ['sarpras_area ar', 'ar.id = g.area_id', 'inner'],
        ['tbl_sekolah s', 's.id = ar.sekolah_id', 'inner']
    ];
    protected $relatedFields = ['g.kode_gedung, g.nama_gedung, g.status AS status_gedung, g.area_id, ar.nama_area, ar.status AS status_area, ar.sekolah_id, s.sekolah AS nama_sekolah'];
    protected $counts = ['(SELECT COUNT(*) FROM sarpras_ruangan r WHERE r.lantai_id = l.id) AS jumlah_ruangan'];
    protected $filters = ['gedung_id' => ['l.gedung_id', 'id'], 'area_id' => ['g.area_id', 'id'], 'sekolah_id' => ['ar.sekolah_id', 'signed_id'], 'status' => ['l.status', self::STATUS_MASTER], 'status_gedung' => ['g.status', self::STATUS_MASTER], 'status_area' => ['ar.status', self::STATUS_MASTER]];
    protected $sorts = ['id' => 'l.id', 'kode_lantai' => 'l.kode_lantai', 'nama_lantai' => 'l.nama_lantai', 'nomor_lantai' => 'l.nomor_lantai', 'nama_gedung' => 'g.nama_gedung', 'jumlah_ruangan' => 'jumlah_ruangan', 'status' => 'l.status'];
    protected $searchFields = ['l.kode_lantai', 'l.nama_lantai', 'g.nama_gedung'];
    protected $codeColumn = 'kode_lantai';
    protected $codeScope = 'gedung_id';
    protected $dependencies = [['sarpras_ruangan', 'lantai_id']];
    protected $defaultOrder = 'nomor_lantai';
}
