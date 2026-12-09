<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once __DIR__ . '/Sarpras_model.php';

class Sarpras_barang_model extends Sarpras_model
{
    protected $table = 'sarpras_barang';
    protected $alias = 'b';
    protected $relations = [['sarpras_kategori_barang k', 'k.id = b.kategori_id', 'inner']];
    protected $relatedFields = ['k.kode_kategori, k.nama_kategori, k.status AS status_kategori'];
    protected $counts = [];
    protected $filters = ['kategori_id' => ['b.kategori_id', 'id'], 'status' => ['b.status', self::STATUS_MASTER], 'status_kategori' => ['k.status', self::STATUS_MASTER]];
    protected $sorts = ['id' => 'b.id', 'kode_barang' => 'b.kode_barang', 'nama_barang' => 'b.nama_barang', 'nama_kategori' => 'k.nama_kategori', 'merk' => 'b.merk', 'tipe' => 'b.tipe', 'satuan' => 'b.satuan', 'jumlah_aset' => 'jumlah_aset', 'status' => 'b.status'];
    protected $searchFields = ['b.kode_barang', 'b.nama_barang', 'b.merk', 'b.tipe', 'k.nama_kategori'];
    protected $codeColumn = 'kode_barang';
    protected $dependencies = [['sarpras_aset', 'barang_id']];

    public function __construct()
    {
        parent::__construct();
        $quantity = $this->asset_quantity_expression('a');
        $this->counts = [
            '(SELECT COALESCE(SUM(' . $quantity . '), 0) FROM sarpras_aset a WHERE a.barang_id = b.id) AS jumlah_aset'
        ];
    }
}
