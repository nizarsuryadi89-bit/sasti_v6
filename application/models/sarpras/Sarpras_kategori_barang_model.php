<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once __DIR__ . '/Sarpras_model.php';

class Sarpras_kategori_barang_model extends Sarpras_model
{
    protected $table = 'sarpras_kategori_barang';
    protected $alias = 'k';
    protected $counts = [];
    protected $filters = ['status' => ['k.status', self::STATUS_MASTER]];
    protected $sorts = ['id' => 'k.id', 'kode_kategori' => 'k.kode_kategori', 'nama_kategori' => 'k.nama_kategori', 'jumlah_barang' => 'jumlah_barang', 'jumlah_aset' => 'jumlah_aset', 'status' => 'k.status'];
    protected $searchFields = ['k.kode_kategori', 'k.nama_kategori'];
    protected $codeColumn = 'kode_kategori';
    protected $dependencies = [['sarpras_barang', 'kategori_id']];

    public function __construct()
    {
        parent::__construct();
        $quantity = $this->asset_quantity_expression('a');
        $this->counts = [
            '(SELECT COUNT(*) FROM sarpras_barang b WHERE b.kategori_id = k.id) AS jumlah_barang',
            '(SELECT COALESCE(SUM(' . $quantity . '), 0) FROM sarpras_aset a JOIN sarpras_barang b ON b.id = a.barang_id WHERE b.kategori_id = k.id) AS jumlah_aset'
        ];
    }
}
