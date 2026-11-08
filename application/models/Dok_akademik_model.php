<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dok_akademik_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->create_tables_if_not_exist();
    }

    /**
     * Create required tables for CP, ATP, and TP if they don't exist yet.
     */
    public function create_tables_if_not_exist()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS tbl_cp (
            id INT AUTO_INCREMENT PRIMARY KEY,
            guru_id INT DEFAULT 0,
            mapel_id INT NOT NULL,
            fase VARCHAR(20) DEFAULT 'Fase E',
            elemen VARCHAR(255) DEFAULT '',
            deskripsi_cp TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX (mapel_id),
            INDEX (guru_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $this->db->query("CREATE TABLE IF NOT EXISTS tbl_atp (
            id INT AUTO_INCREMENT PRIMARY KEY,
            cp_id INT NULL DEFAULT NULL,
            guru_id INT DEFAULT 0,
            mapel_id INT NOT NULL,
            kode_atp VARCHAR(50) DEFAULT '',
            materi_pokok VARCHAR(255) DEFAULT '',
            alur_pembelajaran TEXT,
            alokasi_waktu VARCHAR(50) DEFAULT '',
            kelas VARCHAR(20) DEFAULT 'X',
            semester VARCHAR(10) DEFAULT '1',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX (mapel_id),
            INDEX (cp_id),
            INDEX (guru_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $this->db->query("CREATE TABLE IF NOT EXISTS tbl_tp (
            id INT AUTO_INCREMENT PRIMARY KEY,
            cp_id INT NULL DEFAULT NULL,
            atp_id INT NULL DEFAULT NULL,
            guru_id INT DEFAULT 0,
            mapel_id INT NOT NULL,
            kode_tp VARCHAR(50) DEFAULT '',
            deskripsi_tp TEXT,
            indikator_ketercapaian TEXT,
            kelas VARCHAR(20) DEFAULT 'X',
            semester VARCHAR(10) DEFAULT '1',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX (mapel_id),
            INDEX (cp_id),
            INDEX (atp_id),
            INDEX (guru_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    }

    /**
     * Get Mapel List for current teacher or admin.
     */
    public function get_mapel_list($username = null, $is_admin = false)
    {
        if ($is_admin || empty($username)) {
            $this->db->order_by('no_urut', 'ASC');
            $this->db->order_by('nama_mapel', 'ASC');
            return $this->db->get('tbl_mapel')->result();
        }

        // Search mapel taught by teacher in tbl_jadwal
        $this->db->select('DISTINCT(m.id), m.nama_mapel, m.kode_mapel, m.no_urut', FALSE);
        $this->db->from('tbl_mapel m');
        $this->db->join('tbl_jadwal j', 'j.mapel_id = m.id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id');
        $this->db->where('g.guru_nip', $username);
        $this->db->order_by('m.no_urut', 'ASC');
        $this->db->order_by('m.nama_mapel', 'ASC');
        $mapels = $this->db->get()->result();

        if (empty($mapels)) {
            // Fallback: return all mapel if teacher has no schedule assigned yet
            $this->db->order_by('no_urut', 'ASC');
            $this->db->order_by('nama_mapel', 'ASC');
            return $this->db->get('tbl_mapel')->result();
        }

        return $mapels;
    }

    // =====================================
    // CAPAIAN PEMBELAJARAN (CP)
    // =====================================

    public function get_cp_list($mapel_id = null, $guru_id = null)
    {
        $this->db->select('cp.*, m.nama_mapel, m.kode_mapel, g.guru_namalengkap');
        $this->db->from('tbl_cp cp');
        $this->db->join('tbl_mapel m', 'cp.mapel_id = m.id', 'left');
        $this->db->join('tbl_guru g', 'cp.guru_id = g.guru_id', 'left');

        if ($mapel_id) {
            $this->db->where('cp.mapel_id', $mapel_id);
        }
        if ($guru_id) {
            $this->db->where('cp.guru_id', $guru_id);
        }

        $this->db->order_by('m.nama_mapel', 'ASC');
        $this->db->order_by('cp.fase', 'ASC');
        $this->db->order_by('cp.id', 'ASC');
        return $this->db->get()->result();
    }

    public function get_cp_by_id($id)
    {
        $this->db->select('cp.*, m.nama_mapel');
        $this->db->from('tbl_cp cp');
        $this->db->join('tbl_mapel m', 'cp.mapel_id = m.id', 'left');
        $this->db->where('cp.id', $id);
        return $this->db->get()->row();
    }

    public function insert_cp($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->insert('tbl_cp', $data);
        return $this->db->insert_id();
    }

    public function update_cp($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update('tbl_cp', $data);
    }

    public function delete_cp($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_cp');
    }

    // =====================================
    // ALUR TUJUAN PEMBELAJARAN (ATP)
    // =====================================

    public function get_atp_list($mapel_id = null, $guru_id = null)
    {
        $this->db->select('atp.*, m.nama_mapel, cp.elemen as elemen_cp, g.guru_namalengkap');
        $this->db->from('tbl_atp atp');
        $this->db->join('tbl_mapel m', 'atp.mapel_id = m.id', 'left');
        $this->db->join('tbl_cp cp', 'atp.cp_id = cp.id', 'left');
        $this->db->join('tbl_guru g', 'atp.guru_id = g.guru_id', 'left');

        if ($mapel_id) {
            $this->db->where('atp.mapel_id', $mapel_id);
        }
        if ($guru_id) {
            $this->db->where('atp.guru_id', $guru_id);
        }

        $this->db->order_by('m.nama_mapel', 'ASC');
        $this->db->order_by('atp.kelas', 'ASC');
        $this->db->order_by('atp.semester', 'ASC');
        $this->db->order_by('atp.id', 'ASC');
        return $this->db->get()->result();
    }

    public function get_atp_by_id($id)
    {
        $this->db->select('atp.*, m.nama_mapel, cp.elemen as elemen_cp');
        $this->db->from('tbl_atp atp');
        $this->db->join('tbl_mapel m', 'atp.mapel_id = m.id', 'left');
        $this->db->join('tbl_cp cp', 'atp.cp_id = cp.id', 'left');
        $this->db->where('atp.id', $id);
        return $this->db->get()->row();
    }

    public function insert_atp($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->insert('tbl_atp', $data);
        return $this->db->insert_id();
    }

    public function update_atp($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update('tbl_atp', $data);
    }

    public function delete_atp($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_atp');
    }

    // =====================================
    // TUJUAN PEMBELAJARAN (TP)
    // =====================================

    public function get_tp_list($mapel_id = null, $guru_id = null)
    {
        $this->db->select('tp.*, m.nama_mapel, cp.elemen as elemen_cp, atp.kode_atp, g.guru_namalengkap');
        $this->db->from('tbl_tp tp');
        $this->db->join('tbl_mapel m', 'tp.mapel_id = m.id', 'left');
        $this->db->join('tbl_cp cp', 'tp.cp_id = cp.id', 'left');
        $this->db->join('tbl_atp atp', 'tp.atp_id = atp.id', 'left');
        $this->db->join('tbl_guru g', 'tp.guru_id = g.guru_id', 'left');

        if ($mapel_id) {
            $this->db->where('tp.mapel_id', $mapel_id);
        }
        if ($guru_id) {
            $this->db->where('tp.guru_id', $guru_id);
        }

        $this->db->order_by('m.nama_mapel', 'ASC');
        $this->db->order_by('tp.kelas', 'ASC');
        $this->db->order_by('tp.semester', 'ASC');
        $this->db->order_by('tp.id', 'ASC');
        return $this->db->get()->result();
    }

    public function get_tp_by_id($id)
    {
        $this->db->select('tp.*, m.nama_mapel, cp.elemen as elemen_cp, atp.kode_atp');
        $this->db->from('tbl_tp tp');
        $this->db->join('tbl_mapel m', 'tp.mapel_id = m.id', 'left');
        $this->db->join('tbl_cp cp', 'tp.cp_id = cp.id', 'left');
        $this->db->join('tbl_atp atp', 'tp.atp_id = atp.id', 'left');
        $this->db->where('tp.id', $id);
        return $this->db->get()->row();
    }

    public function insert_tp($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->insert('tbl_tp', $data);
        return $this->db->insert_id();
    }

    public function update_tp($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', $id);
        return $this->db->update('tbl_tp', $data);
    }

    public function delete_tp($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('tbl_tp');
    }

    /**
     * Helper to get CP list by mapel for dropdowns in ATP & TP
     */
    public function get_cp_by_mapel($mapel_id)
    {
        $this->db->where('mapel_id', $mapel_id);
        $this->db->order_by('fase', 'ASC');
        $this->db->order_by('elemen', 'ASC');
        return $this->db->get('tbl_cp')->result();
    }

    /**
     * Helper to get ATP list by mapel for dropdowns in TP
     */
    public function get_atp_by_mapel($mapel_id)
    {
        $this->db->where('mapel_id', $mapel_id);
        $this->db->order_by('kelas', 'ASC');
        $this->db->order_by('kode_atp', 'ASC');
        return $this->db->get('tbl_atp')->result();
    }
}
