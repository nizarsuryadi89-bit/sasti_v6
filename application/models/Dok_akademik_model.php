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

        foreach (['tbl_cp', 'tbl_atp', 'tbl_tp'] as $tbl) {
            if ($this->db->table_exists($tbl)) {
                if (!$this->db->field_exists('sumber', $tbl)) {
                    $this->db->query("ALTER TABLE {$tbl} ADD COLUMN sumber VARCHAR(50) NOT NULL DEFAULT 'Kementerian'");
                }
                if (!$this->db->field_exists('referensi_regulasi', $tbl)) {
                    $this->db->query("ALTER TABLE {$tbl} ADD COLUMN referensi_regulasi VARCHAR(150) NULL DEFAULT NULL");
                }
            }
        }
    }

    public function ensure_menu_registered()
    {
        if (!$this->db->table_exists('tbl_menu') || !$this->db->table_exists('tbl_submenu')) {
            return;
        }
        $exists = $this->db->where('url', 'dok_akademik')->get('tbl_submenu')->row();
        if ($exists) {
            return;
        }

        $parent = $this->db->where('title', 'Kurikulum Center')->get('tbl_menu')->row();
        if (!$parent) {
            $parent = $this->db->where('title', 'Akademik')->get('tbl_menu')->row();
        }
        if (!$parent) {
            $parent = $this->db->where('url', '#')->where('is_active', 1)->order_by('urutan', 'ASC')->get('tbl_menu')->row();
        }
        if (!$parent) {
            return;
        }

        $fields = $this->db->list_fields('tbl_submenu');
        $row = [
            'menu_id'          => (int) $parent->id,
            'kategori_submenu' => in_array('kategori_submenu', $fields, true) ? 'Administrasi Guru' : null,
            'title'            => 'CP, TP & ATP (Kementerian)',
            'url'              => 'dok_akademik',
            'akses_role'       => 'administrator,superadmin,admin,kurikulum,wakasek,operator,kepsek,guru',
            'urutan'           => 8,
            'is_active'        => 1,
        ];
        if (in_array('akses_users', $fields, true)) {
            $row['akses_users'] = '';
        }
        $this->db->insert('tbl_submenu', array_intersect_key($row, array_flip($fields)));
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

    /**
     * Sinkronisasi / Seed template CP, ATP, dan TP Referensi Kementerian ke tbl_mapel sekolah.
     */
    public function seed_kemendikdasmen_defaults()
    {
        $this->load->library('cp_kemendikdasmen_data');
        $templates = Cp_kemendikdasmen_data::get_templates();
        $regulasi = Cp_kemendikdasmen_data::get_regulasi_label();

        $mapels = $this->db->order_by('no_urut', 'ASC')->get('tbl_mapel')->result();
        if (empty($mapels)) {
            return ['cp' => 0, 'atp' => 0, 'tp' => 0, 'matched_mapel' => 0];
        }

        $stats = ['cp' => 0, 'atp' => 0, 'tp' => 0, 'matched_mapel' => 0];
        $matched_ids = [];

        foreach ($mapels as $m) {
            $m_name = strtolower(trim((string) $m->nama_mapel));
            $chosen_tpl = null;

            // Cari kecocokan paling spesifik terlebih dahulu
            foreach ($templates as $tpl) {
                foreach ($tpl['keywords'] as $kw) {
                    if ($kw === 'ipa' || $kw === 'ips') {
                        continue; // fallback belakangan agar Fisika/Kimia/Biologi tidak tertimpa
                    }
                    if (strpos($m_name, $kw) !== false) {
                        $chosen_tpl = $tpl;
                        break 2;
                    }
                }
            }

            if (!$chosen_tpl) {
                continue;
            }

            $matched_ids[$m->id] = true;
            foreach ($chosen_tpl['cp'] as $cp_item) {
                $existing_cp = $this->db->where([
                    'mapel_id' => $m->id,
                    'guru_id'  => 0,
                    'fase'     => $cp_item['fase'],
                    'elemen'   => $cp_item['elemen'],
                ])->get('tbl_cp')->row();

                if ($existing_cp) {
                    $cp_id = (int) $existing_cp->id;
                } else {
                    $cp_id = $this->insert_cp([
                        'guru_id'            => 0,
                        'mapel_id'           => $m->id,
                        'fase'               => $cp_item['fase'],
                        'elemen'             => $cp_item['elemen'],
                        'deskripsi_cp'       => $cp_item['deskripsi_cp'],
                        'sumber'             => 'Kementerian',
                        'referensi_regulasi' => $regulasi,
                    ]);
                    $stats['cp']++;
                }

                if (!empty($cp_item['atp'])) {
                    foreach ($cp_item['atp'] as $atp_item) {
                        $existing_atp = $this->db->where([
                            'mapel_id' => $m->id,
                            'guru_id'  => 0,
                            'cp_id'    => $cp_id,
                            'kode_atp' => $atp_item['kode_atp'],
                        ])->get('tbl_atp')->row();

                        if ($existing_atp) {
                            $atp_id = (int) $existing_atp->id;
                        } else {
                            $atp_id = $this->insert_atp([
                                'cp_id'              => $cp_id,
                                'guru_id'            => 0,
                                'mapel_id'           => $m->id,
                                'kode_atp'           => $atp_item['kode_atp'],
                                'materi_pokok'       => $atp_item['materi_pokok'],
                                'alur_pembelajaran'  => $atp_item['alur_pembelajaran'],
                                'alokasi_waktu'      => $atp_item['alokasi_waktu'],
                                'kelas'              => $atp_item['kelas'],
                                'semester'           => $atp_item['semester'],
                                'sumber'             => 'Kementerian',
                                'referensi_regulasi' => $regulasi,
                            ]);
                            $stats['atp']++;
                        }

                        if (!empty($atp_item['tps'])) {
                            foreach ($atp_item['tps'] as $tp_row) {
                                $existing_tp = $this->db->where([
                                    'mapel_id' => $m->id,
                                    'guru_id'  => 0,
                                    'atp_id'   => $atp_id,
                                    'kode_tp'  => $tp_row[0],
                                ])->get('tbl_tp')->row();

                                if (!$existing_tp) {
                                    $this->insert_tp([
                                        'cp_id'                  => $cp_id,
                                        'atp_id'                 => $atp_id,
                                        'guru_id'                => 0,
                                        'mapel_id'               => $m->id,
                                        'kode_tp'                => $tp_row[0],
                                        'deskripsi_tp'           => $tp_row[1],
                                        'indikator_ketercapaian' => $tp_row[2],
                                        'kelas'                  => $atp_item['kelas'],
                                        'semester'               => $atp_item['semester'],
                                        'sumber'                 => 'Kementerian',
                                        'referensi_regulasi'     => $regulasi,
                                    ]);
                                    $stats['tp']++;
                                }
                            }
                        }
                    }
                }
            }
        }

        $stats['matched_mapel'] = count($matched_ids);
        return $stats;
    }

    /**
     * Adopsi (salin) 1 CP Kementerian beserta ATP dan TP turunannya ke perangkat pribadi guru.
     */
    public function adopt_cp_for_guru($cp_id, $guru_id)
    {
        $cp = $this->get_cp_by_id((int) $cp_id);
        if (!$cp || (int) $guru_id <= 0) {
            return false;
        }

        $new_cp_id = $this->insert_cp([
            'guru_id'            => (int) $guru_id,
            'mapel_id'           => $cp->mapel_id,
            'fase'               => $cp->fase,
            'elemen'             => $cp->elemen,
            'deskripsi_cp'       => $cp->deskripsi_cp,
            'sumber'             => 'Adopsi Guru',
            'referensi_regulasi' => $cp->referensi_regulasi ?? 'Kurikulum Merdeka',
        ]);

        $atps = $this->db->where('cp_id', $cp->id)->order_by('id', 'ASC')->get('tbl_atp')->result();
        foreach ($atps as $atp) {
            $new_atp_id = $this->insert_atp([
                'cp_id'              => $new_cp_id,
                'guru_id'            => (int) $guru_id,
                'mapel_id'           => $atp->mapel_id,
                'kode_atp'           => $atp->kode_atp,
                'materi_pokok'       => $atp->materi_pokok,
                'alur_pembelajaran'  => $atp->alur_pembelajaran,
                'alokasi_waktu'      => $atp->alokasi_waktu,
                'kelas'              => $atp->kelas,
                'semester'           => $atp->semester,
                'sumber'             => 'Adopsi Guru',
                'referensi_regulasi' => $atp->referensi_regulasi ?? 'Kurikulum Merdeka',
            ]);

            $tps = $this->db->where('atp_id', $atp->id)->order_by('id', 'ASC')->get('tbl_tp')->result();
            foreach ($tps as $tp) {
                $this->insert_tp([
                    'cp_id'                  => $new_cp_id,
                    'atp_id'                 => $new_atp_id,
                    'guru_id'                => (int) $guru_id,
                    'mapel_id'               => $tp->mapel_id,
                    'kode_tp'                => $tp->kode_tp,
                    'deskripsi_tp'           => $tp->deskripsi_tp,
                    'indikator_ketercapaian' => $tp->indikator_ketercapaian,
                    'kelas'                  => $tp->kelas,
                    'semester'               => $tp->semester,
                    'sumber'                 => 'Adopsi Guru',
                    'referensi_regulasi'     => $tp->referensi_regulasi ?? 'Kurikulum Merdeka',
                ]);
            }
        }

        return $new_cp_id;
    }

    /**
     * Mengambil struktur hierarki Bagan Administrasi Guru: CP -> ATP -> TP
     */
    public function get_bagan_struktur($mapel_id = null, $fase = null, $sumber_mode = 'semua', $guru_id = null)
    {
        $this->db->select('cp.*, m.nama_mapel, m.kode_mapel, g.guru_namalengkap');
        $this->db->from('tbl_cp cp');
        $this->db->join('tbl_mapel m', 'cp.mapel_id = m.id', 'left');
        $this->db->join('tbl_guru g', 'cp.guru_id = g.guru_id', 'left');
        if ($mapel_id) {
            $this->db->where('cp.mapel_id', (int) $mapel_id);
        }
        if ($fase) {
            $this->db->where('cp.fase', $fase);
        }
        if ($sumber_mode === 'kementerian') {
            $this->db->where('cp.guru_id', 0);
        } elseif ($sumber_mode === 'pribadi' && $guru_id) {
            $this->db->where('cp.guru_id', (int) $guru_id);
        }
        $this->db->order_by('m.no_urut', 'ASC');
        $this->db->order_by('m.nama_mapel', 'ASC');
        $this->db->order_by('cp.fase', 'ASC');
        $this->db->order_by('cp.id', 'ASC');
        $cps = $this->db->get()->result();

        if (empty($cps)) {
            return [];
        }

        $cp_ids = array_map(function ($r) {
            return (int) $r->id;
        }, $cps);

        $atps_raw = $this->db->where_in('cp_id', $cp_ids)
            ->order_by('kelas', 'ASC')
            ->order_by('semester', 'ASC')
            ->order_by('kode_atp', 'ASC')
            ->get('tbl_atp')->result();

        $tps_raw = $this->db->where_in('cp_id', $cp_ids)
            ->order_by('kelas', 'ASC')
            ->order_by('semester', 'ASC')
            ->order_by('kode_tp', 'ASC')
            ->get('tbl_tp')->result();

        $tp_by_atp = [];
        $tp_orphan_by_cp = [];
        foreach ($tps_raw as $tp) {
            if (!empty($tp->atp_id)) {
                $tp_by_atp[(int) $tp->atp_id][] = $tp;
            } else {
                $tp_orphan_by_cp[(int) $tp->cp_id][] = $tp;
            }
        }

        $atp_by_cp = [];
        foreach ($atps_raw as $atp) {
            $atp->tps = $tp_by_atp[(int) $atp->id] ?? [];
            $atp_by_cp[(int) $atp->cp_id][] = $atp;
        }

        foreach ($cps as $cp) {
            $cp->atps = $atp_by_cp[(int) $cp->id] ?? [];
            $cp->orphan_tps = $tp_orphan_by_cp[(int) $cp->id] ?? [];
        }

        return $cps;
    }
}
