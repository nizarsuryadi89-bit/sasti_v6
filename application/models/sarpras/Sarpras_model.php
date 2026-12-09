<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Fondasi pembacaan relasi Sarpras menggunakan Query Builder CI3.
 * Tidak menjalankan migration atau mengambil seluruh inventaris sekaligus.
 * Permission diperiksa controller; filter sekolah bukan pengganti permission.
 *
 * @property CI_DB_query_builder $db
 */
abstract class Sarpras_model extends CI_Model
{
    const KONDISI = ['SANGAT_BAIK', 'BAIK', 'PERLU_PERAWATAN', 'RUSAK_RINGAN', 'RUSAK_BERAT', 'TIDAK_DIGUNAKAN'];
    const STATUS_ASET = ['AKTIF', 'DIPINJAM', 'DIPERBAIKI', 'HILANG', 'DIHAPUSKAN'];
    const STATUS_MASTER = ['AKTIF', 'NONAKTIF'];
    const MAX_PAGE_SIZE = 100;

    protected $table;
    protected $alias;
    protected $relations = [];
    protected $relatedFields = [];
    protected $counts = [];
    protected $filters = [];
    protected $sorts = [];
    protected $searchFields = [];
    protected $codeColumn;
    protected $codeScope;
    protected $dependencies = [];
    protected $defaultOrder = 'id';
    protected $defaultDirection = 'ASC';

    public function get_by_id($id)
    {
        $id = $this->valid_id($id);
        $this->build_query(true);
        $result = $this->db->where($this->alias . '.id', $id)->limit(1)->get();
        $row = $this->rows($result, true);
        return $row ?: null;
    }

    /** Semua daftar dibatasi; limit valid 1..100, offset >= 0. */
    public function get_list(array $filters = [], $limit = 25, $offset = 0, $order = null, $direction = null)
    {
        $limit = $this->valid_integer($limit, 1, self::MAX_PAGE_SIZE, 'limit');
        $offset = $this->valid_integer($offset, 0, 2147483647, 'offset');
        $order = $order === null ? $this->defaultOrder : $order;
        $direction = $direction === null ? $this->defaultDirection : $direction;
        if (!is_string($order) || !isset($this->sorts[$order])) {
            throw new InvalidArgumentException('Kolom sorting Sarpras tidak valid.');
        }
        if (!is_string($direction) || !in_array(strtoupper($direction), ['ASC', 'DESC'], true)) {
            throw new InvalidArgumentException('Arah sorting Sarpras tidak valid.');
        }
        $validated = $this->validate_filters($filters);
        $this->build_query();
        $this->apply_filters($validated);
        $this->db->order_by($this->sorts[$order], strtoupper($direction));
        if ($order !== 'id') {
            $this->db->order_by($this->alias . '.id', strtoupper($direction));
        }
        return $this->rows($this->db->limit($limit, $offset)->get());
    }

    /** COUNT memakai relasi/filter sama, tanpa subquery jumlah atau pagination. */
    public function count_list(array $filters = [])
    {
        $validated = $this->validate_filters($filters);
        $this->build_query(false, false);
        $this->apply_filters($validated);
        $row = $this->rows($this->db->select('COUNT(*) AS total', false)->get(), true);
        return (int) $row['total'];
    }

    /** Pengecekan untuk form; UNIQUE database tetap menangani race condition. */
    public function code_exists($code, $excludeId = null, $scopeId = null)
    {
        if (!$this->codeColumn) {
            throw new LogicException('Model ini tidak memiliki kode master.');
        }
        if (!is_string($code) || trim($code) === '') {
            throw new InvalidArgumentException('Kode wajib diisi.');
        }
        $excludeId = $excludeId === null ? null : $this->valid_id($excludeId);
        if ($this->codeScope) {
            $scopeId = $this->valid_id($scopeId);
        } elseif ($scopeId !== null) {
            throw new InvalidArgumentException('Kode model ini tidak memakai scope.');
        }
        $this->db->reset_query();
        $this->db->select('id')->from($this->table)->where($this->codeColumn, trim($code));
        if ($excludeId !== null) {
            $this->db->where('id !=', $excludeId);
        }
        if ($this->codeScope) {
            $this->db->where($this->codeScope, $scopeId);
        }
        return count($this->rows($this->db->limit(1)->get())) > 0;
    }

    /** Memperhitungkan referensi histori, termasuk ruangan asal/tujuan mutasi. */
    public function has_dependents($id)
    {
        $id = $this->valid_id($id);
        foreach ($this->dependencies as $dependency) {
            $this->db->reset_query();
            $this->db->select('id')->from($dependency[0])->where($dependency[1], $id)->limit(1);
            if ($this->rows($this->db->get())) {
                return true;
            }
        }
        return false;
    }

