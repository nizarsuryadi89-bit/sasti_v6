<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Poeibu_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->_check_and_create_tables();
    }

    private function _check_and_create_tables()
    {
        if (!$this->db->table_exists('tbl_poeibu_kelas')) {
            $this->db->query("
                CREATE TABLE `tbl_poeibu_kelas` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `jadwal_id` int(11) NOT NULL DEFAULT 0,
                  `rombel_id` int(11) NOT NULL DEFAULT 0,
                  `guru_id` int(11) NOT NULL DEFAULT 0,
                  `tanggal` date NOT NULL,
                  `jumlah_siswa_ikut` int(11) NOT NULL DEFAULT 0,
                  `total_nominal` int(11) NOT NULL DEFAULT 0,
                  `sumber_input` varchar(30) NOT NULL DEFAULT 'ppp',
                  `dicatat_oleh` varchar(100) DEFAULT NULL,
                  `keterangan` varchar(255) DEFAULT NULL,
                  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
                  PRIMARY KEY (`id`),
                  KEY `idx_jadwal_tgl` (`jadwal_id`, `tanggal`),
                  KEY `idx_tanggal` (`tanggal`),
                  KEY `idx_rombel` (`rombel_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        } else {
            if (!$this->db->field_exists('sumber_input', 'tbl_poeibu_kelas')) {
                $this->db->query("ALTER TABLE `tbl_poeibu_kelas` ADD COLUMN `sumber_input` varchar(30) NOT NULL DEFAULT 'ppp' AFTER `total_nominal`");
            }
            if (!$this->db->field_exists('dicatat_oleh', 'tbl_poeibu_kelas')) {
                $this->db->query("ALTER TABLE `tbl_poeibu_kelas` ADD COLUMN `dicatat_oleh` varchar(100) DEFAULT NULL AFTER `sumber_input`");
            }
            $uniq = $this->db->query("SHOW INDEX FROM `tbl_poeibu_kelas` WHERE Key_name = 'uniq_poeibu_kelas'")->row();
            if ($uniq) {
                $this->db->query("ALTER TABLE `tbl_poeibu_kelas` DROP INDEX `uniq_poeibu_kelas`, ADD INDEX `idx_jadwal_tgl` (`jadwal_id`, `tanggal`)");
            }
        }

        if (!$this->db->table_exists('tbl_poeibu_penyaluran')) {
            $this->db->query("
                CREATE TABLE `tbl_poeibu_penyaluran` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `tanggal` date NOT NULL,
                  `kategori` varchar(60) NOT NULL DEFAULT 'Pendidikan',
                  `penerima` varchar(150) NOT NULL,
                  `uraian` text DEFAULT NULL,
                  `nominal` int(11) NOT NULL DEFAULT 0,
                  `dicatat_oleh` varchar(100) DEFAULT NULL,
                  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                  PRIMARY KEY (`id`),
                  KEY `idx_tgl_salur` (`tanggal`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");
        }
    }

    public function get_setoran_kelas($jadwal_id, $tanggal)
    {
        return $this->db->where('jadwal_id', (int) $jadwal_id)
            ->where('tanggal', $tanggal)
            ->get('tbl_poeibu_kelas')
            ->row_array();
    }

    public function simpan_setoran_kelas($jadwal_id, $rombel_id, $guru_id, $tanggal, $jumlah_siswa_ikut = 0, $total_nominal = 0, $keterangan = '')
    {
        if (empty($jadwal_id) || empty($tanggal)) {
            return ['jumlah_siswa_ikut' => 0, 'total_nominal' => 0];
        }

        $jml = max(0, (int) $jumlah_siswa_ikut);
        $nom = max(0, (int) preg_replace('/[^0-9]/', '', (string) $total_nominal));
        $ket = trim((string) $keterangan);

        $existing = $this->get_setoran_kelas($jadwal_id, $tanggal);
        if ($existing) {
            $this->db->where('id', $existing['id'])->update('tbl_poeibu_kelas', [
                'rombel_id'         => (int) $rombel_id,
                'guru_id'           => (int) $guru_id,
                'jumlah_siswa_ikut' => $jml,
                'total_nominal'     => $nom,
                'keterangan'        => $ket !== '' ? $ket : 'Akumulasi Sukarela Poe Ibu saat PPP',
            ]);
        } elseif ($nom > 0 || $jml > 0) {
            $this->db->insert('tbl_poeibu_kelas', [
                'jadwal_id'         => (int) $jadwal_id,
                'rombel_id'         => (int) $rombel_id,
                'guru_id'           => (int) $guru_id,
                'tanggal'           => $tanggal,
                'jumlah_siswa_ikut' => $jml,
                'total_nominal'     => $nom,
                'keterangan'        => $ket !== '' ? $ket : 'Akumulasi Sukarela Poe Ibu saat PPP',
            ]);
        }

        return ['jumlah_siswa_ikut' => $jml, 'total_nominal' => $nom];
    }

    public function simpan_pemasukan_manual($data)
    {
        return $this->db->insert('tbl_poeibu_kelas', $data);
    }

    public function update_pemasukan_manual($id, $data)
    {
        return $this->db->where('id', (int) $id)->update('tbl_poeibu_kelas', $data);
    }

    public function hapus_pemasukan($id)
    {
        return $this->db->where('id', (int) $id)->delete('tbl_poeibu_kelas');
    }

    public function get_ringkasan_kas($tgl_awal = null, $tgl_akhir = null, $rombel_id = null)
    {
        $all_in = (int) ($this->db->select_sum('total_nominal')->get('tbl_poeibu_kelas')->row()->total_nominal ?? 0);
        $all_out = (int) ($this->db->select_sum('nominal')->get('tbl_poeibu_penyaluran')->row()->nominal ?? 0);

        $this->db->select('COALESCE(SUM(total_nominal), 0) as total_nominal, COALESCE(SUM(jumlah_siswa_ikut), 0) as total_siswa_ikut, SUM(CASE WHEN total_nominal > 0 THEN 1 ELSE 0 END) as kali_setor, COUNT(DISTINCT CASE WHEN total_nominal > 0 THEN rombel_id END) as kelas_aktif');
        $this->db->from('tbl_poeibu_kelas');
        if (!empty($tgl_awal)) $this->db->where('tanggal >=', $tgl_awal);
        if (!empty($tgl_akhir)) $this->db->where('tanggal <=', $tgl_akhir);
        if (!empty($rombel_id)) $this->db->where('rombel_id', (int) $rombel_id);
        $per = $this->db->get()->row_array();

        $this->db->select('COALESCE(SUM(nominal), 0) as total_salur');
        $this->db->from('tbl_poeibu_penyaluran');
        if (!empty($tgl_awal)) $this->db->where('tanggal >=', $tgl_awal);
        if (!empty($tgl_akhir)) $this->db->where('tanggal <=', $tgl_akhir);
        $salur = $this->db->get()->row_array();

        return [
            'periode_nominal'    => (int) ($per['total_nominal'] ?? 0),
            'periode_siswa_ikut' => (int) ($per['total_siswa_ikut'] ?? 0),
            'periode_kali_setor' => (int) ($per['kali_setor'] ?? 0),
            'periode_kelas_aktif'=> (int) ($per['kelas_aktif'] ?? 0),
            'periode_salur'      => (int) ($salur['total_salur'] ?? 0),
            'total_masuk_semua'  => $all_in,
            'total_keluar_semua' => $all_out,
            'saldo_kas'          => max(0, $all_in - $all_out),
        ];
    }

    public function get_rekap_per_kelas($tgl_awal = null, $tgl_akhir = null, $rombel_id = null)
    {
        $this->db->select('r.rombel_id, r.rombel_nama, COALESCE(SUM(p.total_nominal), 0) as total_nominal, COALESCE(SUM(p.jumlah_siswa_ikut), 0) as total_siswa_ikut, SUM(CASE WHEN p.total_nominal > 0 THEN 1 ELSE 0 END) as hari_lapor, (SELECT COUNT(*) FROM tbl_siswa sx WHERE sx.rombel_id = r.rombel_id AND sx.status = "1") as total_siswa_kelas', false);
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_tahunajaran t', 'r.tahun_id = t.tahun_id');
        $join_cond = 'p.rombel_id = r.rombel_id';
        if (!empty($tgl_awal)) $join_cond .= ' AND p.tanggal >= ' . $this->db->escape($tgl_awal);
        if (!empty($tgl_akhir)) $join_cond .= ' AND p.tanggal <= ' . $this->db->escape($tgl_akhir);
        $this->db->join('tbl_poeibu_kelas p', $join_cond, 'left');
        $this->db->where('t.status', 'Aktif');
        if (!empty($rombel_id)) {
            $this->db->where('r.rombel_id', (int) $rombel_id);
        }
        $this->db->group_by('r.rombel_id, r.rombel_nama');
        $this->db->order_by('total_nominal', 'DESC');
        $this->db->order_by('r.rombel_nama', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_rekap_harian($tgl_awal = null, $tgl_akhir = null, $rombel_id = null)
    {
        $this->db->select('p.tanggal, COUNT(DISTINCT p.rombel_id) as jumlah_kelas, COALESCE(SUM(p.jumlah_siswa_ikut), 0) as jumlah_siswa_ikut, COALESCE(SUM(p.total_nominal), 0) as total_nominal');
        $this->db->from('tbl_poeibu_kelas p');
        $this->db->where('p.total_nominal >', 0);
        if (!empty($tgl_awal)) $this->db->where('p.tanggal >=', $tgl_awal);
        if (!empty($tgl_akhir)) $this->db->where('p.tanggal <=', $tgl_akhir);
        if (!empty($rombel_id)) $this->db->where('p.rombel_id', (int) $rombel_id);
        $this->db->group_by('p.tanggal');
        $this->db->order_by('p.tanggal', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_riwayat_setoran_kelas($tgl_awal = null, $tgl_akhir = null, $rombel_id = null, $limit = 500)
    {
        $this->db->select('p.*, r.rombel_nama, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_poeibu_kelas p');
        $this->db->join('tbl_rombel r', 'p.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'p.guru_id = g.guru_id', 'left');
        $this->db->group_start()->where('p.total_nominal >', 0)->or_where('p.jumlah_siswa_ikut >', 0)->group_end();
        if (!empty($tgl_awal)) $this->db->where('p.tanggal >=', $tgl_awal);
        if (!empty($tgl_akhir)) $this->db->where('p.tanggal <=', $tgl_akhir);
        if (!empty($rombel_id)) $this->db->where('p.rombel_id', (int) $rombel_id);
        $this->db->order_by('p.tanggal', 'DESC');
        $this->db->order_by('p.id', 'DESC');
        if ($limit > 0) $this->db->limit((int) $limit);
        return $this->db->get()->result_array();
    }

    public function get_penyaluran($tgl_awal = null, $tgl_akhir = null)
    {
        $this->db->from('tbl_poeibu_penyaluran');
        if (!empty($tgl_awal)) $this->db->where('tanggal >=', $tgl_awal);
        if (!empty($tgl_akhir)) $this->db->where('tanggal <=', $tgl_akhir);
        $this->db->order_by('tanggal', 'DESC');
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result_array();
    }

    public function simpan_penyaluran($data)
    {
        return $this->db->insert('tbl_poeibu_penyaluran', $data);
    }

    public function update_penyaluran($id, $data)
    {
        return $this->db->where('id', (int) $id)->update('tbl_poeibu_penyaluran', $data);
    }

    public function hapus_penyaluran($id)
    {
        return $this->db->where('id', (int) $id)->delete('tbl_poeibu_penyaluran');
    }

    public function get_rekap_penggunaan_per_kategori($tgl_awal = null, $tgl_akhir = null)
    {
        $this->db->select('kategori, COUNT(*) as jumlah_transaksi, COALESCE(SUM(nominal), 0) as total_nominal');
        $this->db->from('tbl_poeibu_penyaluran');
        if (!empty($tgl_awal)) $this->db->where('tanggal >=', $tgl_awal);
        if (!empty($tgl_akhir)) $this->db->where('tanggal <=', $tgl_akhir);
        $this->db->group_by('kategori');
        $this->db->order_by('total_nominal', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_buku_kas_saldo($tgl_awal = null, $tgl_akhir = null, $rombel_id = null)
    {
        // Hitung saldo awal sebelum $tgl_awal
        $pre_in = 0;
        $pre_out = 0;
        if (!empty($tgl_awal)) {
            $this->db->select_sum('total_nominal')->where('tanggal <', $tgl_awal);
            if (!empty($rombel_id)) $this->db->where('rombel_id', (int) $rombel_id);
            $pre_in = (int) ($this->db->get('tbl_poeibu_kelas')->row()->total_nominal ?? 0);

            if (empty($rombel_id)) {
                $pre_out = (int) ($this->db->select_sum('nominal')->where('tanggal <', $tgl_awal)->get('tbl_poeibu_penyaluran')->row()->nominal ?? 0);
            }
        }
        $saldo_awal = $pre_in - $pre_out;

        // Ambil mutasi masuk (akumulasi kelas PPP, susulan admin, & saldo awal eksisting)
        $this->db->select('p.id, p.rombel_id, p.tanggal, p.total_nominal, p.jumlah_siswa_ikut, p.sumber_input, p.dicatat_oleh, p.keterangan, r.rombel_nama, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_poeibu_kelas p');
        $this->db->join('tbl_rombel r', 'p.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'p.guru_id = g.guru_id', 'left');
        $this->db->where('p.total_nominal >', 0);
        if (!empty($tgl_awal)) $this->db->where('p.tanggal >=', $tgl_awal);
        if (!empty($tgl_akhir)) $this->db->where('p.tanggal <=', $tgl_akhir);
        if (!empty($rombel_id)) $this->db->where('p.rombel_id', (int) $rombel_id);
        $masuk_rows = $this->db->get()->result_array();

        $mutasi = [];
        foreach ($masuk_rows as $m) {
            $sumber = $m['sumber_input'] ?? 'ppp';
            $is_saldo_awal = ($sumber === 'saldo_awal');
            $is_manual = ($sumber === 'manual_admin');
            $kat = $is_saldo_awal ? 'Saldo Awal Kas' : ($is_manual ? 'Setoran Susulan' : 'Setoran Kelas');
            $judul = $is_saldo_awal
                ? 'Saldo Kas Eksisting Sebelum Sistem'
                : ('Kelas ' . ($m['rombel_nama'] ?: '-') . ($m['jumlah_siswa_ikut'] > 0 ? ' (' . (int) $m['jumlah_siswa_ikut'] . ' siswa)' : ''));
            $pencatat = !empty($m['dicatat_oleh']) ? $m['dicatat_oleh'] : ($m['nama_guru'] ?: '-');

            $mutasi[] = [
                'tanggal'  => $m['tanggal'],
                'order_no' => $is_saldo_awal ? 0 : 1,
                'id'       => (int) $m['id'],
                'jenis'    => 'masuk',
                'kategori' => $kat,
                'judul'    => $judul,
                'uraian'   => $m['keterangan'] ?: ($is_saldo_awal ? 'Saldo awal yang belum terinput ke sistem' : 'Akumulasi Sukarela Poe Ibu saat PPP'),
                'debit'    => (int) $m['total_nominal'],
                'kredit'   => 0,
                'pencatat' => $pencatat,
                'action_data' => [
                    'id' => (int) $m['id'],
                    'sumber_input' => $sumber,
                    'tanggal' => $m['tanggal'],
                    'rombel_id' => (int) $m['rombel_id'],
                    'jumlah_siswa_ikut' => (int) $m['jumlah_siswa_ikut'],
                    'total_nominal' => (int) $m['total_nominal'],
                    'keterangan' => (string) $m['keterangan'],
                ],
            ];
        }

        // Ambil mutasi keluar (penggunaan / penyaluran) - jika tidak sedang filter 1 kelas saja
        if (empty($rombel_id)) {
            $keluar_rows = $this->get_penyaluran($tgl_awal, $tgl_akhir);
            foreach ($keluar_rows as $k) {
                $mutasi[] = [
                    'tanggal'  => $k['tanggal'],
                    'order_no' => 2,
                    'id'       => (int) $k['id'],
                    'jenis'    => 'keluar',
                    'kategori' => $k['kategori'],
                    'judul'    => 'Penggunaan: ' . $k['penerima'],
                    'uraian'   => $k['uraian'] ?: '-',
                    'debit'    => 0,
                    'kredit'   => (int) $k['nominal'],
                    'pencatat' => $k['dicatat_oleh'] ?: '-',
                    'action_data' => [
                        'id' => (int) $k['id'],
                        'tanggal' => $k['tanggal'],
                        'kategori' => $k['kategori'],
                        'penerima' => $k['penerima'],
                        'nominal' => (int) $k['nominal'],
                        'uraian' => (string) ($k['uraian'] ?? ''),
                    ],
                ];
            }
        }

        usort($mutasi, function ($a, $b) {
            if ($a['tanggal'] !== $b['tanggal']) {
                return strcmp($a['tanggal'], $b['tanggal']);
            }
            if ($a['order_no'] !== $b['order_no']) {
                return $a['order_no'] - $b['order_no'];
            }
            return $a['id'] - $b['id'];
        });

        $running = $saldo_awal;
        $total_masuk = 0;
        $total_keluar = 0;
        foreach ($mutasi as &$row) {
            $total_masuk += $row['debit'];
            $total_keluar += $row['kredit'];
            $running = $running + $row['debit'] - $row['kredit'];
            $row['saldo_berjalan'] = $running;
        }
        unset($row);

        return [
            'saldo_awal'          => $saldo_awal,
            'total_masuk_periode' => $total_masuk,
            'total_keluar_periode'=> $total_keluar,
            'saldo_akhir_periode' => $running,
            'mutasi'              => $mutasi,
        ];
    }

    public function get_all_rombel()
    {
        $this->db->select('r.rombel_id, r.rombel_nama');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_tahunajaran t', 'r.tahun_id = t.tahun_id');
        $this->db->where('t.status', 'Aktif');
        $list = $this->db->get()->result();

        usort($list, function ($a, $b) {
            return strnatcmp($a->rombel_nama, $b->rombel_nama);
        });
        return $list;
    }
}
