<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once __DIR__ . '/Sarpras_model.php';

class Sarpras_ruangan_model extends Sarpras_model
{
    protected $table = 'sarpras_ruangan';
    protected $alias = 'r';
    protected $relations = [
        ['sarpras_lantai l', 'l.id = r.lantai_id', 'inner'],
        ['sarpras_gedung g', 'g.id = l.gedung_id', 'inner'],
        ['sarpras_area ar', 'ar.id = g.area_id', 'inner'],
        ['tbl_sekolah s', 's.id = ar.sekolah_id', 'inner'],
        ['tbl_guru pj', 'pj.guru_id = r.penanggung_jawab_id', 'left']
    ];
    protected $relatedFields = [
        'l.kode_lantai, l.nama_lantai, l.nomor_lantai, l.status AS status_lantai',
        'g.id AS gedung_id, g.kode_gedung, g.nama_gedung, g.status AS status_gedung',
        'ar.id AS area_id, ar.kode_area, ar.nama_area, ar.status AS status_area, ar.sekolah_id, s.sekolah AS nama_sekolah',
        'pj.guru_namalengkap AS nama_penanggung_jawab, pj.guru_nip AS nip_penanggung_jawab, pj.status AS status_penanggung_jawab'
    ];
    protected $counts = [];
    protected $filters = [
        'lantai_id' => ['r.lantai_id', 'id'], 'gedung_id' => ['g.id', 'id'],
        'area_id' => ['ar.id', 'id'], 'sekolah_id' => ['ar.sekolah_id', 'signed_id'],
        'penanggung_jawab_id' => ['r.penanggung_jawab_id', 'nullable_signed_id'],
        'jenis_ruangan' => ['r.jenis_ruangan', 'text'], 'svg_id' => ['r.svg_id', 'text'],
        'status' => ['r.status', self::STATUS_MASTER], 'status_lantai' => ['l.status', self::STATUS_MASTER],
        'status_gedung' => ['g.status', self::STATUS_MASTER], 'status_area' => ['ar.status', self::STATUS_MASTER]
    ];
    protected $sorts = ['id' => 'r.id', 'kode_ruangan' => 'r.kode_ruangan', 'nama_ruangan' => 'r.nama_ruangan', 'nama_gedung' => 'g.nama_gedung', 'nomor_lantai' => 'l.nomor_lantai', 'jenis_ruangan' => 'r.jenis_ruangan', 'kapasitas' => 'r.kapasitas', 'jumlah_aset' => 'jumlah_aset', 'nama_penanggung_jawab' => 'pj.guru_namalengkap', 'status' => 'r.status'];
    protected $searchFields = ['r.kode_ruangan', 'r.nama_ruangan', 'g.nama_gedung'];
    protected $codeColumn = 'kode_ruangan';
    protected $dependencies = [['sarpras_aset', 'ruangan_id'], ['sarpras_mutasi', 'ruangan_asal_id'], ['sarpras_mutasi', 'ruangan_tujuan_id']];

    public function __construct()
    {
        parent::__construct();
        $quantity = $this->asset_quantity_expression('a');
        $this->counts = ['(SELECT COALESCE(SUM(' . $quantity . '), 0) FROM sarpras_aset a WHERE a.ruangan_id = r.id) AS jumlah_aset'];
    }

    /** Seluruh kondisi dikembalikan, termasuk kondisi dengan jumlah nol. */
    public function get_condition_summary($id)
    {
        $id = $this->valid_id($id);
        $quantity = $this->asset_quantity_expression('a');
        $this->db->reset_query();
        $result = $this->db->select('a.kondisi, SUM(' . $quantity . ') AS jumlah', false)
            ->from('sarpras_aset a')->where('a.ruangan_id', $id)->group_by('a.kondisi')->get();
        $summary = array_fill_keys(self::KONDISI, 0);
        foreach ($this->rows($result) as $row) {
            $summary[$row['kondisi']] = (int) $row['jumlah'];
        }
        return $summary;
    }
}