    protected function build_query($audit = false, $projection = true)
    {
        $this->db->reset_query();
        $this->db->from($this->table . ' ' . $this->alias);
        foreach ($this->relations as $relation) {
            $this->db->join($relation[0], $relation[1], $relation[2]);
        }
        if ($projection) {
            $this->db->select($this->alias . '.*');
            foreach ($this->relatedFields as $field) {
                $this->db->select($field);
            }
            foreach ($this->counts as $field) {
                // Seluruh ekspresi berasal dari kode model, tidak dari request.
                $this->db->select($field, false);
            }
        }
        if ($audit) {
            $this->db->join('users audit_created', 'audit_created.id = ' . $this->alias . '.created_by', 'left');
            $this->db->join('users audit_updated', 'audit_updated.id = ' . $this->alias . '.updated_by', 'left');
            $this->db->select('audit_created.username AS created_by_username, audit_created.nama AS created_by_nama');
            $this->db->select('audit_updated.username AS updated_by_username, audit_updated.nama AS updated_by_nama');
        }
    }

    protected function asset_quantity_expression($alias = 'a')
    {
        return $this->db->field_exists('jumlah', 'sarpras_aset') ? $alias . '.jumlah' : '1';
    }

    protected function validate_filters(array $filters)
    {
        $validated = [];
        foreach ($filters as $key => $value) {
            if ($key === 'search') {
                if (!is_string($value) || strlen($value) > 200) {
                    throw new InvalidArgumentException('Search harus berupa teks maksimal 200 byte.');
                }
                $validated[$key] = trim($value);
                continue;
            }
            if (!isset($this->filters[$key])) {
                throw new InvalidArgumentException('Filter Sarpras tidak dikenali: ' . $key);
            }
            $type = $this->filters[$key][1];
            if ($type === 'id' || $type === 'nullable_id') {
                $validated[$key] = $type === 'nullable_id' && $value === null ? null : $this->valid_id($value);
            } elseif ($type === 'signed_id' || $type === 'nullable_signed_id') {
                $validated[$key] = $type === 'nullable_signed_id' && $value === null
                    ? null : $this->valid_signed_id($value);
            } elseif ($type === 'tahun') {
                $validated[$key] = $this->valid_integer($value, 1000, 9999, 'tahun_perolehan');
            } elseif (is_array($type)) {
                if (!is_string($value) || !in_array($value, $type, true)) {
                    throw new InvalidArgumentException('Nilai filter Sarpras tidak valid: ' . $key);
                }
                $validated[$key] = $value;
            } elseif ($type === 'text') {
                if (!is_string($value) || strlen($value) > 200 || trim($value) === '') {
                    throw new InvalidArgumentException('Nilai filter teks tidak valid: ' . $key);
                }
                $validated[$key] = trim($value);
            } else {
                throw new LogicException('Konfigurasi filter model tidak valid.');
            }
        }
        return $validated;
    }

    protected function apply_filters(array $filters)
    {
        foreach ($filters as $key => $value) {
            if ($key !== 'search') {
                $this->db->where($this->filters[$key][0], $value);
            } elseif ($value !== '' && $this->searchFields) {
                $this->db->group_start();
                foreach ($this->searchFields as $index => $field) {
                    if ($index === 0) {
                        $this->db->like($field, $value);
                    } else {
                        $this->db->or_like($field, $value);
                    }
                }
                $this->db->group_end();
            }
        }
    }

    protected function valid_id($value)
    {
        return $this->valid_integer($value, 1, 4294967295, 'id');
    }

    /** ID parent existing (users/GTK/sekolah) memakai INT signed. */
    protected function valid_signed_id($value)
    {
        return $this->valid_integer($value, 1, 2147483647, 'id relasi');
    }

    protected function valid_integer($value, $minimum, $maximum, $label)
    {
        if ((!is_int($value) && !is_string($value)) || !preg_match('/^(0|[1-9][0-9]*)$/D', (string) $value)
            || strlen((string) $value) > strlen((string) $maximum) || $value < $minimum || $value > $maximum) {
            throw new InvalidArgumentException('Nilai ' . $label . ' tidak valid.');
        }
        return (int) $value;
    }

    /** Tidak mengubah kegagalan SQL menjadi daftar kosong yang menyesatkan. */
    protected function rows($result, $single = false)
    {
        if ($result === false) {
            $this->db->reset_query();
            throw new RuntimeException('Query Sarpras gagal. Periksa migration dan log database.');
        }
        $rows = $single ? $result->row_array() : $result->result_array();
        $result->free_result();
        return $rows;
    }
}
