<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('normalize_semester_name')) {
    /**
     * Menormalkan input semester ke 'Ganjil' atau 'Genap'.
     */
    function normalize_semester_name($value, $fallback = null)
    {
        $raw = strtolower(trim((string) $value));
        if (in_array($raw, ['ganjil', '1', 'psas', 'odd'], true)) {
            return 'Ganjil';
        }
        if (in_array($raw, ['genap', '2', 'psat', 'even'], true)) {
            return 'Genap';
        }
        return $fallback;
    }
}

if (!function_exists('get_semester_aktif')) {
    /**
     * Mengambil semester aktif resmi dari tbl_sekolah.semester_aktif.
     * Fallback otomatis ke bulan kalender (Jul-Des = Ganjil, Jan-Jun = Genap) jika belum diset.
     *
     * Menggunakan raw SQL query agar aman dipanggil di tengah Query Builder
     * dan selalu mengambil instance DB dari CI root (menghindari bug isset($model->db) === false di CI_Model).
     */
    function get_semester_aktif($CI = null, $force_refresh = false)
    {
        static $cached = null;
        if (!$force_refresh && $cached !== null) {
            return $cached;
        }

        $db = null;
        if (function_exists('get_instance')) {
            $root =& get_instance();
            if (is_object($root) && isset($root->db) && is_object($root->db)) {
                $db = $root->db;
            }
        }
        if ($db === null && is_object($CI)) {
            if (isset($CI->db) && is_object($CI->db)) {
                $db = $CI->db;
            } elseif (method_exists($CI, '__get')) {
                $maybe_db = $CI->db;
                if (is_object($maybe_db)) {
                    $db = $maybe_db;
                }
            }
        }

        $fallback = ((int) date('n') >= 7) ? 'Ganjil' : 'Genap';

        if (is_object($db)) {
            $col_q = @$db->query("SHOW COLUMNS FROM `tbl_sekolah` LIKE 'semester_aktif'");
            if ($col_q && $col_q->num_rows() > 0) {
                $row_q = @$db->query("SELECT `semester_aktif` FROM `tbl_sekolah` LIMIT 1");
                $row = $row_q ? $row_q->row() : null;
                if ($row && !empty($row->semester_aktif)) {
                    $norm = normalize_semester_name($row->semester_aktif, null);
                    if ($norm !== null) {
                        $cached = $norm;
                        return $cached;
                    }
                }
            }
        }

        $cached = $fallback;
        return $cached;
    }
}

if (!function_exists('get_default_tipe_ujian')) {
    /**
     * Mengembalikan tipe ujian default ('psas' untuk Ganjil, 'psat' untuk Genap).
     */
    function get_default_tipe_ujian($CI = null)
    {
        return (get_semester_aktif($CI) === 'Genap') ? 'psat' : 'psas';
    }
}
