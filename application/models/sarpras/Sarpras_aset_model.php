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
    protected $counts = [];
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

    public function __construct()
    {
        parent::__construct();
        $quantity = $this->asset_quantity_expression('a_ruangan');
        $this->counts = [
            '(SELECT COALESCE(SUM(' . $quantity . '), 0) FROM sarpras_aset a_ruangan WHERE a_ruangan.barang_id = a.barang_id AND a_ruangan.ruangan_id = a.ruangan_id) AS jumlah_barang_di_ruangan'
        ];
    }

    /** Caller owns the transaction so a multi-room submission can roll back atomically. */
    public function add_quantity_to_room(array $payload, $quantity)
    {
        if (!is_int($quantity) || $quantity < 1 || $quantity > 4294967295) {
            throw new InvalidArgumentException('Jumlah tambahan aset tidak valid.');
        }
        if (!$this->db->field_exists('jumlah', $this->table)) {
            throw new RuntimeException('Kolom jumlah inventaris belum tersedia.');
        }

        $required = ['barang_id', 'ruangan_id', 'kondisi', 'status_aset', 'kode_aset', 'jumlah'];
        foreach ($required as $field) {
            if (!array_key_exists($field, $payload)) {
                throw new InvalidArgumentException('Data bulk inventaris tidak lengkap.');
            }
        }
        if (!is_int($payload['barang_id']) || $payload['barang_id'] < 1
            || !is_int($payload['ruangan_id']) || $payload['ruangan_id'] < 1
            || !is_string($payload['kode_aset']) || trim($payload['kode_aset']) === ''
            || strlen($payload['kode_aset']) > 75
            || !is_int($payload['jumlah']) || $payload['jumlah'] !== $quantity
            || !in_array($payload['kondisi'], self::KONDISI, true)
            || !in_array($payload['status_aset'], ['AKTIF', 'DIPINJAM', 'DIPERBAIKI', 'HILANG'], true)) {
            throw new InvalidArgumentException('Data bulk inventaris tidak valid.');
        }

        $this->db->reset_query();
        $query = $this->db->query(
            'SELECT id, jumlah FROM sarpras_aset WHERE barang_id = ? AND ruangan_id = ? AND kondisi = ? AND status_aset = ? ORDER BY id ASC LIMIT 1 FOR UPDATE',
            [$payload['barang_id'], $payload['ruangan_id'], $payload['kondisi'], $payload['status_aset']]
        );
        if ($query === false) {
            return false;
        }
        $existing = $query->row_array();
        $query->free_result();

        $this->db->reset_query();
        if ($existing) {
            $currentQuantity = (int) $existing['jumlah'];
            if ($currentQuantity > 4294967295 - $quantity) {
                return ['success' => false, 'reason' => 'quantity_limit'];
            }
            $updated = $this->db->where('id', (int) $existing['id'])
                ->update($this->table, ['jumlah' => $currentQuantity + $quantity]);
            if (!$updated || $this->db->affected_rows() !== 1) {
                return false;
            }
            return ['success' => true, 'id' => (int) $existing['id'], 'created' => false];
        }

        $inserted = $this->db->insert($this->table, $payload);
        if (!$inserted) {
            return false;
        }
        return ['success' => true, 'id' => (int) $this->db->insert_id(), 'created' => true];
    }

    /** Caller owns the transaction so a checked-row deletion is all-or-nothing. */
    public function delete_many(array $ids)
    {
        $validatedIds = [];
        foreach ($ids as $id) {
            $validatedId = $this->valid_id($id);
            $validatedIds[$validatedId] = $validatedId;
        }
        $validatedIds = array_values($validatedIds);
        if (!$validatedIds) {
            return ['success' => false, 'reason' => 'empty'];
        }
        sort($validatedIds, SORT_NUMERIC);

        $this->db->reset_query();
        $existing = $this->rows($this->db->select('id')->where_in('id', $validatedIds)->get($this->table));
        if (count($existing) !== count($validatedIds)) {
            return ['success' => false, 'reason' => 'missing'];
        }
        foreach ($validatedIds as $id) {
            if ($this->has_dependents($id)) {
                return ['success' => false, 'reason' => 'has_history'];
            }
        }

        $this->db->reset_query();
        $deleted = $this->db->where_in('id', $validatedIds)->delete($this->table);
        if (!$deleted || $this->db->affected_rows() !== count($validatedIds)) {
            return false;
        }
        return ['success' => true, 'deleted' => count($validatedIds)];
    }
}
