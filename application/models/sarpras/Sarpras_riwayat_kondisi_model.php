<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once __DIR__ . '/Sarpras_model.php';

class Sarpras_riwayat_kondisi_model extends Sarpras_model
{
    protected $table = 'sarpras_riwayat_kondisi';
    protected $alias = 'rk';
    protected $relations = [
        ['sarpras_aset a', 'a.id = rk.aset_id', 'inner'],
        ['users p', 'p.id = rk.pemeriksa_id', 'left']
    ];
    protected $relatedFields = ['a.kode_aset, p.username AS username_pemeriksa, p.nama AS nama_pemeriksa, p.aktif AS aktif_pemeriksa'];
    protected $filters = ['aset_id' => ['rk.aset_id', 'id'], 'kondisi' => ['rk.kondisi', self::KONDISI], 'pemeriksa_id' => ['rk.pemeriksa_id', 'nullable_signed_id']];
    protected $sorts = ['id' => 'rk.id', 'tanggal_pemeriksaan' => 'rk.tanggal_pemeriksaan', 'kondisi' => 'rk.kondisi'];
    protected $searchFields = ['a.kode_aset', 'rk.catatan'];
    protected $defaultOrder = 'tanggal_pemeriksaan';
    protected $defaultDirection = 'DESC';
}
