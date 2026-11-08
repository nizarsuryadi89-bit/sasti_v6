<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once __DIR__ . '/Sarpras_model.php';

class Sarpras_area_model extends Sarpras_model
{
    protected $table = 'sarpras_area';
    protected $alias = 'ar';
    protected $relations = [['tbl_sekolah s', 's.id = ar.sekolah_id', 'inner']];
    protected $relatedFields = ['s.sekolah AS nama_sekolah'];
    protected $counts = ['(SELECT COUNT(*) FROM sarpras_gedung g WHERE g.area_id = ar.id) AS jumlah_gedung'];
    protected $filters = ['sekolah_id' => ['ar.sekolah_id', 'signed_id'], 'status' => ['ar.status', self::STATUS_MASTER]];
    protected $sorts = ['id' => 'ar.id', 'kode_area' => 'ar.kode_area', 'nama_area' => 'ar.nama_area', 'jumlah_gedung' => 'jumlah_gedung', 'status' => 'ar.status'];
    protected $searchFields = ['ar.kode_area', 'ar.nama_area'];
    protected $codeColumn = 'kode_area';
    protected $dependencies = [['sarpras_gedung', 'area_id']];
}
