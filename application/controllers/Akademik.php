<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_DB_query_builder $db
 * @property CI_Input $input
 * @property Absensi_model $Absensi_model
 * @property Notifikasi_model $Notifikasi_model
 * @property Siswa_model $Siswa_model
 * @property Mapel_model $Mapel_model
 * @property Jadwal_model $Jadwal_model
 * @property Guru_model $Guru_model
 * @property Absensi_mapel_model $Absensi_mapel_model
 * @property Nilai_mapel_model $Nilai_mapel_model
 */
class Akademik extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Absensi_model');
        $this->load->model('Notifikasi_model');
        $this->load->model('Siswa_model');
        $this->load->model('Mapel_model');
        $this->load->model('Jadwal_model');
        $this->load->model('Guru_model');
        $this->load->model('Materi_model');
        $this->load->model('Kuis_model');
        $this->load->model('Kelompok_model');
        $this->load->model('Nilai_mapel_model');
        $this->_ensure_bobot_columns();
    }

    /**
     * Memastikan kolom bobot sudah ada di tbl_jadwal (auto-migration)
     */
    private function _ensure_bobot_columns()
    {
        if (!$this->db->table_exists('tbl_jadwal')) return;

        $this->load->dbforge();
        $columns = [
            'bobot_tugas'   => ['type' => 'INT', 'constraint' => 3, 'default' => 30, 'null' => TRUE, 'after' => 'jam_selesai'],
            'bobot_uh'      => ['type' => 'INT', 'constraint' => 3, 'default' => 30, 'null' => TRUE, 'after' => 'bobot_tugas'],
            'bobot_ujian'   => ['type' => 'INT', 'constraint' => 3, 'default' => 40, 'null' => TRUE, 'after' => 'bobot_uh'],
            'bobot_sikap'   => ['type' => 'INT', 'constraint' => 3, 'default' => 0,  'null' => TRUE, 'after' => 'bobot_ujian'],
            'jumlah_tugas'  => ['type' => 'INT', 'constraint' => 2, 'default' => 4,  'null' => TRUE, 'after' => 'bobot_sikap'],
            'jumlah_uh'     => ['type' => 'INT', 'constraint' => 1, 'default' => 2,  'null' => TRUE, 'after' => 'jumlah_tugas'],
            'kkm'           => ['type' => 'INT', 'constraint' => 3, 'default' => 75, 'null' => FALSE, 'after' => 'jumlah_uh'],
        ];
        foreach ($columns as $col => $def) {
            if (!$this->db->field_exists($col, 'tbl_jadwal')) {
                $this->dbforge->add_column('tbl_jadwal', [$col => $def]);
            } else if ($col == 'jumlah_tugas') {
                $this->dbforge->modify_column('tbl_jadwal', [$col => $def]); // Ensure constraint is 2
            }
        }
        
        // Tambahkan kolom tugas5 s/d tugas15 di tbl_nilai_mapel
        if ($this->db->table_exists('tbl_nilai_mapel')) {
            for ($i = 5; $i <= 15; $i++) {
                if (!$this->db->field_exists('tugas' . $i, 'tbl_nilai_mapel')) {
                    $this->dbforge->add_column('tbl_nilai_mapel', [
                        'tugas' . $i => ['type' => 'FLOAT', 'default' => 0, 'null' => TRUE, 'after' => 'tugas' . ($i-1)]
                    ]);
                }
            }
        }

        // Tambahkan kolom sikap di tbl_nilai_mapel jika belum ada
        if ($this->db->table_exists('tbl_nilai_mapel') && !$this->db->field_exists('sikap', 'tbl_nilai_mapel')) {
            $this->dbforge->add_column('tbl_nilai_mapel', [
                'sikap' => ['type' => 'INT', 'constraint' => 3, 'default' => 0, 'null' => TRUE, 'after' => 'uas']
            ]);
        }

        // Tambahkan kolom feedback di tbl_materi_respon jika belum ada
        if ($this->db->table_exists('tbl_materi_respon') && !$this->db->field_exists('feedback', 'tbl_materi_respon')) {
            $this->dbforge->add_column('tbl_materi_respon', [
                'feedback' => ['type' => 'TEXT', 'null' => TRUE, 'after' => 'skor']
            ]);
        }
    }

    /**
     * Manage Jadwal / Pengaturan Kelas Mapel (ADMIN ONLY)
     */
    public function jadwal()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        // Allow administrator and guru
        if ($level != 'administrator' && $level != 'guru' && $level != 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        $is_admin = in_array($current_role, ['administrator', 'admin', 'superadmin']);

        $guru_id = null;
        if (!$is_admin) {
            $guru_id = $this->session->userdata('guru_id');
            if (empty($guru_id)) {
                $nip = $this->session->userdata('username');
                $guru = $this->Guru_model->get_guru_by_nip($nip);
                if ($guru) {
                    $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
                    $this->session->set_userdata('guru_id', $guru_id);
                }
            }
        }

        $data['jadwal'] = $this->Jadwal_model->get_all_jadwal($guru_id);
        $data['mapel'] = $this->Mapel_model->get_all_mapel();

        // Only load other data if admin, or just load it anyway (it's for dropdowns usually)
        // Filter rombel based on active academic year
        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'Aktif'])->row();
        if ($tahun_aktif) {
            $this->db->where('tahun_id', $tahun_aktif->tahun_id);
        }
        $rombel = $this->db->get('tbl_rombel')->result();
        usort($rombel, function($a, $b) {
            return strnatcasecmp($a->rombel_nama, $b->rombel_nama);
        });
        $data['rombel'] = $rombel;

        $data['guru'] = $this->Guru_model->get_all_guru()->result();

        $this->load->view('head', $data);
        $this->load->view('akademik/jadwal', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Save Schedule (Add / Edit) - ADMIN ONLY
     */
    public function simpan_jadwal()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        $id = $this->input->post('id');
        // Accept as array to support multiple selection
        $rombel_ids = (array) $this->input->post('rombel_id');
        $mapel_id = $this->input->post('mapel_id');
        $guru_id = $this->input->post('guru_id');
        $hari = $this->input->post('hari');
        $jam_mulai = $this->input->post('jam_mulai');
        $jam_selesai = $this->input->post('jam_selesai');
        $swap_if_conflict = $this->input->post('swap_if_conflict') === '1';

        if (!empty($id)) {
            // EDIT MODE (Single Rombel)
            $jadwal_lama = $this->db->get_where('tbl_jadwal', ['id' => $id])->row();
            if (!$jadwal_lama) {
                $this->session->set_flashdata('error', 'Jadwal tidak ditemukan.');
                redirect('akademik/jadwal');
                return;
            }

            // Cek apakah jadwal ini sudah memiliki data nilai dari Guru
            $nilai_count = $this->db->where('jadwal_id', $id)->count_all_results('tbl_nilai_mapel');

            if ($nilai_count > 0) {
                // Skenario A: Jadwal sudah ada nilai, KUNCI mapel_id dan rombel_id ke jadwal lama
                // agar pemindahan Hari, Jam Mengajar, dan Guru Pengampu BERJALAN LANCAR & data nilai tetap aman!
                $rombel_id = $jadwal_lama->rombel_id;
                $mapel_id  = $jadwal_lama->mapel_id;
            } else {
                $clean_rombel_ids = array_filter($rombel_ids, function($v) { return !empty($v); });
                $rombel_id = !empty($clean_rombel_ids) ? reset($clean_rombel_ids) : $jadwal_lama->rombel_id;
                if (empty($mapel_id)) {
                    $mapel_id = $jadwal_lama->mapel_id;
                }
            }

            // Validate time if both are set
            if (!empty($jam_mulai) && !empty($jam_selesai)) {
                if (strtotime($jam_mulai) >= strtotime($jam_selesai)) {
                    $this->session->set_flashdata('error', 'Jam selesai harus lebih lambat dari jam mulai.');
                    redirect('akademik/jadwal#rombel-' . $rombel_id);
                    return;
                }
            }

            // Jangan izinkan dua mata pelajaran menempati kelas dan rentang waktu yang sama.
            // ID jadwal yang sedang diedit dikecualikan agar perpindahan record itu sendiri
            // tidak dianggap sebagai bentrok.
            $bentrok = $this->get_jadwal_bentrok($rombel_id, $hari, $jam_mulai, $jam_selesai, $id);
            if ($bentrok) {
                if (!$swap_if_conflict) {
                    $this->session->set_flashdata(
                        'error',
                        'Gagal memindahkan jadwal. Slot tersebut sudah ditempati ' .
                        $bentrok->nama_mapel . ' (' . substr($bentrok->jam_mulai, 0, 5) .
                        'â€“' . substr($bentrok->jam_selesai, 0, 5) . '). Aktifkan opsi Tukar Jadwal untuk menukar kedua slot tanpa menghilangkan nilai.'
                    );
                    redirect('akademik/jadwal#rombel-' . $rombel_id);
                    return;
                }

                if ((string) $rombel_id !== (string) $jadwal_lama->rombel_id) {
                    $this->session->set_flashdata(
                        'error',
                        'Pertukaran otomatis hanya dapat dilakukan di kelas yang sama agar nilai siswa tidak berpindah ke rombel lain.'
                    );
                    redirect('akademik/jadwal#rombel-' . $jadwal_lama->rombel_id);
                    return;
                }

                $bentrok_target_lain = $this->get_jadwal_bentrok(
                    $rombel_id,
                    $hari,
                    $jam_mulai,
                    $jam_selesai,
                    [$id, $bentrok->id]
                );
                if ($bentrok_target_lain) {
                    $this->session->set_flashdata(
                        'error',
                        'Jadwal tidak dapat ditukar otomatis karena slot tujuan berisi lebih dari satu pelajaran. Selesaikan data bentrok pada slot tersebut terlebih dahulu.'
                    );
                    redirect('akademik/jadwal#rombel-' . $rombel_id);
                    return;
                }

                // Slot lama harus bebas dari jadwal ketiga setelah kedua ID yang akan
                // ditukar dikecualikan. Ini mencegah pertukaran membuat bentrok baru.
                $bentrok_slot_lama = $this->get_jadwal_bentrok(
                    $jadwal_lama->rombel_id,
                    $jadwal_lama->hari,
                    $jadwal_lama->jam_mulai,
                    $jadwal_lama->jam_selesai,
                    [$id, $bentrok->id]
                );
                if ($bentrok_slot_lama) {
                    $this->session->set_flashdata(
                        'error',
                        'Jadwal tidak dapat ditukar karena slot asal juga ditempati ' . $bentrok_slot_lama->nama_mapel . '.'
                    );
                    redirect('akademik/jadwal#rombel-' . $rombel_id);
                    return;
                }

                $this->db->trans_start();
                $this->db->where('id', $bentrok->id);
                $this->db->update('tbl_jadwal', [
                    'hari' => $jadwal_lama->hari,
                    'jam_mulai' => $jadwal_lama->jam_mulai,
                    'jam_selesai' => $jadwal_lama->jam_selesai,
                ]);
                $this->db->where('id', $id);
                $this->db->update('tbl_jadwal', [
                    'rombel_id' => $rombel_id,
                    'mapel_id' => $mapel_id,
                    'guru_id' => !empty($guru_id) ? $guru_id : null,
                    'hari' => $hari,
                    'jam_mulai' => $jam_mulai,
                    'jam_selesai' => $jam_selesai,
                ]);
                $this->db->trans_complete();

                if ($this->db->trans_status() === FALSE) {
                    $this->session->set_flashdata('error', 'Gagal menukar jadwal. Tidak ada jadwal atau nilai yang diubah.');
                } else {
                    $this->session->set_flashdata(
                        'success',
                        'Jadwal berhasil ditukar dengan ' . $bentrok->nama_mapel . '. Seluruh nilai kedua pelajaran tetap terhubung.'
                    );
                }
                redirect('akademik/jadwal#rombel-' . $rombel_id);
                return;
            }

            $data = [
                'rombel_id' => $rombel_id,
                'mapel_id' => $mapel_id,
                'guru_id' => !empty($guru_id) ? $guru_id : null,
                'hari' => !empty($hari) ? $hari : null,
                'jam_mulai' => !empty($jam_mulai) ? $jam_mulai : null,
                'jam_selesai' => !empty($jam_selesai) ? $jam_selesai : null,
            ];
            // Pindahkan jadwal dengan UPDATE pada record yang sama. Jangan membuat jadwal
            // baru atau memindahkan tbl_nilai_mapel: seluruh nilai tetap terhubung melalui
            // jadwal_id yang sama dan otomatis mengikuti hari/jam/guru yang baru.
            $this->db->trans_start();
            $this->db->where('id', $id);
            $this->db->update('tbl_jadwal', $data);
            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Gagal memindahkan jadwal. Jadwal dan data nilai tidak diubah.');
                redirect('akademik/jadwal#rombel-' . $rombel_id);
                return;
            }

            $nilai_message = $nilai_count > 0
                ? " {$nilai_count} data nilai tetap terhubung dan ikut ke jadwal baru."
                : '';
            $this->session->set_flashdata('success', 'Jadwal pelajaran berhasil dipindahkan tanpa membuat jadwal baru.' . $nilai_message);
            redirect('akademik/jadwal#rombel-' . $rombel_id);
            return;

        } else {
            // INSERT MODE (Multiple Rombel)
            if (empty($rombel_ids) || empty($mapel_id)) {
                $this->session->set_flashdata('error', 'Target Kelas dan Mata Pelajaran wajib diisi.');
                redirect('akademik/jadwal');
                return;
            }

            // Validate time if both are set
            if (!empty($jam_mulai) && !empty($jam_selesai)) {
                if (strtotime($jam_mulai) >= strtotime($jam_selesai)) {
                    $this->session->set_flashdata('error', 'Jam selesai harus lebih lambat dari jam mulai.');
                    redirect('akademik/jadwal');
                    return;
                }
            }
            $success_count = 0;
            $errors = [];

            foreach ($rombel_ids as $rombel_id) {
                // Get rombel name for error messages
                $rombel_nama = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row()->rombel_nama ?? 'Unknown';

                $bentrok = $this->get_jadwal_bentrok($rombel_id, $hari, $jam_mulai, $jam_selesai);
                if ($bentrok) {
                    $errors[] = "Kelas $rombel_nama pada slot tersebut sudah ditempati {$bentrok->nama_mapel}.";
                    continue;
                }

                // Check Duplicates (Disabled to allow multiple schedules for same subject on different days)
                /*
                $this->db->where('rombel_id', $rombel_id);
                $this->db->where('mapel_id', $mapel_id);
                if ($this->db->get('tbl_jadwal')->row()) {
                    $errors[] = "Kelas $rombel_nama sudah memiliki mapel ini.";
                    continue;
                }
                */

                // Check Clashes (Disabled as requested to allow multiple entries for the same teacher/kewalikelasan)
                /*
                if (!empty($guru_id) && !empty($hari) && !empty($jam_mulai) && !empty($jam_selesai)) {
                    $this->db->where('guru_id', $guru_id);
                    $this->db->where('hari', $hari);
                    $this->db->group_start();
                    $this->db->where("('$jam_mulai' >= jam_mulai AND '$jam_mulai' < jam_selesai)");
                    $this->db->or_where("('$jam_selesai' > jam_mulai AND '$jam_selesai' <= jam_selesai)");
                    $this->db->or_where("(jam_mulai >= '$jam_mulai' AND jam_selesai <= '$jam_selesai')");
                    $this->db->group_end();
                    if ($this->db->get('tbl_jadwal')->row()) {
                        $errors[] = "Guru bentrok di hari/jam tersebut untuk kelas $rombel_nama.";
                        continue;
                    }
                }
                */

                $data = [
                    'rombel_id' => $rombel_id,
                    'mapel_id' => $mapel_id,
                    'guru_id' => !empty($guru_id) ? $guru_id : null,
                    'hari' => !empty($hari) ? $hari : null,
                    'jam_mulai' => !empty($jam_mulai) ? $jam_mulai : null,
                    'jam_selesai' => !empty($jam_selesai) ? $jam_selesai : null,
                ];

                $this->db->insert('tbl_jadwal', $data);
                $new_id = $this->db->insert_id();
                $this->Jadwal_model->generate_students_from_rombel($new_id);
                $success_count++;
            }

            if ($success_count > 0 && empty($errors)) {
                $this->session->set_flashdata('success', "$success_count jadwal pelajaran baru berhasil disimpan.");
            } elseif ($success_count > 0 && !empty($errors)) {
                $this->session->set_flashdata('warning', "$success_count jadwal disimpan. Gagal: " . implode(" ", $errors));
            } else {
                $this->session->set_flashdata('error', "Gagal menyimpan jadwal: " . implode(" ", $errors));
            }
        }

        $target_hash = !empty($rombel_ids) ? '#rombel-' . $rombel_ids[0] : '';
        redirect('akademik/jadwal' . $target_hash);
    }

    /**
     * Cari jadwal lain yang waktunya beririsan pada rombel yang sama.
     * Batas yang hanya bersentuhan (mis. selesai 13:30 lalu mulai 13:30)
     * tidak dianggap bentrok.
     */
    private function get_jadwal_bentrok($rombel_id, $hari, $jam_mulai, $jam_selesai, $exclude_id = null)
    {
        if (empty($rombel_id) || empty($hari) || empty($jam_mulai) || empty($jam_selesai)) {
            return null;
        }

        $this->db->select('j.id, j.jam_mulai, j.jam_selesai, m.nama_mapel');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'm.id = j.mapel_id', 'left');
        $this->db->where('j.rombel_id', $rombel_id);
        $this->db->where('j.hari', $hari);
        $this->db->where('j.jam_mulai <', $jam_selesai);
        $this->db->where('j.jam_selesai >', $jam_mulai);

        if (!empty($exclude_id)) {
            if (is_array($exclude_id)) {
                $this->db->where_not_in('j.id', $exclude_id);
            } else {
                $this->db->where('j.id !=', $exclude_id);
            }
        }

        return $this->db->get()->row();
    }

    /**
     * Delete Schedule - ADMIN ONLY
     */
    public function delete_jadwal($id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        $id = intval($id);
        
        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $id])->row();
        
        // PROTEKSI: Jangan izinkan hapus jika sudah ada nilai yang diinput guru
        $nilai_count = $this->db->where('jadwal_id', $id)->count_all_results('tbl_nilai_mapel');
        if ($nilai_count > 0) {
            $this->session->set_flashdata('error', 'Gagal menghapus! Jadwal ini sudah memiliki data nilai dari Guru. Tidak dapat dihapus untuk mencegah hilangnya data nilai.');
            $target_hash = $jadwal ? '#rombel-' . $jadwal->rombel_id : '';
            redirect('akademik/jadwal' . $target_hash);
            return;
        }

        $this->db->trans_start();
        
        // Remove mappings and references to prevent orphan records
        $this->db->delete('tbl_siswa_jadwal', ['jadwal_id' => $id]);
        $this->db->delete('tbl_nilai_mapel', ['jadwal_id' => $id]);
        
        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $id])->row();
        if ($jadwal) {
            // Pastikan kita hanya menghapus absensi jika tidak ada lagi jadwal lain dengan mapel & rombel yang sama
            $other_jadwal_count = $this->db->where('mapel_id', $jadwal->mapel_id)
                                           ->where('rombel_id', $jadwal->rombel_id)
                                           ->where('id !=', $id)
                                           ->count_all_results('tbl_jadwal');
            
            if ($other_jadwal_count == 0) {
                $this->db->delete('tbl_absensi_mapel', [
                    'mapel_id' => $jadwal->mapel_id,
                    'rombel_id' => $jadwal->rombel_id
                ]);
            }
        }

        $this->db->delete('tbl_jadwal', ['id' => $id]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal menghapus jadwal pelajaran.');
        } else {
            $this->session->set_flashdata('success', 'Jadwal pelajaran berhasil dihapus secara permanen beserta seluruh data terkait.');
        }
        $target_hash = $jadwal ? '#rombel-' . $jadwal->rombel_id : '';
        redirect('akademik/jadwal' . $target_hash);
    }

    /**
     * API: Scan jadwal duplikat pada tahun ajaran aktif (ADMIN ONLY)
     */
    public function api_scan_duplikat_jadwal()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($level, ['administrator', 'admin', 'superadmin']) && !in_array($current_role, ['administrator', 'admin', 'superadmin'])) {
            echo json_encode(['status' => false, 'message' => 'Akses ditolak!']);
            return;
        }

        header('Content-Type: application/json');

        // Cari tahu tahun ajaran aktif
        $this->db->group_start();
        $this->db->where('status', 'aktif');
        $this->db->or_where('status', 'Aktif');
        $this->db->group_end();
        $tahun_aktif = $this->db->get('tbl_tahunajaran')->row();
        $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : null;

        // Cari pasangan rombel_id & mapel_id yang memiliki lebih dari 1 jadwal
        $this->db->select('j.rombel_id, j.mapel_id, COUNT(j.id) as total_jadwal, r.rombel_nama, m.nama_mapel, m.kode_mapel');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        if ($tahun_id) {
            $this->db->where('r.tahun_id', $tahun_id);
        }
        $this->db->group_by(['j.rombel_id', 'j.mapel_id', 'r.rombel_nama', 'm.nama_mapel', 'm.kode_mapel']);
        $this->db->having('COUNT(j.id) > 1');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $this->db->order_by('m.nama_mapel', 'ASC');
        $duplikat_groups = $this->db->get()->result();

        if (empty($duplikat_groups)) {
            echo json_encode([
                'status' => true,
                'total_duplikat' => 0,
                'data' => []
            ]);
            return;
        }

        // BATCH QUERY 1: Ambil seluruh jadwal yang relevan sekaligus (1 query untuk seluruh grup)
        $rombel_ids = array_unique(array_map(function($g) { return $g->rombel_id; }, $duplikat_groups));
        $mapel_ids  = array_unique(array_map(function($g) { return $g->mapel_id; }, $duplikat_groups));

        $this->db->select('j.id, j.rombel_id, j.mapel_id, j.guru_id, j.hari, j.jam_mulai, j.jam_selesai, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where_in('j.rombel_id', $rombel_ids);
        $this->db->where_in('j.mapel_id', $mapel_ids);
        $this->db->order_by('j.id', 'ASC');
        $all_schedules = $this->db->get()->result();

        // Kelompokkan jadwal per rombel_id & mapel_id di PHP (super cepat)
        $sched_by_group = [];
        $all_jids = [];
        foreach ($all_schedules as $s) {
            $key = $s->rombel_id . '_' . $s->mapel_id;
            $sched_by_group[$key][] = $s;
            $all_jids[] = $s->id;
        }

        // BATCH QUERY 2: Ambil statistik nilai untuk seluruh jadwal sekaligus dalam 1 query GROUP BY
        $grade_stats = [];
        if (!empty($all_jids)) {
            $this->db->select('jadwal_id, COUNT(DISTINCT siswa_nim) as total_siswa,
                SUM(CASE WHEN (uh1 > 0 OR uh2 > 0 OR uts > 0 OR uas > 0 OR tugas1 > 0 OR tugas2 > 0) THEN 1 ELSE 0 END) as siswa_ada_nilai,
                SUM(CASE WHEN uh1 > 0 THEN 1 ELSE 0 END + CASE WHEN uh2 > 0 THEN 1 ELSE 0 END +
                    CASE WHEN uts > 0 THEN 1 ELSE 0 END + CASE WHEN uas > 0 THEN 1 ELSE 0 END +
                    CASE WHEN tugas1 > 0 THEN 1 ELSE 0 END + CASE WHEN tugas2 > 0 THEN 1 ELSE 0 END) as total_cell_nilai');
            $this->db->from('tbl_nilai_mapel');
            $this->db->where_in('jadwal_id', $all_jids);
            $this->db->group_by('jadwal_id');
            $stat_rows = $this->db->get()->result();

            foreach ($stat_rows as $sr) {
                $grade_stats[$sr->jadwal_id] = [
                    'total_siswa'      => (int)$sr->total_siswa,
                    'siswa_ada_nilai'  => (int)$sr->siswa_ada_nilai,
                    'total_cell_nilai' => (int)$sr->total_cell_nilai
                ];
            }
        }

        // Susun hasil respons di memori PHP (0 query tambahan, respons instan < 0.2 detik)
        $result = [];
        foreach ($duplikat_groups as $g) {
            $key = $g->rombel_id . '_' . $g->mapel_id;
            $items = isset($sched_by_group[$key]) ? $sched_by_group[$key] : [];
            if (count($items) < 2) continue;

            $jadwal_items = [];
            $max_score_count = -1;
            $recommended_utama_id = null;

            foreach ($items as $item) {
                $stat = isset($grade_stats[$item->id]) ? $grade_stats[$item->id] : [
                    'total_siswa' => 0,
                    'siswa_ada_nilai' => 0,
                    'total_cell_nilai' => 0
                ];

                if ($stat['total_cell_nilai'] > $max_score_count) {
                    $max_score_count = $stat['total_cell_nilai'];
                    $recommended_utama_id = $item->id;
                }

                $jadwal_items[] = [
                    'id'               => (int)$item->id,
                    'hari'             => $item->hari ?: '-',
                    'jam_mulai'        => $item->jam_mulai ? substr($item->jam_mulai, 0, 5) : '',
                    'jam_selesai'      => $item->jam_selesai ? substr($item->jam_selesai, 0, 5) : '',
                    'guru_id'          => $item->guru_id,
                    'nama_guru'        => $item->nama_guru ?: '-',
                    'total_siswa'      => $stat['total_siswa'],
                    'siswa_ada_nilai'  => $stat['siswa_ada_nilai'],
                    'total_cell_nilai' => $stat['total_cell_nilai'],
                    'total_materi'     => 0,
                    'total_kuis'       => 0,
                ];
            }

            if (empty($recommended_utama_id) && !empty($jadwal_items)) {
                $recommended_utama_id = $jadwal_items[0]['id'];
            }

            $result[] = [
                'rombel_id'             => (int)$g->rombel_id,
                'rombel_nama'           => $g->rombel_nama,
                'mapel_id'              => (int)$g->mapel_id,
                'nama_mapel'            => $g->nama_mapel,
                'kode_mapel'            => $g->kode_mapel,
                'total_jadwal'          => count($jadwal_items),
                'recommended_utama_id'  => $recommended_utama_id,
                'jadwal_items'          => $jadwal_items
            ];
        }

        echo json_encode([
            'status' => true,
            'total_duplikat' => count($result),
            'data' => $result
        ]);
    }

    /**
     * API: Eksekusi Merge Jadwal (Single atau All) - ADMIN ONLY
     */
    public function merge_jadwal()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($level, ['administrator', 'admin', 'superadmin']) && !in_array($current_role, ['administrator', 'admin', 'superadmin'])) {
            echo json_encode(['status' => false, 'message' => 'Akses ditolak!']);
            return;
        }

        header('Content-Type: application/json');

        $mode = $this->input->post('mode'); // 'single' atau 'all'

        if ($mode === 'single') {
            $utama_id = intval($this->input->post('utama_id'));
            $dup_id   = intval($this->input->post('dup_id'));

            $res = $this->_execute_merge_jadwal($utama_id, $dup_id);
            echo json_encode($res);
            return;
        } elseif ($mode === 'all') {
            // Dapatkan seluruh grup jadwal duplikat pada tahun ajaran aktif
            $this->db->group_start();
            $this->db->where('status', 'aktif');
            $this->db->or_where('status', 'Aktif');
            $this->db->group_end();
            $tahun_aktif = $this->db->get('tbl_tahunajaran')->row();
            $tahun_id = $tahun_aktif ? $tahun_aktif->tahun_id : null;

            $this->db->select('j.rombel_id, j.mapel_id, COUNT(j.id) as total_jadwal');
            $this->db->from('tbl_jadwal j');
            $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
            if ($tahun_id) {
                $this->db->where('r.tahun_id', $tahun_id);
            }
            $this->db->group_by(['j.rombel_id', 'j.mapel_id']);
            $this->db->having('COUNT(j.id) > 1');
            $groups = $this->db->get()->result();

            $total_merged_groups = 0;
            $total_merged_nilai  = 0;
            $errors = [];

            $cols = $this->db->table_exists('tbl_nilai_mapel') ? $this->db->list_fields('tbl_nilai_mapel') : [];
            $exclude_cols = ['id', 'jadwal_id', 'siswa_nim', 'created_at', 'updated_at'];
            $score_cols = array_diff($cols, $exclude_cols);

            foreach ($groups as $g) {
                $this->db->select('j.id');
                $this->db->from('tbl_jadwal j');
                $this->db->where('j.rombel_id', $g->rombel_id);
                $this->db->where('j.mapel_id', $g->mapel_id);
                $this->db->order_by('j.id', 'ASC');
                $items = $this->db->get()->result();

                if (count($items) < 2) continue;

                // Tentukan jadwal utama: yang memiliki data nilai terisi terbanyak
                $best_id = null;
                $max_score_count = -1;

                foreach ($items as $it) {
                    $nilai_records = $this->db->get_where('tbl_nilai_mapel', ['jadwal_id' => $it->id])->result_array();
                    $cell_count = 0;
                    foreach ($nilai_records as $nr) {
                        foreach ($score_cols as $sc) {
                            if (isset($nr[$sc]) && (float)$nr[$sc] > 0) {
                                $cell_count++;
                            }
                        }
                    }

                    if ($cell_count > $max_score_count) {
                        $max_score_count = $cell_count;
                        $best_id = $it->id;
                    }
                }

                if (!$best_id) {
                    $best_id = $items[0]->id;
                }

                // Merge semua jadwal selain best_id ke best_id
                foreach ($items as $it) {
                    if ($it->id == $best_id) continue;
                    $exec = $this->_execute_merge_jadwal($best_id, $it->id);
                    if ($exec['status']) {
                        $total_merged_nilai += $exec['merged_nilai_count'];
                    } else {
                        $errors[] = "Gagal merge jadwal ID {$it->id}: " . $exec['message'];
                    }
                }
                $total_merged_groups++;
            }

            echo json_encode([
                'status' => true,
                'message' => "Berhasil menggabungkan {$total_merged_groups} mata pelajaran ganda. Sebanyak {$total_merged_nilai} data nilai siswa berhasil disatukan dan diamankan.",
                'total_groups' => $total_merged_groups,
                'total_nilai'  => $total_merged_nilai,
                'errors' => $errors
            ]);
            return;
        }

        echo json_encode(['status' => false, 'message' => 'Mode merge tidak dikenali.']);
    }

    /**
     * Eksekusi penggabungan nilai & data dari jadwal duplikat ke jadwal utama (PRIVATE)
     */
    private function _execute_merge_jadwal($utama_id, $dup_id)
    {
        $utama_id = intval($utama_id);
        $dup_id = intval($dup_id);

        if ($utama_id <= 0 || $dup_id <= 0 || $utama_id === $dup_id) {
            return ['status' => false, 'message' => 'ID Jadwal tidak valid.'];
        }

        $jadwal_utama = $this->db->get_where('tbl_jadwal', ['id' => $utama_id])->row();
        $jadwal_dup   = $this->db->get_where('tbl_jadwal', ['id' => $dup_id])->row();

        if (!$jadwal_utama || !$jadwal_dup) {
            return ['status' => false, 'message' => 'Salah satu data jadwal tidak ditemukan.'];
        }

        if ($jadwal_utama->rombel_id != $jadwal_dup->rombel_id || $jadwal_utama->mapel_id != $jadwal_dup->mapel_id) {
            return ['status' => false, 'message' => 'Jadwal yang digabungkan harus memiliki Kelas dan Mata Pelajaran yang sama.'];
        }

        $this->db->trans_start();

        // 1. Ambil daftar kolom pada tbl_nilai_mapel
        $cols = $this->db->list_fields('tbl_nilai_mapel');
        $exclude_cols = ['id', 'jadwal_id', 'siswa_nim', 'created_at', 'updated_at'];
        $score_cols = array_diff($cols, $exclude_cols);

        // Ambil semua data nilai dari jadwal duplikat
        $dup_nilai_list = $this->db->get_where('tbl_nilai_mapel', ['jadwal_id' => $dup_id])->result_array();
        $merged_nilai_count = 0;

        foreach ($dup_nilai_list as $dn) {
            $nim = $dn['siswa_nim'];

            // Cek apakah siswa ini sudah memiliki record di jadwal utama
            $existing_un = $this->db->get_where('tbl_nilai_mapel', [
                'jadwal_id' => $utama_id,
                'siswa_nim' => $nim
            ])->row_array();

            if (!$existing_un) {
                // Siswa belum punya record di jadwal utama, salin seluruh baris dari jadwal duplikat
                $new_row = $dn;
                unset($new_row['id']);
                $new_row['jadwal_id'] = $utama_id;
                $this->db->insert('tbl_nilai_mapel', $new_row);
                $merged_nilai_count++;
            } else {
                // Siswa sudah punya baris di kedua jadwal: LAKUKAN SMART MERGE!
                $update_data = [];
                $has_change = false;

                foreach ($score_cols as $sc) {
                    $val_utama = isset($existing_un[$sc]) ? (float)$existing_un[$sc] : 0;
                    $val_dup   = isset($dn[$sc]) ? (float)$dn[$sc] : 0;

                    if ($val_utama <= 0 && $val_dup > 0) {
                        $update_data[$sc] = $val_dup;
                        $has_change = true;
                    } elseif ($val_dup > $val_utama) {
                        // Keduanya ada nilai: ambil nilai terbaik / tertinggi
                        $update_data[$sc] = $val_dup;
                        $has_change = true;
                    }
                }

                if ($has_change && !empty($update_data)) {
                    $this->db->where('id', $existing_un['id']);
                    $this->db->update('tbl_nilai_mapel', $update_data);
                    $merged_nilai_count++;
                }
            }
        }

        // Hapus nilai pada jadwal duplikat karena sudah 100% terserap
        $this->db->delete('tbl_nilai_mapel', ['jadwal_id' => $dup_id]);

        // 2. Alihkan materi jika tabel ada
        if ($this->db->table_exists('tbl_materi')) {
            $this->db->where('jadwal_id', $dup_id)->update('tbl_materi', ['jadwal_id' => $utama_id]);
        }

        // 3. Alihkan kuis jika tabel ada
        if ($this->db->table_exists('tbl_kuis')) {
            $this->db->where('jadwal_id', $dup_id)->update('tbl_kuis', ['jadwal_id' => $utama_id]);
        }

        // 4. Alihkan kelompok jika tabel ada
        if ($this->db->table_exists('tbl_kelompok')) {
            $this->db->where('jadwal_id', $dup_id)->update('tbl_kelompok', ['jadwal_id' => $utama_id]);
        }

        // 5. Bersihkan tbl_siswa_jadwal
        if ($this->db->table_exists('tbl_siswa_jadwal')) {
            $this->db->delete('tbl_siswa_jadwal', ['jadwal_id' => $dup_id]);
        }

        // 6. Alihkan absensi_mapel jika kolom jadwal_id ada
        if ($this->db->table_exists('tbl_absensi_mapel') && $this->db->field_exists('jadwal_id', 'tbl_absensi_mapel')) {
            $this->db->where('jadwal_id', $dup_id)->update('tbl_absensi_mapel', ['jadwal_id' => $utama_id]);
        }

        // 7. Jika guru di jadwal utama kosong tetapi di jadwal duplikat ada
        if (empty($jadwal_utama->guru_id) && !empty($jadwal_dup->guru_id)) {
            $this->db->where('id', $utama_id)->update('tbl_jadwal', ['guru_id' => $jadwal_dup->guru_id]);
        }

        // 8. Hapus jadwal duplikat dari tbl_jadwal
        $this->db->delete('tbl_jadwal', ['id' => $dup_id]);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return ['status' => false, 'message' => 'Gagal menggabungkan jadwal karena transaksi database gagal.'];
        }

        log_activity('MERGE_JADWAL', 'Menggabungkan jadwal duplikat ID ' . $dup_id . ' ke ID ' . $utama_id . '. Data dan nilai berhasil disatukan.');

        return [
            'status' => true,
            'message' => 'Jadwal berhasil digabungkan.',
            'merged_nilai_count' => $merged_nilai_count
        ];
    }

    public function generate_siswa($jadwal_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            redirect('home');
            return;
        }

        $result = $this->Jadwal_model->generate_students_from_rombel($jadwal_id);

        if ($result['status']) {
            $msg = 'Sinkronisasi berhasil. ' . $result['added'] . ' Siswa ditambahkan, ' . $result['removed'] . ' Siswa dihapus.';
            $this->session->set_flashdata('success', $msg);
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect('akademik/detail_jadwal/' . $jadwal_id);
    }

    /**
     * Halaman Proses Absensi (ADMIN/GURU)
     */
    public function proses_absen($jadwal_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $jadwal = $this->Jadwal_model->get_jadwal_by_id($jadwal_id);
        if (!$jadwal) {
            redirect('akademik/jadwal');
            return;
        }

        $this->load->helper('semester');
        $this->load->model('Absensi_mapel_model');
        $semester_aktif = get_semester_aktif($this);
        $semester_selected = normalize_semester_name($this->input->get('semester'), $semester_aktif);
        $data['semester_aktif'] = $semester_aktif;
        $data['semester_selected'] = $semester_selected;

        // Data Jadwal Info
        $mapel = $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row();
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $jadwal->rombel_id])->row();
        $guru = $this->db->get_where('tbl_guru', ['guru_id' => $jadwal->guru_id])->row();

        $data['info'] = [
            'id' => $jadwal->id, // Jadwal ID
            'mapel_id' => $jadwal->mapel_id,
            'rombel_id' => $jadwal->rombel_id,
            'mapel' => $mapel ? $mapel->nama_mapel : '-',
            'rombel' => $rombel ? $rombel->rombel_nama : '-',
            'guru' => $guru ? $guru->guru_namalengkap : '-',
            'hari' => $jadwal->hari,
            'jam' => $jadwal->jam_mulai . ' - ' . $jadwal->jam_selesai,
            'topik_rekap' => isset($jadwal->topik_rekap) ? $jadwal->topik_rekap : '',
            'tanggal' => date('Y-m-d'), // Default today
            'semester' => $semester_selected
        ];

        // Logic for Meeting Number Selection
        $pertemuan_req = $this->input->get('p'); // Get from URL ?p=1

        if ($pertemuan_req) {
            // Specific Meeting Requested
            $meeting_info = $this->Absensi_mapel_model->get_meeting_info_by_number($jadwal->mapel_id, $jadwal->rombel_id, $pertemuan_req, $semester_selected);

            $data['info']['next_meeting'] = $pertemuan_req;
            $data['info']['materi_today'] = $meeting_info ? $meeting_info->materi : '';
            $data['info']['tanggal'] = $meeting_info ? $meeting_info->tanggal : date('Y-m-d');

            // Fetch students with status for THIS meeting
            $data['students'] = $this->Absensi_mapel_model->get_siswa_with_absensi_by_meeting($jadwal->rombel_id, $jadwal->mapel_id, $pertemuan_req, $semester_selected);

        } else {
            // Default: Auto-detect next meeting
            $today_info = $this->Absensi_mapel_model->get_meeting_info_by_date($jadwal->mapel_id, $jadwal->rombel_id, date('Y-m-d'), $semester_selected);

            if ($today_info) {
                // Edit Mode (Today already has entry)
                $data['info']['next_meeting'] = $today_info->pertemuan_ke;
                $data['info']['materi_today'] = $today_info->materi;
                $data['students'] = $this->Absensi_mapel_model->get_siswa_with_absensi_by_meeting($jadwal->rombel_id, $jadwal->mapel_id, $today_info->pertemuan_ke, $semester_selected);
            } else {
                // New Entry
                $last_meeting = $this->Absensi_mapel_model->get_last_meeting_number($jadwal->mapel_id, $jadwal->rombel_id, $semester_selected);
                $new_meeting = ($last_meeting) ? $last_meeting + 1 : 1;

                $data['info']['next_meeting'] = $new_meeting;
                $data['info']['materi_today'] = '';
                // Use generic fetch with date (which will yield empty status for today) OR by meeting (which is empty)
                $data['students'] = $this->Absensi_mapel_model->get_siswa_with_absensi_by_meeting($jadwal->rombel_id, $jadwal->mapel_id, $new_meeting, $semester_selected);
            }
        }

        // Fetch appearance violations for "Kelengkapan" check
        $this->db->group_start()
            ->like('pelanggaran_nama', 'seragam')
            ->or_like('pelanggaran_nama', 'baju')
            ->or_like('pelanggaran_nama', 'sepatu')
            ->or_like('pelanggaran_nama', 'atribut')
            ->or_like('pelanggaran_nama', 'lengkap')
            ->or_like('pelanggaran_nama', 'dasi')
            ->or_like('pelanggaran_nama', 'topi')
            ->or_like('pelanggaran_nama', 'rambut')
            ->or_like('pelanggaran_nama', 'make up')
            ->or_like('pelanggaran_nama', 'kalung')
            ->or_like('pelanggaran_nama', 'gelang')
            ->or_like('pelanggaran_nama', 'cincin')
            ->group_end();
        $this->db->order_by('pelanggaran_nama', 'ASC');
        $data['list_pelanggaran'] = $this->db->get('tbl_pelanggaran')->result();

        // Fetch recorded students for completeness today
        $tanggal_absen = isset($data['info']['tanggal']) ? $data['info']['tanggal'] : date('Y-m-d');
        
        $this->db->select('nim');
        $this->db->where('pelanggaran_tgl', $tanggal_absen);
        $this->db->where('keterangan', 'Dilaporkan dari Pengecekan Kelengkapan KBM');
        $recorded = $this->db->get('tbl_pelanggaran_siswa')->result_array();
        
        $data['recorded_kelengkapan'] = array_column($recorded, 'nim');

        $this->load->view('head', $data);
        $this->load->view('akademik/proses_absen', $data);
        $this->load->view('footer', $data);
    }

    public function simpan_proses_absen()
    {
        $jadwal_id = $this->input->post('jadwal_id');
        $mapel_id = $this->input->post('mapel_id');
        $rombel_id = $this->input->post('rombel_id');
        $tanggal = $this->input->post('tanggal');
        $pertemuan_ke = $this->input->post('pertemuan_ke');
        $materi = $this->input->post('materi');

        $status_data = $this->input->post('status'); // Array [nim => status]
        $keterangan_data = $this->input->post('keterangan'); // Array [nim => keterangan]

        if (!$jadwal_id || empty($status_data)) {
            $this->session->set_flashdata('error', 'Data tidak lengkap');
            redirect('akademik/proses_absen/' . $jadwal_id);
            return;
        }

        $this->load->helper('semester');
        $this->load->model('Absensi_mapel_model');
        $semester = normalize_semester_name($this->input->post('semester'), get_semester_aktif($this));

        $batch_data = [];
        foreach ($status_data as $nim => $status) {
            $batch_data[] = [
                'mapel_id' => $mapel_id,
                'rombel_id' => $rombel_id,
                'semester' => $semester,
                'siswa_nim' => $nim,
                'tanggal' => $tanggal,
                'status' => $status,
                'keterangan' => isset($keterangan_data[$nim]) ? $keterangan_data[$nim] : '',
                'pertemuan_ke' => $pertemuan_ke,
                'materi' => $materi,
                'guru_id' => $this->session->userdata('user_id'), // Log who took attendance
            ];
        }

        $this->Absensi_mapel_model->simpan_absensi($batch_data, $semester);

        // Otomatis tandai guru hadir (status: masuk) di Monitoring KBM
        $this->load->model('Kbm_model');
        $this->Kbm_model->sync_single_jadwal($jadwal_id, $tanggal);

        $this->session->set_flashdata('success', 'Absensi Semester ' . $semester . ' berhasil disimpan');
        redirect('akademik/rekap_absen/' . $jadwal_id . '?semester=' . urlencode($semester));
    }

    public function ajax_simpan_pelanggaran_absen()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $nim = $this->input->post('nim');
        $pelanggaran_ids = $this->input->post('pelanggaran_ids'); // array
        $tanggal = $this->input->post('tanggal');

        if (empty($nim) || empty($pelanggaran_ids)) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
            return;
        }

        $this->load->model('Pelanggaran_model');
        
        $guru_nip = $this->session->userdata('username');
        if (empty($guru_nip)) {
            $guru_nip = $this->session->userdata('user_id'); // fallback
        }
        if (empty($guru_nip)) {
            $guru_nip = 'SYSTEM';
        }

        foreach ($pelanggaran_ids as $pid) {
            // Cek apakah sudah diinput di hari yang sama
            $exists = $this->db->where('nim', $nim)
                               ->where('pelanggaran_id', $pid)
                               ->where('pelanggaran_tgl', $tanggal)
                               ->count_all_results('tbl_pelanggaran_siswa');
            if ($exists > 0) continue;

            $type = $this->db->where('pelanggaran_id', $pid)->get('tbl_pelanggaran')->row();
            if (!$type) continue;
            
            $repetition = $this->Pelanggaran_model->count_violation_repetition($nim, $pid);
            $next_repetition = $repetition + 1;

            if ($next_repetition == 1) {
                $final_point = $type->point_1;
            } elseif ($next_repetition == 2) {
                $final_point = $type->point_2;
            } else {
                $final_point = $type->point_3;
            }

            $data = [
                'nim' => $nim,
                'pelanggaran_id' => $pid,
                'pelanggaran_tgl' => $tanggal,
                'pelanggaran_point' => $final_point,
                'keterangan' => 'Dilaporkan dari Pengecekan Kelengkapan KBM',
                'guru_nip' => $guru_nip,
                'update_data' => date('Y-m-d H:i:s')
            ];
            $this->Pelanggaran_model->insert_pelanggaran_siswa($data);
        }

        echo json_encode(['status' => 'success', 'message' => 'Berhasil dicatat']);
    }

    /**
     * Halaman Rekap Absensi (Matrix View)
     */
    public function rekap_absen($jadwal_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $jadwal = $this->Jadwal_model->get_jadwal_by_id($jadwal_id);
        if (!$jadwal) {
            redirect('akademik/jadwal');
            return;
        }

        $this->load->helper('semester');
        $this->load->model('Absensi_mapel_model');
        $semester_aktif = get_semester_aktif($this);
        $semester_selected = normalize_semester_name($this->input->get('semester'), $semester_aktif);
        $data['semester_aktif'] = $semester_aktif;
        $data['semester_selected'] = $semester_selected;

        // Data Jadwal Info
        $mapel = $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row();
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $jadwal->rombel_id])->row();
        $guru = $this->db->get_where('tbl_guru', ['guru_id' => $jadwal->guru_id])->row();

        // Get all dates where attendance was taken for this class/subject & semester
        $dates = $this->Absensi_mapel_model->get_attendance_dates($jadwal->mapel_id, $jadwal->rombel_id, $semester_selected);

        $data['info'] = [
            'id' => $jadwal->id, // Jadwal ID
            'mapel_id' => $jadwal->mapel_id,
            'rombel_id' => $jadwal->rombel_id,
            'mapel' => $mapel ? $mapel->nama_mapel : '-',
            'rombel' => $rombel ? $rombel->rombel_nama : '-',
            'guru' => $guru ? $guru->guru_namalengkap : '-',
            'hari' => $jadwal->hari,
            'jam' => $jadwal->jam_mulai . ' - ' . $jadwal->jam_selesai,
            'topik_rekap' => isset($jadwal->topik_rekap) ? $jadwal->topik_rekap : '',
            'semester' => $semester_selected
        ];

        $data['dates'] = $dates; // Array of date strings (YYYY-MM-DD)
        $data['rekap'] = $this->Absensi_mapel_model->get_rekap_absensi($jadwal->id, $jadwal->rombel_id, $jadwal->mapel_id, $semester_selected);

        $this->load->view('head', $data);
        $this->load->view('akademik/rekap_absen', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Dashboard Akademik (ADMIN/GURU ONLY)
     */
    public function index()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        
        if ($level != 'administrator' && $level != 'guru' && $level != 'admin') {
            redirect('home'); // Redirect to home if not authorized
            return;
        }

        $guru_id = $this->session->userdata('guru_id');
        
        $is_admin_view = ($current_role == 'administrator' || $current_role == 'admin');

        $selected_kelas = $this->input->get('kelas', TRUE);
        $selected_kelas = ctype_digit((string) $selected_kelas) ? $selected_kelas : null;

        $this->db->distinct();
        $this->db->select('r.rombel_id, r.rombel_nama, r.no_urut');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id');
        $this->db->where('ta.status', 'aktif');
        if (!$is_admin_view && $guru_id) {
            $this->db->where('j.guru_id', $guru_id);
        }
        $this->db->order_by('r.no_urut', 'ASC');
        $kelas_options = $this->db->get()->result();
        usort($kelas_options, function($a, $b) {
            return strnatcasecmp($a->rombel_nama, $b->rombel_nama);
        });

        $data = array(
            'mapel_count' => count($this->Mapel_model->get_all_mapel()),
            'jadwal' => $this->Jadwal_model->get_all_jadwal((!$is_admin_view && isset($guru_id)) ? $guru_id : null, $selected_kelas),
            'level' => $current_role, // Pass current_role to view instead of base level
            'kelas_options' => $kelas_options,
            'selected_kelas' => $selected_kelas
        );

        // User Stats (Self for Guru, Global for Admin)
        $stats_query_id = (!$is_admin_view && $guru_id) ? $guru_id : null;

        $this->db->select('COUNT(DISTINCT CONCAT(am.mapel_id, "-", am.rombel_id)) as filled_absensi');
        $this->db->from('tbl_absensi_mapel am');
        $this->db->join('tbl_jadwal j', 'am.mapel_id = j.mapel_id AND am.rombel_id = j.rombel_id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id');
        $this->db->where('ta.status', 'aktif');
        if ($stats_query_id) {
            $this->db->where('j.guru_id', $stats_query_id);
        }
        $filled_absensi = $this->db->get()->row()->filled_absensi;

        $this->db->select('COUNT(DISTINCT nm.jadwal_id) as filled_nilai');
        $this->db->from('tbl_nilai_mapel nm');
        $this->db->join('tbl_jadwal j', 'nm.jadwal_id = j.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id');
        $this->db->where('ta.status', 'aktif');
        if ($stats_query_id) {
            $this->db->where('j.guru_id', $stats_query_id);
        }
        $filled_nilai = $this->db->get()->row()->filled_nilai;

        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id');
        $this->db->where('ta.status', 'aktif');
        if ($stats_query_id) {
            $this->db->where('j.guru_id', $stats_query_id);
        }
        $total_jadwal_count = $this->db->count_all_results();

        $data['user_stats'] = [
            'absensi_filled_count' => $filled_absensi,
            'nilai_filled_count' => $filled_nilai,
            'total_jadwal' => $total_jadwal_count,
            'absensi_percent' => $total_jadwal_count > 0 ? round(($filled_absensi / $total_jadwal_count) * 100) : 0,
            'nilai_percent' => $total_jadwal_count > 0 ? round(($filled_nilai / $total_jadwal_count) * 100) : 0,
        ];

        $this->load->model('LiveKuis_model');
        $this->load->model('Nilai_mapel_model');
        $data['active_live_sessions'] = [];
        $data['active_regular_quizzes'] = [];
        $data['ssp_summary'] = [];
        
        if (!$is_admin_view && $guru_id) {
            $data['active_live_sessions'] = $this->LiveKuis_model->get_active_sessions_by_guru($guru_id);
            $data['active_regular_quizzes'] = $this->Kuis_model->get_active_regular_quizzes_by_guru($guru_id);
            $data['ssp_summary'] = $this->Nilai_mapel_model->get_ssp_summary_by_guru($guru_id);
        }

        if ($is_admin_view) {
            $data['active_live_sessions'] = $this->LiveKuis_model->get_all_active_sessions();
            $data['active_regular_quizzes'] = $this->Kuis_model->get_all_active_regular_quizzes();
        }

        // Hitung total siswa sedang kuis & mapel sedang kuis
        $total_siswa_kuis = 0;
        $mapel_kuis_ids = [];

        if (!empty($data['active_regular_quizzes'])) {
            foreach ($data['active_regular_quizzes'] as $q) {
                $total_siswa_kuis += (int)$q->total_peserta_aktif;
                if (!empty($q->mapel_id)) $mapel_kuis_ids[] = $q->mapel_id;
            }
        }

        if (!empty($data['active_live_sessions'])) {
            foreach ($data['active_live_sessions'] as $ls) {
                $total_siswa_kuis += (int)$ls->total_participants;
                if (!empty($ls->mapel_id)) $mapel_kuis_ids[] = $ls->mapel_id;
            }
        }

        $data['total_siswa_kuis'] = $total_siswa_kuis;
        $data['total_mapel_kuis'] = count(array_unique($mapel_kuis_ids));

        if ($level == 'administrator') {
            // Teacher performance list for Admin
            $this->db->select('g.guru_id, g.guru_namalengkap, 
                (SELECT COUNT(*) FROM tbl_jadwal j WHERE j.guru_id = g.guru_id) as total_jadwal,
                (SELECT COUNT(DISTINCT CONCAT(am.mapel_id, "-", am.rombel_id)) FROM tbl_absensi_mapel am JOIN tbl_jadwal j2 ON am.mapel_id = j2.mapel_id AND am.rombel_id = j2.rombel_id WHERE j2.guru_id = g.guru_id) as absensi_done,
                (SELECT COUNT(DISTINCT nm.jadwal_id) FROM tbl_nilai_mapel nm JOIN tbl_jadwal j3 ON nm.jadwal_id = j3.id WHERE j3.guru_id = g.guru_id) as nilai_done');
            $this->db->from('tbl_guru g');
            $this->db->where('g.guru_id !=', 0);
            $this->db->order_by('g.guru_namalengkap', 'ASC');
            $data['teacher_stats'] = $this->db->get()->result();
        }

        $this->load->view('head', $data);
        $this->load->view('akademik/index', $data); // New dashboard view
        $this->load->view('footer', $data);
    }

    /**
     * Halaman Absensi Per Mapel (PUBLIC)
     */
    public function absensi_mapel()
    {
        // Fetch all mapel
        $mapel = $this->Mapel_model->get_all_mapel();

        // Fetch all rombel directly (simple query)
        $rombel = $this->db->get('tbl_rombel')->result();

        $data = array(
            'mapel' => $mapel,
            'rombel' => $rombel,
            'tanggal' => date('Y-m-d'),
            'is_public' => true
        );

        $this->load->view('absensi_mapel', $data);
    }

    /**
     * Manage Mata Pelajaran (ADMIN ONLY)
     */
    public function mapel()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        $data['mapel'] = $this->Mapel_model->get_all_mapel();

        $this->load->view('head', $data);
        $this->load->view('akademik/mapel', $data); // View for CRUD Mapel
        $this->load->view('footer', $data);
    }

    /**
     * Add/Edit Mapel Action
     */
    public function simpan_mapel()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $id = $this->input->post('id');
        $nama_mapel = $this->input->post('nama_mapel');
        $kode_mapel = $this->input->post('kode_mapel');
        $no_urut = $this->input->post('no_urut');
        $jp = $this->input->post('jp');
        $is_raport = $this->input->post('is_raport') !== null ? intval($this->input->post('is_raport')) : 1;
        $kelompok = $this->input->post('kelompok') ?: 'Wajib';

        if (empty($nama_mapel)) {
            $this->session->set_flashdata('error', 'Nama Mata Pelajaran wajib diisi');
            redirect('akademik/mapel');
            return;
        }

        $data = [
            'nama_mapel' => $nama_mapel,
            'kode_mapel' => $kode_mapel,
            'no_urut'    => intval($no_urut),
            'jp'         => intval($jp),
            'is_raport'  => $is_raport,
            'kelompok'   => $kelompok
        ];

        if (!empty($id)) {
            $this->db->where('id', $id);
            $this->db->update('tbl_mapel', $data);
            $this->session->set_flashdata('success', 'Mata Pelajaran berhasil diperbarui');
        } else {
            $this->db->insert('tbl_mapel', $data);
            $this->session->set_flashdata('success', 'Mata Pelajaran berhasil ditambahkan');
        }

        redirect('akademik/mapel');
    }

    /**
     * AJAX Toggle status Masuk Raport (is_raport)
     */
    public function toggle_mapel_raport($id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $mapel = $this->db->get_where('tbl_mapel', ['id' => $id])->row();
        if (!$mapel) {
            echo json_encode(['success' => false, 'message' => 'Mapel tidak ditemukan']);
            return;
        }

        $new_status = ($mapel->is_raport == 1) ? 0 : 1;
        $this->db->where('id', $id)->update('tbl_mapel', ['is_raport' => $new_status]);

        echo json_encode([
            'success'   => true,
            'is_raport' => $new_status,
            'label'     => $new_status == 1 ? 'Masuk Rapor' : 'Bukan Mapel Rapor',
            'message'   => 'Status mata pelajaran "' . $mapel->nama_mapel . '" berhasil diubah menjadi: ' . ($new_status == 1 ? 'Masuk Rapor' : 'Bukan Mapel Rapor')
        ]);
    }

    /**
     * Delete Mapel Action
     */
    public function delete_mapel($id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        if ($this->db->delete('tbl_mapel', ['id' => $id])) {
            $this->session->set_flashdata('success', 'Mata Pelajaran berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus Mata Pelajaran');
        }

        redirect('akademik/mapel');
    }
    // AJAX - Get Siswa & Absensi Status (PUBLIC)
    public function get_siswa_absen()
    {
        $rombel_id = $this->input->post('rombel_id');
        $mapel_id = $this->input->post('mapel_id');

        if (!$rombel_id || !$mapel_id) {
            echo json_encode(['success' => false, 'message' => 'Parameter tidak lengkap']);
            return;
        }

        $this->load->model('Absensi_mapel_model');
        $tanggal = date('Y-m-d');

        $data = $this->Absensi_mapel_model->get_siswa_with_absensi($rombel_id, $mapel_id, $tanggal);

        echo json_encode(['success' => true, 'data' => $data]);
    }

    // AJAX - Simpan Absensi (PUBLIC)
    public function simpan_absen_mapel()
    {
        $rombel_id = $this->input->post('rombel_id');
        $mapel_id = $this->input->post('mapel_id');
        $status_data = $this->input->post('status'); // Array [nim => status]
        $keterangan_data = $this->input->post('keterangan'); // Array [nim => keterangan]

        if (!$rombel_id || !$mapel_id || empty($status_data)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
            return;
        }

        $tanggal = date('Y-m-d');
        $this->load->model('Absensi_mapel_model');

        $batch_data = [];
        foreach ($status_data as $nim => $status) {
            $batch_data[] = [
                'mapel_id' => $mapel_id,
                'rombel_id' => $rombel_id,
                'siswa_nim' => $nim,
                'tanggal' => $tanggal,
                'status' => $status,
                'keterangan' => isset($keterangan_data[$nim]) ? $keterangan_data[$nim] : '',
                'guru_id' => 0, // Public kiosk has no logged in teacher
                'jam_ke' => '-', // Default if not specified
            ];
        }

        $result = $this->Absensi_mapel_model->simpan_absensi($batch_data);

        echo json_encode(['success' => ($result !== false)]);
    }

    public function ajax_detail_kedisiplinan()
    {
        $nim = $this->input->post('nim');
        if (!$nim) {
            echo json_encode(['status' => false]);
            return;
        }

        $this->load->model('Pelanggaran_model');
        $pelanggaran = $this->Pelanggaran_model->get_pelanggaran_siswa($nim)->result_array();
        $prestasi = $this->Pelanggaran_model->get_reward_siswa($nim)->result_array();

        echo json_encode([
            'status' => true,
            'pelanggaran' => $pelanggaran,
            'prestasi' => $prestasi
        ]);
    }

    public function rekap_nilai($jadwal_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $jadwal = $this->Jadwal_model->get_jadwal_by_id($jadwal_id);
        if (!$jadwal) {
            redirect('akademik/jadwal');
            return;
        }

        $this->load->model('Nilai_mapel_model');

        $mapel = $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row();
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $jadwal->rombel_id])->row();
        $guru = $this->db->get_where('tbl_guru', ['guru_id' => $jadwal->guru_id])->row();

        $data['info'] = [
            'id' => $jadwal->id,
            'mapel' => $mapel ? $mapel->nama_mapel : '-',
            'rombel' => $rombel ? $rombel->rombel_nama : '-',
            'guru' => $guru ? $guru->guru_namalengkap : '-',
            'hari' => $jadwal->hari,
            'jam' => $jadwal->jam_mulai . ' - ' . $jadwal->jam_selesai,
            'topik_rekap' => isset($jadwal->topik_rekap) ? $jadwal->topik_rekap : '',
        ];

        // Pass jadwal object untuk akses bobot
        $data['jadwal'] = $jadwal;
        $data['kkm'] = isset($jadwal->kkm) && (int) $jadwal->kkm >= 0 ? (int) $jadwal->kkm : 75;

        $this->load->helper('semester');
        $semester_aktif = get_semester_aktif($this);
        $semester_selected = normalize_semester_name($this->input->get('semester'), $semester_aktif);
        $data['semester_aktif'] = $semester_aktif;
        $data['semester_selected'] = $semester_selected;

        $data['siswa'] = $this->Nilai_mapel_model->get_siswa_with_nilai($jadwal_id, $jadwal->rombel_id, $semester_selected);
        $this->load->model('Absensi_mapel_model');
        $rekap_kehadiran = $this->Absensi_mapel_model->get_rekap_kehadiran($jadwal->mapel_id, $jadwal->rombel_id, $semester_selected);
        foreach ($data['siswa'] as &$siswa) {
            $jumlah_hadir = $rekap_kehadiran['total_hadir'][$siswa['nim']] ?? 0;
            $siswa['kehadiran_persen'] = $rekap_kehadiran['total_pertemuan'] > 0
                ? round(($jumlah_hadir / $rekap_kehadiran['total_pertemuan']) * 100, 1)
                : null;
            $siswa['kehadiran_hadir'] = $jumlah_hadir;
            $siswa['kehadiran_total'] = $rekap_kehadiran['total_pertemuan'];
        }
        unset($siswa);

        $this->load->model('Raport_model');
        $semester_sebelumnya = $this->Raport_model->get_previous_semester_context();
        $data['semester_sebelumnya_label'] = $semester_sebelumnya['label'] ?? null;
        $nims = array_column($data['siswa'], 'nim');
        $semester_lama_legacy = $this->Raport_model->get_legacy_previous_semester_number(
            $rombel->rombel_nama ?? '',
            $semester_sebelumnya
        );
        $kelas_nama = strtoupper((string) ($rombel->rombel_nama ?? ''));
        $data['show_ranking_paralel'] = strpos($kelas_nama, 'XII') === 0;
        $ranking_paralel = ['ranks' => [], 'averages' => [], 'eligible_count' => 0];
        if ($data['show_ranking_paralel'] && $semester_sebelumnya) {
            $ranking_paralel = $this->Raport_model->get_previous_semester_parallel_rankings(
                $rombel->rombel_id,
                $semester_sebelumnya,
                $semester_lama_legacy
            );
        }
        $data['ranking_paralel_eligible_count'] = $ranking_paralel['eligible_count'];
        $nilai_sebelumnya = $semester_sebelumnya
            ? $this->Raport_model->get_arsip_nilai_sebelumnya(
                $nims,
                $jadwal->mapel_id,
                $semester_sebelumnya,
                $mapel->kode_mapel ?? null,
                $semester_lama_legacy
            )
            : [];
        foreach ($data['siswa'] as &$siswa) {
            $siswa['nilai_semester_sebelumnya'] = $nilai_sebelumnya[$siswa['nim']] ?? null;
            $siswa['ranking_paralel'] = $ranking_paralel['ranks'][$siswa['nim']] ?? null;
            $siswa['rerata_semester_sebelumnya_paralel'] = $ranking_paralel['averages'][$siswa['nim']] ?? null;
        }
        unset($siswa);

        $this->load->view('head', $data);
        $this->load->view('akademik/rekap_nilai', $data);
        $this->load->view('footer', $data);
    }

    public function rekap_kuis($jadwal_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $only_active = ($this->input->get('status') === 'aktif');
        $data = $this->_build_rekap_laporan_data($jadwal_id, 'kuis', $only_active);
        if (!$data) {
            redirect('akademik/jadwal');
            return;
        }

        $this->load->view('head', $data);
        $this->load->view('akademik/rekap_tugas', $data);
        $this->load->view('footer', $data);
    }

    public function rekap_tugas($jadwal_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $only_active = ($this->input->get('status') === 'aktif');
        $data = $this->_build_rekap_laporan_data($jadwal_id, 'materi', $only_active);
        if (!$data) {
            redirect('akademik/jadwal');
            return;
        }

        $this->load->view('head', $data);
        $this->load->view('akademik/rekap_tugas', $data);
        $this->load->view('footer', $data);
    }

    /** Menyiapkan matriks ketuntasan yang dipakai halaman rekap tugas dan kuis. */
    private function _build_rekap_laporan_data($jadwal_id, $mode, $only_active = false)
    {
        $jadwal = $this->Jadwal_model->get_jadwal_by_id((int) $jadwal_id);
        if (!$jadwal) return false;

        $is_kuis = $mode === 'kuis';
        if ($is_kuis) {
            $materi = $this->Kuis_model->get_kuis_by_jadwal((int) $jadwal_id);
            // Kuis yang dinonaktifkan dari tagihan tetap bisa dikerjakan dan dilihat hasilnya,
            // tetapi tidak dihitung sebagai kewajiban pada rekap wali kelas.
            $materi = array_values(array_filter($materi, function ($item) {
                return !isset($item->lapor_walikelas) || (int) $item->lapor_walikelas === 1;
            }));
            if ($only_active) {
                $now = time();
                $materi = array_values(array_filter($materi, function ($item) use ($now) {
                    return empty($item->waktu_mulai) || strtotime($item->waktu_mulai) <= $now;
                }));
            }
        } else {
            $materi = $this->Materi_model->get_materi_by_jadwal((int) $jadwal_id, $only_active ? 1 : null);
        }
        foreach ($materi as $index => $item) {
            $item->kode_singkat = ($is_kuis ? 'K' : 'T') . ($index + 1);
        }

        $siswa = $this->db->select('nim, nama')
            ->where(['rombel_id' => $jadwal->rombel_id, 'status' => '1'])
            ->order_by('nama', 'ASC')->get('tbl_siswa')->result();
        $mapel = $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row();
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $jadwal->rombel_id])->row();
        $guru = $this->db->get_where('tbl_guru', ['guru_id' => $jadwal->guru_id])->row();
        $wali = $rombel ? $this->db->get_where('tbl_guru', ['guru_id' => $rombel->walikelas_id])->row() : null;

        $data = [
            'jadwal' => $jadwal,
            'mode' => $mode,
            'only_active' => (bool) $only_active,
            'materi' => $materi,
            'tanggal' => date('d F Y'),
            'info' => [
                'mapel' => $mapel ? $mapel->nama_mapel : '-',
                'rombel' => $rombel ? $rombel->rombel_nama : '-',
                'walikelas' => $wali ? $wali->guru_namalengkap : '-',
                'walikelas_nip' => $wali ? ($wali->guru_nip ?? '-') : '-',
                'guru' => $guru ? $guru->guru_namalengkap : '-',
                'guru_nip' => $guru ? ($guru->guru_nip ?? '-') : '-',
            ],
        ];

        $rekap = [];
        foreach ($siswa as $student) {
            $rekap[$student->nim] = [
                'nim' => $student->nim, 'nama' => $student->nama, 'cells' => [],
                'sudah' => 0, 'belum' => 0, 'persen' => 0,
                'belum_list' => [], 'belum_codes' => [],
            ];
        }
        $materi_stats = [];
        foreach ($materi as $item) {
            $materi_stats[$item->id] = ['sudah' => 0, 'belum' => count($siswa)];
            $rows = $is_kuis
                ? $this->db->select('h.siswa_nim, h.status, h.id')->from('tbl_kuis_hasil h')
                    ->join('tbl_siswa s', 's.nim = h.siswa_nim')
                    ->where(['h.kuis_id' => $item->id, 's.rombel_id' => $jadwal->rombel_id])
                    ->order_by('h.id', 'DESC')->get()->result()
                : $this->db->select('siswa_nim, id')->get_where('tbl_materi_respon', ['materi_id' => $item->id])->result();

            $student_status = [];
            foreach ($rows as $row) {
                if (!isset($rekap[$row->siswa_nim]) || isset($student_status[$row->siswa_nim])) continue;
                $student_status[$row->siswa_nim] = $is_kuis ? strtolower((string) $row->status) : 'selesai';
            }
            foreach ($rekap as $nim => &$student_row) {
                $status = $student_status[$nim] ?? null;
                $done = $is_kuis
                    ? in_array($status, ['selesai', 'complete', 'completed'], true)
                    : $status === 'selesai';
                $state = $done ? 'done' : (in_array($status, ['proses', 'diskualifikasi'], true) ? $status : 'miss');
                $student_row['cells'][$item->id] = ['sudah' => $done, 'state' => $state];
                if ($done) {
                    $student_row['sudah']++;
                    $materi_stats[$item->id]['sudah']++;
                    $materi_stats[$item->id]['belum']--;
                } else {
                    $student_row['belum']++;
                    $student_row['belum_list'][] = $item->judul;
                    $student_row['belum_codes'][] = $item->kode_singkat;
                }
            }
            unset($student_row);
        }
        $total_materi = count($materi);
        foreach ($rekap as &$student_row) {
            $student_row['persen'] = $total_materi ? (int) round($student_row['sudah'] * 100 / $total_materi) : 0;
        }
        unset($student_row);
        $data['rekap_siswa'] = array_values($rekap);
        $data['materi_stats'] = $materi_stats;
        $data['summary'] = [
            'total_siswa' => count($siswa),
            'total_materi' => $total_materi,
            'siswa_tuntas' => count(array_filter($rekap, function ($row) { return $row['belum'] === 0; })),
            'siswa_belum' => count(array_filter($rekap, function ($row) { return $row['belum'] > 0; })),
            'siswa_kosong' => count(array_filter($rekap, function ($row) { return $row['sudah'] === 0; })),
        ];
        return $data;
    }

    public function simpan_nilai()
    {
        $jadwal_id = $this->input->post('jadwal_id');
        $nilai_data = $this->input->post('nilai'); // Array [nim][type]
        $topik_rekap = $this->input->post('topik_rekap');
        if ($topik_rekap !== null) {
            $this->db->where('id', $jadwal_id);
            $this->db->update('tbl_jadwal', ['topik_rekap' => trim($topik_rekap)]);
        }

        if (!$jadwal_id || empty($nilai_data)) {
            redirect('akademik/jadwal');
            return;
        }

        $batch = [];
        foreach ($nilai_data as $nim => $scores) {
            $batch[] = [
                'jadwal_id' => $jadwal_id,
                'siswa_nim' => $nim,
                'uh1' => isset($scores['uh1']) ? $scores['uh1'] : 0,
                'uh2' => isset($scores['uh2']) ? $scores['uh2'] : 0,
                'tugas1' => isset($scores['tugas1']) ? $scores['tugas1'] : 0,
                'tugas2' => isset($scores['tugas2']) ? $scores['tugas2'] : 0,
                'tugas3' => isset($scores['tugas3']) ? $scores['tugas3'] : 0,
                'tugas4' => isset($scores['tugas4']) ? $scores['tugas4'] : 0,
                'tugas5' => isset($scores['tugas5']) ? $scores['tugas5'] : 0,
                'tugas6' => isset($scores['tugas6']) ? $scores['tugas6'] : 0,
                'tugas7' => isset($scores['tugas7']) ? $scores['tugas7'] : 0,
                'tugas8' => isset($scores['tugas8']) ? $scores['tugas8'] : 0,
                'tugas9' => isset($scores['tugas9']) ? $scores['tugas9'] : 0,
                'tugas10' => isset($scores['tugas10']) ? $scores['tugas10'] : 0,
                'tugas11' => isset($scores['tugas11']) ? $scores['tugas11'] : 0,
                'tugas12' => isset($scores['tugas12']) ? $scores['tugas12'] : 0,
                'tugas13' => isset($scores['tugas13']) ? $scores['tugas13'] : 0,
                'tugas14' => isset($scores['tugas14']) ? $scores['tugas14'] : 0,
                'tugas15' => isset($scores['tugas15']) ? $scores['tugas15'] : 0,
                'uts' => isset($scores['uts']) ? $scores['uts'] : 0,
                'uas' => isset($scores['uas']) ? $scores['uas'] : 0,
                'sikap' => isset($scores['sikap']) ? $scores['sikap'] : 0,
            ];
        }

        $this->load->helper('semester');
        $semester = normalize_semester_name($this->input->post('semester'), get_semester_aktif($this));

        $this->load->model('Nilai_mapel_model');
        $this->Nilai_mapel_model->simpan_nilai($batch, $semester);

        $this->session->set_flashdata('success', 'Nilai Semester ' . $semester . ' berhasil disimpan');
        redirect('akademik/rekap_nilai/' . $jadwal_id . '?semester=' . urlencode($semester));
    }

    public function print_hasil_nilai($jadwal_id)
    {
        $jadwal_id = intval($jadwal_id);
        $this->load->helper('semester');
        $semester = normalize_semester_name($this->input->get('semester'), get_semester_aktif($this));

        // Fetch Schedule Info
        $this->db->select('j.*, m.nama_mapel as mapel, r.rombel_nama as rombel, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id');
        $this->db->where('j.id', $jadwal_id);
        $info = $this->db->get()->row_array();

        if (!$info) {
            show_404();
        }
        $info['semester'] = $semester;

        // Fetch Students with Grades
        $this->load->model('Nilai_mapel_model');
        $siswa = $this->Nilai_mapel_model->get_siswa_with_nilai($jadwal_id, $info['rombel_id'], $semester);

        $data = [
            'info' => $info,
            'siswa' => $siswa,
            'semester' => $semester
        ];

        $this->load->view('akademik/print_hasil_nilai', $data);
    }

    public function export_excel_nilai($jadwal_id)
    {
        $jadwal_id = intval($jadwal_id);
        $this->load->helper('semester');
        $semester = normalize_semester_name($this->input->get('semester'), get_semester_aktif($this));
        $this->db->select('j.*, m.nama_mapel as mapel, r.rombel_nama as rombel, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id');
        $this->db->where('j.id', $jadwal_id);
        $info = $this->db->get()->row_array();

        if (!$info) {
            show_404();
        }
        $info['semester'] = $semester;

        $this->load->model('Nilai_mapel_model');
        $data['siswa'] = $this->Nilai_mapel_model->get_siswa_with_nilai($jadwal_id, $info['rombel_id'], $semester);
        $data['info'] = $info;
        $data['semester'] = $semester;

        $filename = "Rekap_Nilai_" . $semester . "_" . str_replace(' ', '_', $info['mapel']) . "_" . str_replace(' ', '_', $info['rombel']) . ".xls";

        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=$filename");
        header("Pragma: no-cache");
        header("Expires: 0");

        $this->load->view('akademik/excel_nilai', $data);
    }

    public function materi($jadwal_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row();
        if (!$jadwal) {
            redirect('akademik/jadwal');
            return;
        }

        $total_siswa = $this->db->where(['rombel_id' => $jadwal->rombel_id, 'status' => '1'])->count_all_results('tbl_siswa');
        $data['total_siswa'] = $total_siswa;
        $data['jadwal'] = $jadwal;
        $data['materi'] = $this->Materi_model->get_materi_by_jadwal($jadwal_id);
        $data['bank_materi'] = $this->Materi_model->get_bank_materi($jadwal->mapel_id, $jadwal->guru_id, $jadwal_id);
        $data['info'] = [
            'id' => $jadwal->id,
            'mapel' => $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row()->nama_mapel,
            'rombel' => $this->db->get_where('tbl_rombel', ['rombel_id' => $jadwal->rombel_id])->row()->rombel_nama,
        ];

        // Bank CP/TP for Datalist
        $data['bank_cp'] = $this->db->where('mapel_id', $jadwal->mapel_id)->where('tipe', 'CP')->get('tbl_bank_capaian')->result();
        $data['bank_tp'] = $this->db->where('mapel_id', $jadwal->mapel_id)->where('tipe', 'TP')->get('tbl_bank_capaian')->result();

        $this->load->view('head', $data);
        $this->load->view('akademik/materi', $data);
        $this->load->view('footer', $data);
    }

    public function tambah_materi($jadwal_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row();
        if (!$jadwal) {
            redirect('akademik/jadwal');
            return;
        }

        $data['jadwal'] = $jadwal;
        $data['info'] = [
            'id' => $jadwal->id,
            'mapel' => $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row()->nama_mapel,
            'rombel' => $this->db->get_where('tbl_rombel', ['rombel_id' => $jadwal->rombel_id])->row()->rombel_nama,
        ];
        $data['bank_cp'] = $this->db->where('mapel_id', $jadwal->mapel_id)->where('tipe', 'CP')->get('tbl_bank_capaian')->result();
        $data['bank_tp'] = $this->db->where('mapel_id', $jadwal->mapel_id)->where('tipe', 'TP')->get('tbl_bank_capaian')->result();

        // Sinkronisasi dengan Bank CP & TP Kementerian (Dok_akademik_model) tanpa menghilangkan materi jika kosong
        $this->load->model('Dok_akademik_model');
        if ($this->db->table_exists('tbl_cp') && (int) $this->db->count_all('tbl_cp') === 0) {
            $this->Dok_akademik_model->seed_kemendikdasmen_defaults();
        }
        $data['cp_resmi'] = $this->Dok_akademik_model->get_cp_list($jadwal->mapel_id);
        $data['tp_resmi'] = $this->Dok_akademik_model->get_tp_list($jadwal->mapel_id);

        $data['action'] = 'tambah';
        $data['materi'] = null;

        $this->load->view('head', $data);
        $this->load->view('akademik/form_materi', $data);
        $this->load->view('footer', $data);
    }

    public function edit_materi($materi_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $materi = $this->Materi_model->get_materi_by_id($materi_id);
        if (!$materi) {
            $this->session->set_flashdata('error', 'Materi tidak ditemukan.');
            redirect('akademik/jadwal');
            return;
        }

        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $materi->jadwal_id])->row();
        if (!$jadwal) {
            redirect('akademik/jadwal');
            return;
        }

        $data['jadwal'] = $jadwal;
        $data['materi'] = $materi;
        $data['info'] = [
            'id' => $jadwal->id,
            'mapel' => $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row()->nama_mapel,
            'rombel' => $this->db->get_where('tbl_rombel', ['rombel_id' => $jadwal->rombel_id])->row()->rombel_nama,
        ];
        $data['bank_cp'] = $this->db->where('mapel_id', $jadwal->mapel_id)->where('tipe', 'CP')->get('tbl_bank_capaian')->result();
        $data['bank_tp'] = $this->db->where('mapel_id', $jadwal->mapel_id)->where('tipe', 'TP')->get('tbl_bank_capaian')->result();

        // Sinkronisasi dengan Bank CP & TP Kementerian (Dok_akademik_model) tanpa menghilangkan materi jika kosong
        $this->load->model('Dok_akademik_model');
        if ($this->db->table_exists('tbl_cp') && (int) $this->db->count_all('tbl_cp') === 0) {
            $this->Dok_akademik_model->seed_kemendikdasmen_defaults();
        }
        $data['cp_resmi'] = $this->Dok_akademik_model->get_cp_list($jadwal->mapel_id);
        $data['tp_resmi'] = $this->Dok_akademik_model->get_tp_list($jadwal->mapel_id);

        $data['action'] = 'edit';

        $this->load->view('head', $data);
        $this->load->view('akademik/form_materi', $data);
        $this->load->view('footer', $data);
    }

    public function simulasi_siswa($materi_id)
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if (!in_array($level, ['administrator', 'guru', 'admin', 'superadmin']) && !in_array($current_role, ['administrator', 'guru', 'admin', 'superadmin'])) {
            redirect('home');
            return;
        }

        $materi = $this->Materi_model->get_materi_by_id($materi_id);
        if (!$materi) {
            $this->session->set_flashdata('error', 'Materi tidak ditemukan.');
            redirect('akademik/jadwal');
            return;
        }

        redirect('home/buka_materi/' . $materi_id);
    }

    public function simpan_materi()
    {
        $jadwal_id = $this->input->post('jadwal_id');
        $tipe_materi = $this->input->post('tipe_materi') ?: 'dokumen';
        $jenis_lab = $this->input->post('jenis_lab') ?: null;
        $lab_url = $this->input->post('lab_url') ?: null;
        $konten_interaktif = $this->input->post('konten_interaktif') ?: null;

        $data = [
            'jadwal_id' => $jadwal_id,
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'kd' => $this->input->post('kd'),
            'tp' => $this->input->post('tp'),
            'link_video' => $this->input->post('link_video'),
            'tipe_materi' => $tipe_materi,
            'jenis_lab' => $jenis_lab,
            'lab_url' => $lab_url,
            'konten_interaktif' => $konten_interaktif,
            'guru_id' => $this->session->userdata('user_id')
        ];

        if (!empty($_FILES['file_materi']['name'])) {
            $config['upload_path'] = './assets/materi/';
            $config['allowed_types'] = 'pdf|doc|docx|ppt|pptx|zip';
            $config['max_size'] = 10000; // Increase to 10MB
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, true);
            }

            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('file_materi')) {
                $error = $this->upload->display_errors('', '');
                $this->session->set_flashdata('error', 'Gagal upload file: ' . $error);
                redirect('akademik/materi/' . $jadwal_id);
                return;
            }
            $data['file_path'] = $this->upload->data('file_name');
        }

        if (!empty($_FILES['image_materi']['name'])) {
            $config_img['upload_path'] = './assets/materi/';
            $config_img['allowed_types'] = 'jpg|jpeg|png|webp|gif';
            $config_img['max_size'] = 5000;
            if (!is_dir($config_img['upload_path'])) {
                mkdir($config_img['upload_path'], 0777, true);
            }
            $this->load->library('upload', $config_img, 'upload_img');
            if ($this->upload_img->do_upload('image_materi')) {
                $data['image_path'] = $this->upload_img->data('file_name');
            }
        }

        $this->Materi_model->insert_materi($data);

        // Auto Save to Bank CP/TP
        $mapel_id = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row()->mapel_id;
        if (isset($data['kd']) && $data['kd']) {
            $exists = $this->db->get_where('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'CP', 'isi' => $data['kd']])->row();
            if (!$exists)
                $this->db->insert('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'CP', 'isi' => $data['kd']]);
        }
        if (isset($data['tp']) && $data['tp']) {
            $exists = $this->db->get_where('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'TP', 'isi' => $data['tp']])->row();
            if (!$exists)
                $this->db->insert('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'TP', 'isi' => $data['tp']]);
        }

        $this->session->set_flashdata('success', 'Materi berhasil diunggah');
        redirect('akademik/materi/' . $jadwal_id);
    }

    public function update_materi()
    {
        $id = $this->input->post('id');
        $jadwal_id = $this->input->post('jadwal_id');
        $tipe_materi = $this->input->post('tipe_materi') ?: 'dokumen';
        $jenis_lab = $this->input->post('jenis_lab') ?: null;
        $lab_url = $this->input->post('lab_url') ?: null;
        $konten_interaktif = $this->input->post('konten_interaktif') ?: null;

        $data = [
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'link_video' => $this->input->post('link_video'),
            'tipe_materi' => $tipe_materi,
            'jenis_lab' => $jenis_lab,
            'lab_url' => $lab_url,
            'konten_interaktif' => $konten_interaktif,
            'kd' => $this->input->post('kd'),
            'tp' => $this->input->post('tp'),
        ];

        if (!empty($_FILES['file_materi']['name'])) {
            $config['upload_path'] = './assets/materi/';
            $config['allowed_types'] = 'pdf|doc|docx|ppt|pptx|zip';
            $config['max_size'] = 10000;
            if (!is_dir($config['upload_path']))
                mkdir($config['upload_path'], 0777, true);

            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('file_materi')) {
                $error = $this->upload->display_errors('', '');
                $this->session->set_flashdata('error', 'Gagal update file: ' . $error);
                redirect('akademik/materi/' . $jadwal_id);
                return;
            }
            $data['file_path'] = $this->upload->data('file_name');
        }

        if (!empty($_FILES['image_materi']['name'])) {
            $config_img['upload_path'] = './assets/materi/';
            $config_img['allowed_types'] = 'jpg|jpeg|png|webp|gif';
            $config_img['max_size'] = 5000;
            if (!is_dir($config_img['upload_path'])) {
                mkdir($config_img['upload_path'], 0777, true);
            }
            $this->load->library('upload', $config_img, 'upload_img');
            if ($this->upload_img->do_upload('image_materi')) {
                $data['image_path'] = $this->upload_img->data('file_name');
            }
        }

        $this->Materi_model->update_materi($id, $data);

        // Auto Save to Bank CP/TP saat update juga agar sinkron
        $jadwal_row = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row();
        if ($jadwal_row) {
            $mapel_id = $jadwal_row->mapel_id;
            if (!empty($data['kd'])) {
                $exists = $this->db->get_where('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'CP', 'isi' => $data['kd']])->row();
                if (!$exists) {
                    $this->db->insert('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'CP', 'isi' => $data['kd']]);
                }
            }
            if (!empty($data['tp'])) {
                $exists = $this->db->get_where('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'TP', 'isi' => $data['tp']])->row();
                if (!$exists) {
                    $this->db->insert('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'TP', 'isi' => $data['tp']]);
                }
            }
        }

        $this->session->set_flashdata('success', 'Materi berhasil diupdate');
        redirect('akademik/materi/' . $jadwal_id);
    }

    public function toggle_materi_status($id)
    {
        $m = $this->Materi_model->get_materi_by_id($id);
        if ($m) {
            $new_status = ($m->status == 1 || $m->status === null) ? 0 : 1;
            $this->Materi_model->update_materi($id, ['status' => $new_status]);
            $msg = ($new_status == 1) ? 'Materi diaktifkan dan dapat dilihat siswa.' : 'Materi dinonaktifkan dari pandangan siswa.';
            $this->session->set_flashdata('success', $msg);
            redirect('akademik/materi/' . $m->jadwal_id);
            return;
        }
        redirect('akademik/jadwal');
    }

    public function delete_materi($id)
    {
        $m = $this->Materi_model->get_materi_by_id($id);
        if ($m) {
            $jid = $m->jadwal_id;
            if ($m->file_path && file_exists('./assets/materi/' . $m->file_path))
                unlink('./assets/materi/' . $m->file_path);
            $this->Materi_model->delete_materi($id);
            $this->session->set_flashdata('success', 'Materi berhasil dihapus');
            redirect('akademik/materi/' . $jid);
        }
        redirect('akademik/jadwal');
    }


    public function respon_materi($materi_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $materi = $this->Materi_model->get_materi_by_id($materi_id);
        if (!$materi) {
            $this->session->set_flashdata('error', 'Materi tidak ditemukan');
            redirect('akademik/jadwal');
            return;
        }

        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $materi->jadwal_id])->row();

        $this->load->model('Karya_model');
        $data['materi'] = $materi;
        $data['jadwal'] = $jadwal;
        $data['respon'] = $this->Materi_model->get_all_respon_by_materi($materi_id);
        $data['curated_respon_ids'] = $this->Karya_model->get_curated_respon_ids_by_materi($materi_id);
        $data['info'] = [
            'mapel' => $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row()->nama_mapel,
            'rombel' => $this->db->get_where('tbl_rombel', ['rombel_id' => $jadwal->rombel_id])->row()->rombel_nama,
        ];

        $this->load->view('head', $data);
        $this->load->view('akademik/respon_materi', $data);
        $this->load->view('footer', $data);
    }

    public function lihat_respon_materi($materi_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            return;
        }

        $data = $this->Materi_model->get_all_respon_by_materi($materi_id);
        echo json_encode($data);
    }

    // AJAX endpoint: daftar siswa yang BELUM merespon suatu materi
    public function ajax_belum_respon($materi_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $materi_id = intval($materi_id);
        $materi = $this->Materi_model->get_materi_by_id($materi_id);
        if (!$materi) {
            echo json_encode(['success' => false, 'message' => 'Materi tidak ditemukan']);
            return;
        }

        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $materi->jadwal_id])->row();
        if (!$jadwal) {
            echo json_encode(['success' => false, 'message' => 'Jadwal tidak ditemukan']);
            return;
        }

        $siswa = $this->Materi_model->get_siswa_belum_respon($materi_id, $jadwal->rombel_id);
        echo json_encode(['success' => true, 'data' => $siswa, 'judul' => $materi->judul]);
    }

    // Print / Cetak PDF: Daftar Siswa Belum Respon
    public function print_belum_respon($materi_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $materi_id = intval($materi_id);
        $materi = $this->Materi_model->get_materi_by_id($materi_id);
        if (!$materi) {
            show_404();
        }

        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $materi->jadwal_id])->row();
        $mapel  = $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row();
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $jadwal->rombel_id])->row();
        $guru   = $this->db->get_where('tbl_guru', ['guru_id' => $jadwal->guru_id])->row();

        $total_siswa = $this->db->where(['rombel_id' => $jadwal->rombel_id, 'status' => '1'])->count_all_results('tbl_siswa');
        $siswa_belum = $this->Materi_model->get_siswa_belum_respon($materi_id, $jadwal->rombel_id);

        $data = [
            'materi'      => $materi,
            'mapel'       => $mapel ? $mapel->nama_mapel : '-',
            'rombel'      => $rombel ? $rombel->rombel_nama : '-',
            'guru'        => $guru ? $guru->guru_namalengkap : '-',
            'total_siswa' => $total_siswa,
            'siswa_belum' => $siswa_belum,
            'tanggal'     => date('d F Y'),
        ];

        $this->load->view('akademik/print_belum_respon', $data);
    }

    public function update_skor_materi()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            return;
        }

        $id = $this->input->post('respon_id');
        $apply_to_group = $this->input->post('apply_to_group');
        $updated = false;

        $respon = $this->db->get_where('tbl_materi_respon', ['id' => $id])->row();
        if (!$respon) {
            echo json_encode(['status' => false, 'message' => 'Data respon tidak ditemukan']);
            return;
        }

        $materi_id = $respon->materi_id;
        $siswa_nim = $respon->siswa_nim;
        $materi = $this->Materi_model->get_materi_by_id($materi_id);

        $skor = $this->input->post('skor');
        $feedback = $this->input->post('feedback');

        if ($skor !== null) {
            $this->Materi_model->update_skor_respon($id, $skor);
            $updated = true;
        }

        if ($feedback !== null) {
            $this->Materi_model->update_feedback_respon($id, $feedback);
            $updated = true;
        }

        if ($updated) {
            if ($apply_to_group == 1 && $materi) {
                // Cari kelompok siswa di jadwal terkait
                $this->db->select('kelompok_id');
                $this->db->from('tbl_kelompok_siswa ks');
                $this->db->join('tbl_kelompok k', 'ks.kelompok_id = k.id');
                $this->db->where('k.jadwal_id', $materi->jadwal_id);
                $this->db->where('ks.siswa_nim', $siswa_nim);
                $grp = $this->db->get()->row();

                if ($grp) {
                    // Update nilai kelompok di tbl_kelompok agar tersinkronisasi
                    if ($skor !== null) {
                        $this->Kelompok_model->update_nilai_kelompok($grp->kelompok_id, $skor);
                    }

                    // Dapatkan anggota kelompok lainnya menggunakan Kelompok_model
                    $members = $this->Kelompok_model->get_members($grp->kelompok_id);
                    foreach ($members as $m) {
                        if ($m->nim == $siswa_nim) continue; // Lewati pengirim utama

                        // Cek apakah anggota ini sudah punya baris respon untuk materi ini
                        $exists = $this->db->get_where('tbl_materi_respon', [
                            'materi_id' => $materi_id,
                            'siswa_nim' => $m->nim
                        ])->row();

                        $data_member = [];
                        if ($skor !== null) {
                            $data_member['skor'] = $skor;
                        }
                        if ($feedback !== null) {
                            $data_member['feedback'] = $feedback;
                        }

                        if ($exists) {
                            // Update respon yang ada
                            $this->db->update('tbl_materi_respon', $data_member, ['id' => $exists->id]);
                        } else {
                            // Buat baris respon baru jika belum ada
                            $data_member['materi_id'] = $materi_id;
                            $data_member['siswa_nim'] = $m->nim;
                            
                            $sender = $this->db->get_where('tbl_siswa', ['nim' => $siswa_nim])->row();
                            $sender_name = $sender ? $sender->nama : $siswa_nim;
                            
                            $data_member['jawaban'] = '[Penilaian Kelompok] Tugas dikerjakan bersama kelompok (diwakili oleh ' . $sender_name . ')';
                            $data_member['file_respon'] = $respon->file_respon; // Kopikan lampiran agar semua punya akses download
                            $data_member['created_at'] = date('Y-m-d H:i:s');
                            
                            if ($skor === null) {
                                $data_member['skor'] = $respon->skor;
                            }
                            if ($feedback === null) {
                                $data_member['feedback'] = $respon->feedback;
                            }

                            $this->db->insert('tbl_materi_respon', $data_member);
                        }
                    }
                }
            }
            echo json_encode(['status' => true, 'message' => 'Data respon berhasil diperbarui']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Tidak ada perubahan untuk disimpan']);
        }
    }

    public function transfer_nilai_materi()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $materi_id = $this->input->post('materi_id');
        $kolom = $this->input->post('kolom_tujuan');

        $allowed = ['uts', 'uas', 'sikap'];
        for ($i = 1; $i <= 15; $i++) {
            $allowed[] = 'tugas' . $i;
        }
        for ($i = 1; $i <= 5; $i++) {
            $allowed[] = 'uh' . $i;
        }

        if (!in_array($kolom, $allowed)) {
            $this->session->set_flashdata('error', 'Kolom tujuan tidak valid!');
            redirect('akademik/respon_materi/' . $materi_id);
            return;
        }

        // Pastikan kolom tujuan ada di tbl_nilai_mapel jika belum ada
        if (!$this->db->field_exists($kolom, 'tbl_nilai_mapel')) {
            $this->load->dbforge();
            $this->dbforge->add_column('tbl_nilai_mapel', [
                $kolom => ['type' => 'FLOAT', 'default' => 0]
            ]);
        }

        $materi = $this->db->get_where('tbl_materi', ['id' => $materi_id])->row();
        if (!$materi) {
            $this->session->set_flashdata('error', 'Materi tidak ditemukan!');
            redirect('akademik/materi');
            return;
        }
        $jadwal_id = $materi->jadwal_id;

        $this->load->helper('semester');
        $this->load->model('Nilai_mapel_model');
        $sem_aktif = get_semester_aktif($this);

        // Ambil semua respon materi yang sudah memiliki skor
        $respon = $this->db->get_where('tbl_materi_respon', ['materi_id' => $materi_id])->result();

        $count = 0;
        foreach ($respon as $r) {
            // Skip jika belum ada skor
            if ($r->skor <= 0) continue;

            $nim = $r->siswa_nim;
            
            // Check if record exists for active semester
            $this->db->where(['jadwal_id' => $jadwal_id, 'siswa_nim' => $nim, 'semester' => $sem_aktif]);
            $exists = $this->db->get('tbl_nilai_mapel');

            if ($exists->num_rows() > 0) {
                // Update existing record
                $this->db->where(['jadwal_id' => $jadwal_id, 'siswa_nim' => $nim, 'semester' => $sem_aktif]);
                $this->db->update('tbl_nilai_mapel', [$kolom => round($r->skor, 0)]);
            } else {
                // Insert new record
                $this->db->insert('tbl_nilai_mapel', [
                    'jadwal_id' => $jadwal_id,
                    'siswa_nim' => $nim,
                    'semester'  => $sem_aktif,
                    $kolom => round($r->skor, 0)
                ]);
            }
            $count++;
        }

        $this->session->set_flashdata('success', 'Sukses! ' . $count . ' nilai respon materi berhasil dikonversikan menjadi nilai ' . strtoupper($kolom) . ' (Semester ' . $sem_aktif . ') ke Rekap Nilai Utama.');
        redirect('akademik/respon_materi/' . $materi_id);
    }

    public function get_bobot_jadwal($jadwal_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            return;
        }

        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row_array();
        if (!$jadwal) {
            echo json_encode(['status' => false, 'message' => 'Jadwal tidak ditemukan']);
            return;
        }

        $bobot = [
            'jadwal_id' => $jadwal['id'],
            'bobot_tugas' => isset($jadwal['bobot_tugas']) ? intval($jadwal['bobot_tugas']) : 30,
            'bobot_uh' => isset($jadwal['bobot_uh']) ? intval($jadwal['bobot_uh']) : 30,
            'bobot_ujian' => isset($jadwal['bobot_ujian']) ? intval($jadwal['bobot_ujian']) : 40,
            'bobot_sikap' => isset($jadwal['bobot_sikap']) ? intval($jadwal['bobot_sikap']) : 0,
            'jumlah_tugas' => isset($jadwal['jumlah_tugas']) ? intval($jadwal['jumlah_tugas']) : 4,
            'jumlah_uh' => isset($jadwal['jumlah_uh']) ? intval($jadwal['jumlah_uh']) : 2,
            'kkm' => isset($jadwal['kkm']) ? intval($jadwal['kkm']) : 75,
        ];

        echo json_encode(['status' => true, 'data' => $bobot]);
    }

    public function simpan_bobot_jadwal()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            echo json_encode(['status' => false, 'message' => 'Unauthorized']);
            return;
        }

        $jadwal_id = $this->input->post('jadwal_id');
        $bobot_tugas = intval($this->input->post('bobot_tugas'));
        $bobot_uh = intval($this->input->post('bobot_uh'));
        $bobot_ujian = intval($this->input->post('bobot_ujian'));
        $bobot_sikap = intval($this->input->post('bobot_sikap'));
        $jumlah_tugas = intval($this->input->post('jumlah_tugas'));
        $jumlah_uh = intval($this->input->post('jumlah_uh'));
        $kkm_input = $this->input->post('kkm');

        // Validasi
        if ($bobot_tugas + $bobot_uh + $bobot_ujian + $bobot_sikap != 100) {
            echo json_encode(['status' => false, 'message' => 'Total bobot harus 100%!']);
            return;
        }

        if ($jumlah_tugas < 1 || $jumlah_tugas > 15) {
            echo json_encode(['status' => false, 'message' => 'Jumlah tugas harus antara 1-15']);
            return;
        }

        if ($jumlah_uh < 1 || $jumlah_uh > 2) {
            echo json_encode(['status' => false, 'message' => 'Jumlah UH harus antara 1-2']);
            return;
        }

        if ($kkm_input !== null && ($kkm_input === '' || !is_numeric($kkm_input) || (float) $kkm_input < 0 || (float) $kkm_input > 100)) {
            echo json_encode(['status' => false, 'message' => 'KKM harus berupa angka antara 0-100.']);
            return;
        }

        $data = [
            'bobot_tugas' => $bobot_tugas,
            'bobot_uh' => $bobot_uh,
            'bobot_ujian' => $bobot_ujian,
            'bobot_sikap' => $bobot_sikap,
            'jumlah_tugas' => $jumlah_tugas,
            'jumlah_uh' => $jumlah_uh,
        ];
        if ($kkm_input !== null) $data['kkm'] = (int) $kkm_input;

        $this->db->where('id', $jadwal_id);
        if ($this->db->update('tbl_jadwal', $data)) {
            echo json_encode(['status' => true, 'message' => 'Konfigurasi bobot berhasil disimpan']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menyimpan konfigurasi bobot']);
        }
    }

    public function kuis($jadwal_id = null)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        if (!$jadwal_id) {
            redirect('akademik/jadwal');
            return;
        }

        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $jadwal_id])->row();
        if (!$jadwal) {
            redirect('akademik/jadwal');
            return;
        }

        $data['jadwal'] = $jadwal;
        $data['kuis'] = $this->Kuis_model->get_kuis_by_jadwal($jadwal_id);
        $data['bank_kuis'] = $this->Kuis_model->get_bank_kuis($jadwal->mapel_id, $jadwal->guru_id, $jadwal_id);
        $data['rombel_id'] = $jadwal->rombel_id;
        $data['info'] = [
            'id' => $jadwal->id,
            'mapel' => $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row()->nama_mapel,
            'rombel' => $this->db->get_where('tbl_rombel', ['rombel_id' => $jadwal->rombel_id])->row()->rombel_nama,
        ];

        // Bank CP/TP for Datalist
        $data['bank_cp'] = $this->db->where('mapel_id', $jadwal->mapel_id)->where('tipe', 'CP')->get('tbl_bank_capaian')->result();
        $data['bank_tp'] = $this->db->where('mapel_id', $jadwal->mapel_id)->where('tipe', 'TP')->get('tbl_bank_capaian')->result();

        $this->load->view('head', $data);
        $this->load->view('akademik/kuis', $data);
        $this->load->view('footer', $data);
    }

    public function set_tagihan_kuis()
    {
        $this->output->set_content_type('application/json');
        $level = $this->session->userdata('level');
        if (!in_array($level, ['administrator', 'admin', 'guru'], true)) {
            $this->output->set_output(json_encode(['status' => false, 'message' => 'Akses ditolak.']));
            return;
        }

        $kuis_id = (int) $this->input->post('id');
        $active = $this->input->post('active');
        if ($kuis_id <= 0 || !in_array((string) $active, ['0', '1'], true)) {
            $this->output->set_output(json_encode(['status' => false, 'message' => 'Data pengaturan tidak valid.']));
            return;
        }
        $kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);
        if (!$kuis) {
            $this->output->set_output(json_encode(['status' => false, 'message' => 'Kuis tidak ditemukan.']));
            return;
        }

        if ($level === 'guru') {
            $jadwal = $this->Jadwal_model->get_jadwal_by_id($kuis->jadwal_id);
            $guru_id = $this->session->userdata('guru_id');
            if (!$guru_id) {
                $guru = $this->Guru_model->get_guru_by_nip($this->session->userdata('username'));
                $guru_id = $guru ? (is_array($guru) ? $guru['guru_id'] : $guru->guru_id) : null;
            }
            if (!$guru_id) $guru_id = $this->session->userdata('user_id');
            if (!$jadwal || (int) $jadwal->guru_id !== (int) $guru_id) {
                $this->output->set_output(json_encode(['status' => false, 'message' => 'Kuis ini bukan jadwal yang Anda ampu.']));
                return;
            }
        }

        $saved = $this->Kuis_model->update_kuis($kuis_id, ['lapor_walikelas' => (int) $active]);
        $this->output->set_output(json_encode([
            'status' => (bool) $saved,
            'active' => (int) $active,
            'message' => $saved ? 'Pengaturan laporan wali kelas berhasil disimpan.' : 'Gagal menyimpan pengaturan.',
        ]));
    }

    public function simpan_kuis()
    {
        $id = $this->input->post('id');
        $jadwal_id = $this->input->post('jadwal_id');
        $is_susulan = $this->input->post('tipe_kuis') === 'susulan';
        $kuis_referensi_id = (int) $this->input->post('kuis_referensi_id');

        $max_pelanggaran = (int) $this->input->post('max_pelanggaran');
        if ($max_pelanggaran < 1) {
            $max_pelanggaran = 3;
        }
        $limit_soal = max(0, (int) $this->input->post('limit_soal'));
        $is_komposisi_soal = $this->input->post('is_komposisi_soal') ? 1 : 0;
        $komposisi_soal = [
            'pilihan_ganda' => max(0, (int) $this->input->post('komposisi_pg')),
            'ceklis' => max(0, (int) $this->input->post('komposisi_ceklis')),
            'matching' => max(0, (int) $this->input->post('komposisi_matching')),
            'benar_salah' => max(0, (int) $this->input->post('komposisi_benar_salah')),
            'isian' => max(0, (int) $this->input->post('komposisi_isian')),
            'essai' => max(0, (int) $this->input->post('komposisi_essai')),
        ];
        if (!$is_komposisi_soal || array_sum($komposisi_soal) === 0) {
            $is_komposisi_soal = 0;
            $komposisi_json = null;
        } else {
            $komposisi_json = json_encode($komposisi_soal);
        }
        $is_sesi = $this->input->post('is_sesi') ? 1 : 0;
        $tipe_sesi = $this->input->post('tipe_sesi', TRUE);
        if (!in_array($tipe_sesi, ['ganjil_genap', 'besar_kecil'], TRUE)) {
            $tipe_sesi = 'ganjil_genap';
        }
        $sesi_aktif = $this->input->post('sesi_aktif', TRUE);
        if (!in_array($sesi_aktif, ['1', '2', 'all'], TRUE)) {
            $sesi_aktif = '1';
        }
        $token_sesi_2 = trim((string) $this->input->post('token_sesi_2', TRUE));

        if ($this->db->table_exists('tbl_kuis') && !$this->db->field_exists('max_pelanggaran', 'tbl_kuis')) {
            $this->db->query("ALTER TABLE tbl_kuis ADD COLUMN max_pelanggaran INT(2) NOT NULL DEFAULT 3 AFTER require_guru_izin");
        }

        $data = [
            'jadwal_id' => $jadwal_id,
            'judul' => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'durasi_menit' => $this->input->post('durasi_menit'),
            'waktu_mulai' => $this->input->post('waktu_mulai'),
            'waktu_selesai' => $this->input->post('waktu_selesai'),
            'token' => $this->input->post('token'),
            'limit_soal' => $limit_soal,
            'random_opsi' => $this->input->post('random_opsi') ? 1 : 0,
            'tampilkan_nilai' => $this->input->post('tampilkan_nilai') ? 1 : 0,
            'require_guru_izin' => $this->input->post('require_guru_izin') ? 1 : 0,
            'max_pelanggaran' => $max_pelanggaran,
            'is_publik' => $this->input->post('is_publik') ? 1 : 0,
            'deskripsi_publik' => $this->input->post('deskripsi_publik', TRUE) ?: null,
            'is_komposisi_soal' => $is_komposisi_soal,
            'komposisi_soal' => $komposisi_json,
            'is_sesi' => $is_sesi,
            'tipe_sesi' => $tipe_sesi,
            'sesi_aktif' => $sesi_aktif,
            'token_sesi_2' => $token_sesi_2 !== '' ? $token_sesi_2 : null,
            'guru_id' => $this->session->userdata('user_id')
        ];

        if ($id) {
            $existing = $this->Kuis_model->get_kuis_by_id($id);
            if (!$existing) {
                $this->session->set_flashdata('error', 'Kuis tidak ditemukan; pengaturan tidak dapat diperbarui.');
                redirect('akademik/kuis/' . $jadwal_id);
                return;
            }
            $data['tipe_kuis'] = isset($existing->tipe_kuis) ? $existing->tipe_kuis : 'reguler';
            $data['kuis_referensi_id'] = $existing->kuis_referensi_id ?? null;

            if ($this->Kuis_model->update_kuis($id, $data)) {
                $this->session->set_flashdata('success', 'Pengaturan kuis berhasil diperbarui.');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui pengaturan kuis. Silakan coba lagi.');
            }
            redirect('akademik/kuis/' . $jadwal_id);
            return;
        }

        if ($is_susulan) {
            if ($kuis_referensi_id <= 0) {
                $this->session->set_flashdata('error', 'Pilih kuis referensi untuk ujian susulan.');
                redirect('akademik/kuis/' . $jadwal_id);
                return;
            }

            $ref_kuis = $this->Kuis_model->get_kuis_by_id($kuis_referensi_id);
            if (!$ref_kuis || (int) $ref_kuis->jadwal_id !== (int) $jadwal_id) {
                $this->session->set_flashdata('error', 'Kuis referensi tidak valid untuk jadwal ini.');
                redirect('akademik/kuis/' . $jadwal_id);
                return;
            }

            $data['tipe_kuis'] = 'susulan';
            $data['kuis_referensi_id'] = $kuis_referensi_id;
        } else {
            $data['tipe_kuis'] = 'reguler';
            $data['kuis_referensi_id'] = null;
        }

        $new_id = $this->Kuis_model->insert_kuis($data);

        if ($is_susulan && $this->input->post('salin_soal_referensi') && $kuis_referensi_id > 0) {
            $copied = $this->Kuis_model->copy_soal_from_kuis($kuis_referensi_id, $new_id);
            $this->session->set_flashdata('success', 'Kuis susulan berhasil dibuat. ' . $copied . ' soal disalin dari kuis referensi.');
        } else {
            $this->session->set_flashdata('success', $is_susulan
                ? 'Kuis susulan berhasil dibuat. Hanya siswa yang belum ikut ujian referensi yang dapat mengakses.'
                : 'Kuis berhasil disimpan');
        }

        redirect('akademik/kuis/' . $jadwal_id);
    }

    public function count_siswa_belum_ikut_kuis()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            $this->output->set_content_type('application/json')->set_output(json_encode(['count' => 0]));
            return;
        }

        $kuis_id = (int) $this->input->get('kuis_id');
        $rombel_id = (int) $this->input->get('rombel_id');
        $kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);

        if (!$kuis || $rombel_id <= 0) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['count' => 0, 'siswa' => []]));
            return;
        }

        $siswa = $this->Kuis_model->get_siswa_belum_ikut($kuis_id, $rombel_id);
        $this->output->set_content_type('application/json')->set_output(json_encode([
            'count' => count($siswa),
            'siswa' => array_map(function ($s) {
                return ['nim' => $s->nim, 'nama' => $s->nama];
            }, $siswa),
        ]));
    }

    public function get_breakdown_soal_ajax()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            $this->output
                ->set_status_header(403)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Akses ditolak']));
            return;
        }

        $kuis_id = (int) $this->input->get('kuis_id');
        if ($kuis_id <= 0) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['status' => 'error', 'message' => 'ID kuis tidak valid']));
            return;
        }

        if (!$this->Kuis_model->get_kuis_by_id($kuis_id)) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Kuis tidak ditemukan']));
            return;
        }

        $breakdown = $this->Kuis_model->get_breakdown_soal_by_kuis($kuis_id);
        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($breakdown));
    }

    public function preview_sesi_siswa()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            $this->output
                ->set_status_header(403)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Akses ditolak']));
            return;
        }

        $rombel_id = (int) $this->input->get('rombel_id');
        $tipe_sesi = $this->input->get('tipe_sesi', TRUE) ?: 'ganjil_genap';
        if ($rombel_id <= 0 || !in_array($tipe_sesi, ['ganjil_genap', 'besar_kecil'], TRUE)) {
            $this->output
                ->set_status_header(400)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Parameter sesi tidak valid']));
            return;
        }

        if (!$this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row()) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Rombel tidak ditemukan']));
            return;
        }

        $preview = $this->Kuis_model->get_preview_pembagian_sesi($rombel_id, $tipe_sesi);
        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($preview));
    }

    public function switch_sesi_kuis()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        $allowed_roles = ['administrator', 'admin', 'superadmin', 'guru'];
        if (!in_array($level, $allowed_roles, TRUE) && !in_array($current_role, $allowed_roles, TRUE)) {
            $this->output->set_status_header(403)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Akses ditolak']));
            return;
        }

        $kuis_id = (int) $this->input->post('kuis_id');
        $sesi = $this->input->post('sesi', TRUE);
        if ($kuis_id <= 0 || !in_array($sesi, ['1', '2', 'all'], TRUE)) {
            $this->output->set_status_header(400)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Data sesi tidak valid']));
            return;
        }

        $kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);
        if (!$kuis) {
            $this->output->set_status_header(404)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Kuis tidak ditemukan']));
            return;
        }
        if (empty($kuis->is_sesi)) {
            $this->output->set_status_header(409)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Pembagian sesi belum diaktifkan untuk kuis ini']));
            return;
        }

        if (!$this->Kuis_model->update_kuis($kuis_id, ['sesi_aktif' => $sesi])) {
            $this->output->set_status_header(500)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Gagal mengubah sesi aktif']));
            return;
        }

        $message = $sesi === 'all'
            ? 'Akses Sesi 1 dan Sesi 2 berhasil dibuka.'
            : 'Akses Sesi ' . $sesi . ' berhasil diaktifkan.';
        $this->output->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode(['status' => 'success', 'message' => $message]));
    }

    public function update_waktu_kuis_ajax()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error', 'message' => 'Akses ditolak']));
            return;
        }

        $id = $this->input->post('id');
        $waktu_mulai = str_replace('T', ' ', $this->input->post('waktu_mulai'));
        $waktu_selesai = str_replace('T', ' ', $this->input->post('waktu_selesai'));

        if (!$id || !$waktu_mulai || !$waktu_selesai) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']));
            return;
        }

        $existing = $this->Kuis_model->get_kuis_by_id($id);
        if (!$existing) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error', 'message' => 'Kuis tidak ditemukan']));
            return;
        }

        $data = [
            'waktu_mulai' => $waktu_mulai,
            'waktu_selesai' => $waktu_selesai
        ];

        $this->Kuis_model->update_kuis($id, $data);
        $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'success', 'message' => 'Waktu kuis berhasil diperbarui']));
    }

    public function start_kuis_now($id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error', 'message' => 'Akses ditolak']));
            return;
        }

        $existing = $this->Kuis_model->get_kuis_by_id($id);
        if (!$existing) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error', 'message' => 'Kuis tidak ditemukan']));
            return;
        }

        $now = date('Y-m-d H:i:s');
        $durasi = (int)$existing->durasi_menit;
        if ($durasi <= 0) $durasi = 60; // fallback

        // Hitung waktu selesai = waktu mulai + durasi
        $waktu_selesai = date('Y-m-d H:i:s', strtotime("+$durasi minutes"));

        $data = [
            'waktu_mulai' => $now,
            'waktu_selesai' => $waktu_selesai
        ];

        $this->Kuis_model->update_kuis($id, $data);
        $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'success', 'message' => 'Kuis berhasil dimulai']));
    }

    public function stop_kuis_now($id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error', 'message' => 'Akses ditolak']));
            return;
        }

        $existing = $this->Kuis_model->get_kuis_by_id($id);
        if (!$existing) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'error', 'message' => 'Kuis tidak ditemukan']));
            return;
        }

        $now = date('Y-m-d H:i:s');
        
        $data = [
            'waktu_selesai' => $now
        ];

        $this->Kuis_model->update_kuis($id, $data);
        $this->output->set_content_type('application/json')->set_output(json_encode(['status' => 'success', 'message' => 'Kuis berhasil dihentikan']));
    }

    public function delete_kuis($id)
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        $allowed_roles = ['administrator', 'admin', 'superadmin', 'guru'];
        if (!in_array($level, $allowed_roles, true) && !in_array($current_role, $allowed_roles, true)) {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        $id = (int) $id;
        $k = $this->Kuis_model->get_kuis_by_id($id);
        if (!$k) {
            $this->session->set_flashdata('error', 'Kuis tidak ditemukan.');
            redirect('akademik/jadwal');
            return;
        }

        $jid = $k->jadwal_id;
        if ($this->Kuis_model->has_student_data($id)) {
            $this->session->set_flashdata('error', 'Kuis tidak dapat dihapus karena sudah terdapat isi data pengerjaan/hasil kuis siswa.');
            redirect('akademik/kuis/' . $jid);
            return;
        }

        if ($this->Kuis_model->delete_kuis($id)) {
            if (function_exists('log_activity')) {
                log_activity('HAPUS_DATA', 'Menghapus kuis ID ' . $id . ' (' . ($k->judul ?? '') . ') pada jadwal ID ' . $jid);
            }
            $this->session->set_flashdata('success', 'Kuis berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Kuis tidak dapat dihapus karena sudah terdapat isi data pengerjaan/hasil kuis siswa atau gagal diproses.');
        }
        redirect('akademik/kuis/' . $jid);
    }

    public function preview_kuis($id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('home');
            return;
        }

        $kuis = $this->Kuis_model->get_kuis_by_id($id);
        if (!$kuis) {
            $this->session->set_flashdata('error', 'Kuis tidak ditemukan.');
            redirect('akademik/jadwal');
            return;
        }

        $all_soal = $this->Kuis_model->get_soal_by_kuis($id);
        if (empty($all_soal)) {
            $this->session->set_flashdata('error', 'Belum ada soal pada kuis ini untuk di-preview. Silakan tambahkan soal terlebih dahulu.');
            redirect('akademik/manage_soal/' . $id);
            return;
        }

        // Simulasi pengacakan & limit soal persis seperti yang dialami siswa
        $prepared = $this->Kuis_model->prepare_soal_for_siswa($all_soal, $kuis, null);

        $dummy_status = (object) [
            'id'           => 0,
            'status'       => 'proses',
            'waktu_mulai'  => date('Y-m-d H:i:s'),
            'soal_terpilih'=> json_encode($prepared['saved_order']),
            'jawaban_json' => '{}'
        ];

        $data['kuis']             = $kuis;
        $data['soal']             = $prepared['soal'];
        $data['hasil']            = $dummy_status;
        $data['remaining_seconds'] = ((int) $kuis->durasi_menit) * 60;
        $data['is_preview']       = true;

        $this->load->view('head', $data);
        $this->load->view('siswa/kerjakan_kuis', $data);
        $this->load->view('footer', $data);
    }


    public function manage_soal($kuis_id = null)
    {
        if (!$kuis_id) {

            $this->session->set_flashdata('error', 'ID Kuis tidak valid.');
            redirect('akademik/jadwal');
            return;
        }

        $data['kuis'] = $this->Kuis_model->get_kuis_by_id($kuis_id);
        if (!$data['kuis']) {
            $this->session->set_flashdata('error', 'Kuis tidak ditemukan.');
            redirect('akademik/jadwal');
            return;
        }

        $data['soal'] = $this->Kuis_model->get_soal_by_kuis($kuis_id);

        $jadwal = $this->db->get_where('tbl_jadwal', ['id' => $data['kuis']->jadwal_id])->row();
        $mapel_id = @$jadwal->mapel_id;

        $data['bank_cp'] = $this->db->get_where('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'CP'])->result();
        $data['bank_tp'] = $this->db->get_where('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'TP'])->result();

        $bank_soal = $this->Kuis_model->get_bank_soal($mapel_id, $jadwal->guru_id);
        $existing_signatures = [];
        foreach ($this->Kuis_model->get_soal_by_kuis($kuis_id) as $existing) {
            $existing_signatures[$this->Kuis_model->build_soal_signature($existing)] = true;
        }

        foreach ($bank_soal as $bs) {
            $bs->is_duplikat = isset($existing_signatures[$this->Kuis_model->build_soal_signature($bs)]);
        }

        $data['bank_soal'] = $bank_soal;

        $this->load->view('head', $data);
        $this->load->view('akademik/manage_soal', $data);
        $this->load->view('footer', $data);
    }

    public function simpan_soal_batch_ai()
    {
        if ($this->session->userdata('level') != 'administrator' && $this->session->userdata('level') != 'guru') {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $kuis_id = $this->input->post('kuis_id');
        $soal_data = json_decode($this->input->post('soal_data'), true);

        if (!$kuis_id || empty($soal_data)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
            return;
        }

        $inserted = 0;
        foreach ($soal_data as $soal) {
            $data = [
                'kuis_id' => $kuis_id,
                'tipe_soal' => 'pilihan_ganda',
                'pertanyaan' => $soal['pertanyaan'],
                'bobot' => 1,
                'opsi_a' => isset($soal['opsi_a']) ? $soal['opsi_a'] : '',
                'opsi_b' => isset($soal['opsi_b']) ? $soal['opsi_b'] : '',
                'opsi_c' => isset($soal['opsi_c']) ? $soal['opsi_c'] : '',
                'opsi_d' => isset($soal['opsi_d']) ? $soal['opsi_d'] : '',
                'opsi_e' => isset($soal['opsi_e']) ? $soal['opsi_e'] : '',
                'jawaban_benar' => isset($soal['jawaban_benar']) ? strtolower($soal['jawaban_benar']) : 'a'
            ];
            $this->db->insert('tbl_kuis_soal', $data);
            $inserted++;
        }

        echo json_encode(['success' => true, 'message' => "$inserted soal berhasil ditambahkan"]);
    }

    public function simpan_soal()
    {
        $soal_id = $this->input->post('soal_id');
        $kuis_id = $this->input->post('kuis_id');
        $tipe = $this->input->post('tipe_soal');

        $data = [
            'kuis_id' => $kuis_id,
            'tipe_soal' => $tipe,
            'pertanyaan' => $this->input->post('pertanyaan'),
            'bobot' => (int) $this->input->post('bobot') ?: 1,
            'kd' => $this->input->post('kd'),
            'materi' => $this->input->post('materi'),
            'indikator' => $this->input->post('indikator'),
            'buku_sumber' => $this->input->post('buku_sumber'),
        ];

        if ($tipe == 'pilihan_ganda' || $tipe == 'ceklis') {
            foreach (['a', 'b', 'c', 'd', 'e'] as $l)
                $data['opsi_' . $l] = $this->input->post('opsi_' . $l);
            $data['jawaban_benar'] = ($tipe == 'pilihan_ganda') ? $this->input->post('jawaban_benar_tunggal') : implode(',', $this->input->post('jawaban_benar_multi') ?: []);
        } elseif ($tipe == 'benar_salah') {
            $data['opsi_a'] = 'Benar';
            $data['opsi_b'] = 'Salah';
            $data['opsi_c'] = '';
            $data['opsi_d'] = '';
            $data['opsi_e'] = '';
            $data['jawaban_benar'] = $this->input->post('jawaban_bs');
        } elseif ($tipe == 'matching') {
            $left = $this->input->post('match_left');
            $right = $this->input->post('match_right');
            $pairs = [];
            if ($left)
                for ($i = 0; $i < count($left); $i++)
                    if (!empty($left[$i]))
                        $pairs[] = ['left' => $left[$i], 'right' => $right[$i]];
            $data['matching_data'] = json_encode(['pairs' => $pairs]);
        } elseif ($tipe == 'isian' || $tipe == 'essai') {
            $data['jawaban_benar'] = $this->input->post('jawaban_isian');
        }

        // Handle main question image upload (optional)
        if (!empty($_FILES['foto']['name'])) {
            $uploaded = $this->_upload_option_image('foto');
            if ($uploaded) {
                $data['foto'] = $uploaded;
            }
        }

        // Handle optional image uploads for each answer choice (pilihan_ganda & ceklis)
        $optionImages = ['opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'opsi_e'];
        foreach ($optionImages as $opt) {
            $field = $opt . '_foto';
            if (!empty($_FILES[$field]['name'])) {
                $uploaded = $this->_upload_option_image($field);
                if ($uploaded) {
                    $data[$field] = $uploaded;
                }
            }
        }

        if ($soal_id) {
            $this->db->where('id', $soal_id)->update('tbl_kuis_soal', $data);
        } else {
            $this->Kuis_model->insert_soal($data);
        }

        // Auto simpan ke Bank CP & TP
        $kuis = $this->db->get_where('tbl_kuis', ['id' => $kuis_id])->row();
        $mapel_id = $this->db->get_where('tbl_jadwal', ['id' => @$kuis->jadwal_id])->row()->mapel_id;

        if (!empty($data['kd']))
            $this->db->replace('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'CP', 'isi' => $data['kd']]);
        if (!empty($data['indikator']))
            $this->db->replace('tbl_bank_capaian', ['mapel_id' => $mapel_id, 'tipe' => 'TP', 'isi' => $data['indikator']]);

        $this->session->set_flashdata('success', 'Soal berhasil disimpan');
        redirect('akademik/manage_soal/' . $kuis_id);
    }

    public function get_soal_json($id)
    {
        $soal = $this->db->get_where('tbl_kuis_soal', ['id' => $id])->row();
        if (empty(trim($soal->tipe_soal))) {
            $soal->tipe_soal = (!empty($soal->opsi_a) || !empty($soal->opsi_b)) ? 'pilihan_ganda' : 'isian';
        }
        echo json_encode($soal);
    }

    public function upload_summernote_image()
    {
        if (isset($_FILES["image"]["name"])) {
            $config['upload_path'] = './assets/kuis/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
            $config['encrypt_name'] = TRUE;
            $this->load->library('upload', $config);
            
            // Create dir if not exist
            if (!is_dir($config['upload_path'])) {
                mkdir($config['upload_path'], 0777, TRUE);
            }

            if (!$this->upload->do_upload('image')) {
                $this->output->set_status_header(400);
                echo $this->upload->display_errors('', '');
            } else {
                $data = $this->upload->data();
                $fullPath = $data['full_path'];
                
                $this->load->library('image_lib');
                $resizeCfg = [
                    'image_library'  => 'gd2',
                    'source_image'   => $fullPath,
                    'maintain_ratio' => TRUE,
                    'width'          => 800,
                    'height'         => 800,
                    'quality'        => '75%',
                ];
                $this->image_lib->clear();
                $this->image_lib->initialize($resizeCfg);
                $this->image_lib->resize();
                $this->image_lib->clear();
                
                echo base_url('assets/kuis/' . $data['file_name']);
            }
        }
    }

    public function cetak_kartu_soal($kuis_id)
    {
        $data['kuis'] = $this->Kuis_model->get_kuis_by_id($kuis_id);
        $data['soal'] = $this->Kuis_model->get_soal_by_kuis($kuis_id);

        $this->db->select('m.nama_mapel, r.rombel_nama, g.guru_namalengkap as nama_guru, r.kelas');
        $this->db->from('tbl_kuis k');
        $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id');
        $this->db->where('k.id', $kuis_id);
        $data['info'] = $this->db->get()->row_array();

        $data['hasil'] = $this->Kuis_model->get_hasil_by_kuis($kuis_id);
        $data['sekolah'] = $this->db->get('tbl_sekolah')->row_array();
        $data['tahun_aktif'] = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row_array();

        $this->load->view('akademik/print_kartu_soal', $data);
    }
    public function delete_soal_ajax($id)
    {
        if ($this->Kuis_model->delete_soal($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }

    public function duplicate_soal_ajax($id)
    {
        if ($this->Kuis_model->duplicate_soal($id)) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false]);
        }
    }

    public function lihat_hasil_kuis($kuis_id)
    {
        ini_set('memory_limit', '2048M');
        $rombel_id = $this->input->get('rombel');
        $data['rombel_filter'] = $rombel_id;
        
        $data['kuis'] = $this->Kuis_model->get_kuis_by_id($kuis_id);
        $data['hasil'] = $this->Kuis_model->get_hasil_by_kuis($kuis_id, $rombel_id);
        $data['soal'] = $this->Kuis_model->get_soal_by_kuis($kuis_id);
        $data['hasil_umum'] = $this->Kuis_model->get_hasil_peserta_umum_by_kuis($kuis_id);
        $data['total_peserta_umum'] = count($data['hasil_umum']);

        $this->db->select('r.rombel_id, r.rombel_nama, r.kelas');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_siswa s', 'r.rombel_id = s.rombel_id');
        $this->db->join('tbl_kuis_hasil h', 's.nim = h.siswa_nim');
        $this->db->where('h.kuis_id', $kuis_id);
        $this->db->group_by('r.rombel_id');
        $this->db->order_by('r.kelas', 'ASC');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $data['rombel_list'] = $this->db->get()->result();

        $this->db->select('m.nama_mapel, r.rombel_nama, g.guru_namalengkap as nama_guru, g.guru_nip as nip_guru');
        $this->db->from('tbl_kuis k');
        $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id', 'left');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('k.id', $kuis_id);
        $data['info'] = $this->db->get()->row_array();
        $data['sekolah'] = $this->db->get('tbl_sekolah')->row_array();
        $data['jadwal'] = !empty($data['kuis']) && !empty($data['kuis']->jadwal_id) ? $this->db->get_where('tbl_jadwal', ['id' => $data['kuis']->jadwal_id])->row() : null;

        $this->load->view('head', $data);
        $this->load->view('akademik/lihat_hasil_kuis', $data);
        $this->load->view('footer', $data);
    }

    public function hasil_kuis_realtime_ajax($kuis_id)
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        $allowed_roles = ['administrator', 'admin', 'superadmin', 'guru'];
        if (!in_array($level, $allowed_roles, true) && !in_array($current_role, $allowed_roles, true)) {
            $this->output->set_status_header(403)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Akses ditolak']));
            return;
        }

        $kuis_id = (int) $kuis_id;
        if ($kuis_id < 1 || !$this->Kuis_model->get_kuis_by_id($kuis_id)) {
            $this->output->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Kuis tidak ditemukan']));
            return;
        }

        $rombel_id = $this->input->get('rombel', true);
        $rombel_id = ($rombel_id !== null && $rombel_id !== '') ? (int) $rombel_id : null;
        $hasil = $this->Kuis_model->get_hasil_by_kuis($kuis_id, $rombel_id);
        $results = [];
        foreach ($hasil as $row) {
            $results[] = [
                'id' => (int) $row->id,
                'skor' => round((float) $row->skor, 2),
                'status' => (string) ($row->status ?? ''),
                'waktu_selesai' => (string) ($row->waktu_selesai ?? ''),
                'jumlah_pelanggaran' => (int) ($row->jumlah_pelanggaran ?? 0),
            ];
        }

        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0')
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => true, 'results' => $results]));
    }

    public function beri_remedial_ajax()
    {
        if ($this->session->userdata('level') != 'administrator' && $this->session->userdata('level') != 'guru') {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => false, 'message' => 'Akses ditolak']));
            return;
        }

        if (!$this->db->table_exists('tbl_kuis_hasil_arsip') || !$this->db->table_exists('tbl_kuis_remedial')) {
            $this->output->set_status_header(503)->set_content_type('application/json')->set_output(json_encode([
                'status' => false,
                'message' => 'Skema remedial belum tersedia. Periksa dan jalankan migration yang diperlukan di application/migrations/sql/202612100001_kuis_hasil_arsip.sql atau 202612100002_kuis_remedial.sql.'
            ]));
            return;
        }

        $hasil_id = $this->input->post('hasil_id');
        $waktu_selesai = trim((string) $this->input->post('waktu_selesai')); // YYYY-MM-DD\THH:MM

        if (!ctype_digit((string) $hasil_id) || (int) $hasil_id < 1 || $waktu_selesai === '') {
            $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(['status' => false, 'message' => 'Data remedial tidak valid']));
            return;
        }

        $waktu = DateTime::createFromFormat('!Y-m-d\\TH:i', $waktu_selesai);
        if (!$waktu || $waktu->format('Y-m-d\\TH:i') !== $waktu_selesai) {
            $this->output->set_status_header(400)->set_content_type('application/json')->set_output(json_encode(['status' => false, 'message' => 'Format batas waktu remedial tidak valid']));
            return;
        }

        $waktu_db = $waktu->format('Y-m-d H:i:s');

        $ok = $this->Kuis_model->beri_remedial($hasil_id, $waktu_db);

        if ($ok) {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => true, 'message' => 'Remedial berhasil diberikan. Siswa dapat mengerjakan ulang kuis.']));
        } else {
            $this->output->set_content_type('application/json')->set_output(json_encode(['status' => false, 'message' => 'Gagal memproses remedial.']));
        }
    }

    public function hapus_hasil_kuis($hasil_id, $kuis_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $type = $this->input->get('type');
        $hasil = $this->db->get_where('tbl_kuis_hasil', ['id' => $hasil_id])->row();
        
        if ($hasil) {
            if ($type == 'tetap' || (strtolower((string)$hasil->status) === 'diskualifikasi' && empty($type))) {
                // Kalkulasi berapa lama siswa ini dibekukan/didiskualifikasi/berhenti
                $new_waktu_mulai = $hasil->waktu_mulai;
                if (!empty($hasil->waktu_selesai) && $hasil->waktu_selesai != '0000-00-00 00:00:00') {
                    $frozen_duration = time() - strtotime($hasil->waktu_selesai);
                    $new_waktu_mulai = date('Y-m-d H:i:s', strtotime($hasil->waktu_mulai) + $frozen_duration);
                }
                
                $this->db->update('tbl_kuis_hasil', [
                    'jawaban_json' => NULL, // Kosongkan jawaban
                    'status' => 'proses',   // Buka akses kembali
                    'waktu_mulai' => $new_waktu_mulai, // Pertahankan sisa waktu
                    'waktu_selesai' => NULL,
                    'nilai' => 0,
                    'jawaban_benar' => 0
                ], ['id' => $hasil_id]);
                
                $this->session->set_flashdata('success', 'Akses kuis siswa berhasil dibuka ulang dengan Waktu Tetap (jawaban sebelumnya dikosongkan).');
            } else {
                // Reset Awal (hapus total)
                $this->db->delete('tbl_kuis_hasil', ['id' => $hasil_id]);
                $this->session->set_flashdata('success', 'Hasil kuis siswa berhasil di-reset sepenuhnya (Mengulang dari awal).');
            }
        }
        
        redirect('akademik/lihat_hasil_kuis/' . $kuis_id);
    }

    public function paksa_selesai_kuis($hasil_id, $kuis_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $hasil = $this->db->get_where('tbl_kuis_hasil', ['id' => $hasil_id])->row();
        if ($hasil && strtolower((string)$hasil->status) === 'proses') {
            $this->db->update('tbl_kuis_hasil', [
                'status' => 'selesai',
                'waktu_selesai' => date('Y-m-d H:i:s')
            ], ['id' => $hasil_id]);
            $this->session->set_flashdata('success', 'Ujian siswa berhasil diselesaikan secara paksa.');
        } else {
            $this->session->set_flashdata('error', 'Status kuis siswa tidak dalam proses pengerjaan.');
        }
        
        redirect('akademik/lihat_hasil_kuis/' . $kuis_id);
    }

    public function hapus_hasil_kuis_massal()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $hasil_ids = $this->input->post('hasil_ids');
        $kuis_id = $this->input->post('kuis_id');

        if (empty($hasil_ids) || !is_array($hasil_ids)) {
            $this->session->set_flashdata('error', 'Tidak ada data siswa yang dipilih untuk di-reset.');
            redirect('akademik/lihat_hasil_kuis/' . $kuis_id);
            return;
        }

        $type = $this->input->post('type');
        $opened = 0;
        $deleted = 0;

        foreach ($hasil_ids as $hasil_id) {
            $hasil = $this->db->get_where('tbl_kuis_hasil', ['id' => $hasil_id])->row();
            if ($hasil) {
                if ($type == 'tetap' || (strtolower((string)$hasil->status) === 'diskualifikasi' && empty($type))) {
                    $new_waktu_mulai = $hasil->waktu_mulai;
                    if (!empty($hasil->waktu_selesai) && $hasil->waktu_selesai != '0000-00-00 00:00:00') {
                        $frozen_duration = time() - strtotime($hasil->waktu_selesai);
                        $new_waktu_mulai = date('Y-m-d H:i:s', strtotime($hasil->waktu_mulai) + $frozen_duration);
                    }
                    
                    $this->db->update('tbl_kuis_hasil', [
                        'jawaban_json' => NULL, 
                        'status' => 'proses',   
                        'waktu_mulai' => $new_waktu_mulai, 
                        'waktu_selesai' => NULL,
                        'nilai' => 0,
                        'jawaban_benar' => 0
                    ], ['id' => $hasil_id]);
                    $opened++;
                } else {
                    $this->db->delete('tbl_kuis_hasil', ['id' => $hasil_id]);
                    $deleted++;
                }
            }
        }
        
        $msg = [];
        if ($opened > 0) $msg[] = "$opened akses diskualifikasi berhasil dibuka ulang.";
        if ($deleted > 0) $msg[] = "$deleted hasil kuis siswa berhasil di-reset penuh.";
        
        $this->session->set_flashdata('success', implode(' ', $msg));
        redirect('akademik/lihat_hasil_kuis/' . $kuis_id);
    }

    public function hapus_hasil_diskualifikasi_massal($kuis_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $hasil_diskualifikasi = $this->db->get_where('tbl_kuis_hasil', ['kuis_id' => $kuis_id, 'status' => 'diskualifikasi'])->result();
        
        $opened = 0;
        foreach ($hasil_diskualifikasi as $hasil) {
            if (!empty($hasil->waktu_selesai)) {
                $frozen_duration = time() - strtotime($hasil->waktu_selesai);
                $new_waktu_mulai = date('Y-m-d H:i:s', strtotime($hasil->waktu_mulai) + $frozen_duration);
                
                $this->db->update('tbl_kuis_hasil', [
                    'jawaban_json' => NULL, 
                    'status' => 'proses',   
                    'waktu_mulai' => $new_waktu_mulai, 
                    'waktu_selesai' => NULL
                ], ['id' => $hasil->id]);
                $opened++;
            }
        }
        
        if ($opened > 0) {
            $this->session->set_flashdata('success', "$opened akses diskualifikasi berhasil dibuka ulang secara massal.");
        } else {
            $this->session->set_flashdata('error', "Tidak ada siswa diskualifikasi yang bisa dibuka aksesnya.");
        }
        
        redirect('akademik/lihat_hasil_kuis/' . $kuis_id);
    }

    public function cek_diskualifikasi_ajax($kuis_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            echo json_encode(['count' => 0]);
            return;
        }

        $count = $this->db->where(['kuis_id' => $kuis_id, 'status' => 'diskualifikasi'])->count_all_results('tbl_kuis_hasil');
        echo json_encode(['count' => $count]);
    }

    public function transfer_nilai_kuis()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $kuis_id = $this->input->post('kuis_id');
        $kolom = $this->input->post('kolom_tujuan');

        $allowed = ['uts', 'uas', 'sikap'];
        for ($i = 1; $i <= 15; $i++) {
            $allowed[] = 'tugas' . $i;
        }
        for ($i = 1; $i <= 5; $i++) {
            $allowed[] = 'uh' . $i;
        }

        if (!in_array($kolom, $allowed)) {
            $this->session->set_flashdata('error', 'Kolom tujuan tidak valid!');
            redirect('akademik/lihat_hasil_kuis/' . $kuis_id);
            return;
        }

        // Pastikan kolom tujuan ada di tbl_nilai_mapel jika belum ada
        if (!$this->db->field_exists($kolom, 'tbl_nilai_mapel')) {
            $this->load->dbforge();
            $this->dbforge->add_column('tbl_nilai_mapel', [
                $kolom => ['type' => 'FLOAT', 'default' => 0]
            ]);
        }

        $kuis = $this->db->get_where('tbl_kuis', ['id' => $kuis_id])->row();
        if (!$kuis)
            return;
        $jadwal_id = $kuis->jadwal_id;

        $this->load->helper('semester');
        $this->load->model('Nilai_mapel_model');
        $sem_aktif = get_semester_aktif($this);

        $hasil = $this->db->get_where('tbl_kuis_hasil', ['kuis_id' => $kuis_id])->result();

        foreach ($hasil as $h) {
            $nim = $h->siswa_nim;
            $this->db->where(['jadwal_id' => $jadwal_id, 'siswa_nim' => $nim, 'semester' => $sem_aktif]);
            $exists = $this->db->get('tbl_nilai_mapel');

            if ($exists->num_rows() > 0) {
                $this->db->where(['jadwal_id' => $jadwal_id, 'siswa_nim' => $nim, 'semester' => $sem_aktif]);
                $this->db->update('tbl_nilai_mapel', [$kolom => round($h->skor, 0)]);
            } else {
                $this->db->insert('tbl_nilai_mapel', [
                    'jadwal_id' => $jadwal_id,
                    'siswa_nim' => $nim,
                    'semester'  => $sem_aktif,
                    $kolom => round($h->skor, 0)
                ]);
            }
        }

        $this->session->set_flashdata('success', 'Sukses! Hasil kuis berhasil dikonversikan menjadi nilai ' . strtoupper($kolom) . ' (Semester ' . $sem_aktif . ') ke Rekap Nilai Utama.');
        redirect('akademik/lihat_hasil_kuis/' . $kuis_id);
    }

    public function hitung_ulang_skor_kuis($kuis_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $this->load->model('Kuis_model');
        $hasil_list = $this->Kuis_model->get_hasil_by_kuis($kuis_id);
        $soal = $this->Kuis_model->get_soal_by_kuis($kuis_id);

        if (!$hasil_list || !$soal) {
            $this->session->set_flashdata('error', 'Data tidak lengkap untuk hitung ulang.');
            redirect('akademik/lihat_hasil_kuis/' . $kuis_id);
            return;
        }

        $total_bobot_bank = 0;
        foreach ($soal as $s) {
            $total_bobot_bank += isset($s->bobot) ? floatval($s->bobot) : 1;
        }

        if ($total_bobot_bank <= 0) {
            $this->session->set_flashdata('error', 'Bobot soal tidak valid.');
            redirect('akademik/lihat_hasil_kuis/' . $kuis_id);
            return;
        }

        $success_count = 0;
        foreach ($hasil_list as $h) {
            $jawaban = json_decode($h->jawaban_json, true) ?: [];
            $selected_ids = json_decode((string) ($h->soal_terpilih ?? ''), true);
            $soal_siswa = $soal;
            if (is_array($selected_ids) && !empty($selected_ids)) {
                $selected_ids = array_map('intval', $selected_ids);
                $soal_siswa = array_values(array_filter($soal, function ($s) use ($selected_ids) {
                    return in_array((int) $s->id, $selected_ids, true);
                }));
            }

            $skor_dapat = 0;
            $total_bobot = 0;

            foreach ($soal_siswa as $s) {
                $user_ans = $jawaban[$s->id] ?? null;
                $bobot = isset($s->bobot) ? floatval($s->bobot) : 1;
                $total_bobot += $bobot;
                $point = 0;

                if ($user_ans !== null) {
                    if ($s->tipe_soal == 'pilihan_ganda' || $s->tipe_soal == 'benar_salah') {
                        if (strtoupper(trim((string) $user_ans)) === strtoupper(trim((string) $s->jawaban_benar))) $point = $bobot;
                    } elseif ($s->tipe_soal == 'ceklis') {
                        if (is_array($user_ans)) {
                            $kunci_arr = array_map('trim', explode(',', strtoupper($s->jawaban_benar)));
                            $kunci_arr = array_filter($kunci_arr);
                            $jumlah_kunci = count($kunci_arr);
                            $point_per_ceklis = $jumlah_kunci > 0 ? $bobot / $jumlah_kunci : 0;

                            $ceklis_benar = 0;
                            $ceklis_salah = 0;
                            foreach ($user_ans as $ua) {
                                if (in_array(strtoupper(trim($ua)), $kunci_arr)) {
                                    $ceklis_benar++;
                                } else {
                                    $ceklis_salah++;
                                }
                            }
                            $raw_point = ($ceklis_benar - $ceklis_salah) * $point_per_ceklis;
                            $point = max(0, round($raw_point, 2));
                        }
                    } elseif ($s->tipe_soal == 'isian' || $s->tipe_soal == '') {
                        if (is_string($user_ans)) {
                            $clean_user = preg_replace('/\s+/', ' ', trim(strtolower(strip_tags(str_replace('&nbsp;', ' ', $user_ans)))));
                            $clean_kunci = preg_replace('/\s+/', ' ', trim(strtolower(strip_tags(str_replace('&nbsp;', ' ', $s->jawaban_benar)))));
                            
                            $is_benar = false;
                            if ($clean_user === $clean_kunci) {
                                $is_benar = true;
                            } else {
                                $pemisah = strpos($clean_kunci, '/') !== false ? '/' : (strpos($clean_kunci, '|') !== false ? '|' : '');
                                if ($pemisah) {
                                    $kunci_arr = explode($pemisah, $clean_kunci);
                                    foreach ($kunci_arr as $k) {
                                        if (trim($k) === $clean_user) {
                                            $is_benar = true;
                                            break;
                                        }
                                    }
                                }
                            }

                            if ($is_benar) {
                                $point = $bobot;
                            }
                        }
                    } elseif ($s->tipe_soal == 'matching') {
                        $match_data = json_decode($s->matching_data, true);
                        if (isset($match_data['pairs'])) {
                            $is_match = true;
                            foreach ($match_data['pairs'] as $idx => $p) {
                                if (($user_ans[$idx] ?? '') != $p['right']) { $is_match = false; break; }
                            }
                            if ($is_match) $point = $bobot;
                        }
                    }
                }
                $skor_dapat += $point;
            }

            $skor = ($total_bobot > 0) ? ($skor_dapat / $total_bobot) * 100 : 0;

            $this->db->where('id', $h->id);
            if ($this->db->update('tbl_kuis_hasil', ['skor' => $skor])) {
                $success_count++;
            }
        }

        $this->session->set_flashdata('success', 'Skor berhasil dihitung ulang untuk ' . $success_count . ' siswa berdasarkan kunci jawaban terbaru.');
        redirect('akademik/lihat_hasil_kuis/' . $kuis_id);
    }

    public function reset_semua_hasil_kuis($kuis_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $this->db->delete('tbl_kuis_hasil', ['kuis_id' => $kuis_id]);
        $this->session->set_flashdata('success', 'Seluruh nilai & hasil pengerjaan pada kuis ini berhasil Dikosongkan! Semua siswa kini harus/dapat mengerjakan ulang dari awal.');
        redirect('akademik/lihat_hasil_kuis/' . $kuis_id);
    }

    public function cetak_hasil_kuis($kuis_id)
    {
        $rombel_id = $this->input->get('rombel');
        $data['rombel_filter'] = $rombel_id;
        $data['kuis'] = $this->Kuis_model->get_kuis_by_id($kuis_id);
        $data['hasil'] = $this->Kuis_model->get_hasil_by_kuis($kuis_id, $rombel_id);
        $data['hasil_umum'] = $this->Kuis_model->get_hasil_peserta_umum_by_kuis($kuis_id);
        $data['soal'] = $this->Kuis_model->get_soal_by_kuis($kuis_id);

        $this->db->select('m.nama_mapel, r.rombel_nama, g.guru_namalengkap as nama_guru, g.guru_nip as nip_guru');
        $this->db->from('tbl_kuis k');
        $this->db->join('tbl_jadwal j', 'k.jadwal_id = j.id', 'left');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id', 'left');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id', 'left');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
        $this->db->where('k.id', $kuis_id);
        $data['info'] = $this->db->get()->row_array();
        
        if ($rombel_id) {
            $selected_rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
            if ($selected_rombel) {
                if (empty($data['info'])) {
                    $data['info'] = [];
                }
                $data['info']['rombel_nama'] = $selected_rombel->kelas . ' - ' . $selected_rombel->rombel_nama;
            }
        }

        $data['sekolah'] = $this->db->get('tbl_sekolah')->row_array();

        $tahun_aktif = $this->db->get_where('tbl_tahunajaran', ['status' => 'aktif'])->row();
        $bulan_sekarang = (int) date('n');
        $tahun_sekarang = (int) date('Y');
        $data['tahun_ajaran_aktif'] = $tahun_aktif
            ? $tahun_aktif->tahun_ajaran
            : ($bulan_sekarang >= 7
                ? $tahun_sekarang . '/' . ($tahun_sekarang + 1)
                : ($tahun_sekarang - 1) . '/' . $tahun_sekarang);
        $this->load->helper('semester');
        $data['semester_aktif'] = get_semester_aktif($this);

        $this->load->view('akademik/print_hasil_kuis', $data);
    }

    public function semua_kuis()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $guru_id = null;
        if ($level == 'guru') {
            $guru_id = $this->session->userdata('user_id');
        }

        $data['kuis'] = $this->Kuis_model->get_all_kuis($guru_id);

        $this->load->view('head', $data);
        $this->load->view('akademik/semua_kuis', $data);
        $this->load->view('footer', $data);
    }

    public function semua_materi()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $guru_id = null;
        if ($level == 'guru') {
            $guru_id = $this->session->userdata('user_id');
        }

        $data['materi'] = $this->Materi_model->get_all_materi($guru_id);

        $this->load->view('head', $data);
        $this->load->view('akademik/semua_materi', $data);
        $this->load->view('footer', $data);
    }

    public function impor_materi()
    {
        $ids = $this->input->post('ids');
        $jadwal_id = $this->input->post('jadwal_id');

        if (!empty($ids)) {
            foreach ($ids as $id) {
                $m = $this->Materi_model->get_materi_by_id($id);
                if ($m) {
                    $data = [
                        'jadwal_id' => $jadwal_id,
                        'judul' => $m->judul,
                        'deskripsi' => $m->deskripsi,
                        'link_video' => $m->link_video,
                        'file_path' => $m->file_path,
                        'image_path' => $m->image_path ?? null,
                        'tipe_materi' => $m->tipe_materi ?? 'dokumen',
                        'jenis_lab' => $m->jenis_lab ?? null,
                        'lab_url' => $m->lab_url ?? null,
                        'konten_interaktif' => $m->konten_interaktif ?? null,
                        'kd' => $m->kd ?? null,
                        'tp' => $m->tp ?? null,
                        'guru_id' => $this->session->userdata('user_id'),
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                    $this->Materi_model->insert_materi($data);
                }
            }
            $this->session->set_flashdata('success', count($ids) . ' Materi berhasil diimpor dari kelas lain');
        } else {
            $this->session->set_flashdata('error', 'Pilih materi yang ingin diimpor');
        }
        redirect('akademik/materi/' . $jadwal_id);
    }
    public function impor_kuis()
    {
        $id = $this->input->post('id');
        $jadwal_id = $this->input->post('jadwal_id');
        $k = $this->Kuis_model->get_kuis_by_id($id);
        if ($k) {
            $data = [
                'jadwal_id' => $jadwal_id,
                'judul' => $k->judul,
                'deskripsi' => $k->deskripsi,
                'durasi_menit' => $k->durasi_menit,
                'waktu_mulai' => $k->waktu_mulai,
                'waktu_selesai' => $k->waktu_selesai,
                'token' => $k->token,
                'random_opsi' => isset($k->random_opsi) ? (int) $k->random_opsi : 0,
                'tampilkan_nilai' => isset($k->tampilkan_nilai) ? (int) $k->tampilkan_nilai : 0,
                'require_guru_izin' => isset($k->require_guru_izin) ? (int) $k->require_guru_izin : 0,
                'max_pelanggaran' => isset($k->max_pelanggaran) && (int) $k->max_pelanggaran > 0 ? (int) $k->max_pelanggaran : 3,
                'tipe_kuis' => isset($k->tipe_kuis) ? $k->tipe_kuis : 'reguler',
                'kuis_referensi_id' => $k->kuis_referensi_id ?? null,
                'guru_id' => $this->session->userdata('user_id')
            ];
            $new_id = $this->Kuis_model->insert_kuis($data);
            $soals = $this->Kuis_model->get_soal_by_kuis($id);
            foreach ($soals as $s) {
                $new_soal = (array) $s;
                unset($new_soal['id']);
                $new_soal['kuis_id'] = $new_id;
                $this->Kuis_model->insert_soal($new_soal);
            }
            $this->session->set_flashdata('success', 'Kuis berhasil diduplikasi ke kelas ini');
        }
        redirect('akademik/kuis/' . $jadwal_id);
    }
    public function download_template_soal()
    {
        require_once APPPATH . 'third_party/SimpleXLSXGen.php';
        
        $data = [
            ['tipe_soal','pertanyaan','opsi_a','opsi_b','opsi_c','opsi_d','opsi_e','jawaban_benar','bobot','kd','materi','indikator','buku_sumber'],
            ['pilihan_ganda','Sebutkan ibukota Indonesia?','Jakarta','Bandung','Surabaya','Medan','Bali','A',1,'','','',''],
            ['ceklis','Pilih warna bendera Indonesia?','Merah','Kuning','Hijau','Putih','Biru','A,C',2,'','','',''],
            ['isian','Berapakah hasil dari 5 + 5?','','','','','','10',1,'','','',''],
            ['essai','Jelaskan proses fotosintesis!','','','','','','Fotosintesis adalah...',5,'','','','']
        ];
        
        $xlsx = Shuchkin\SimpleXLSXGen::fromArray( $data );
        $xlsx->downloadAs('template_soal_kuis.xlsx');
    }

    public function import_soal_csv()
    {
        $kuis_id = $this->input->post('kuis_id');
        if (!empty($_FILES['file_csv']['name'])) {
            $file = $_FILES['file_csv']['tmp_name'];
            $ext = pathinfo($_FILES['file_csv']['name'], PATHINFO_EXTENSION);
            
            if (strtolower($ext) == 'xlsx') {
                require_once APPPATH . 'third_party/SimpleXLSX.php';
                if ( $xlsx = Shuchkin\SimpleXLSX::parse($file) ) {
                    $rows = $xlsx->rows();
                    $count = 0;
                    foreach ($rows as $index => $row) {
                        if ($index == 0) continue; // skip header
                        if (count($row) < 8) continue;
                        
                        $data = [
                            'kuis_id' => $kuis_id,
                            'tipe_soal' => $row[0] ?: 'pilihan_ganda',
                            'pertanyaan' => $row[1] ?: '',
                            'opsi_a' => $row[2] ?: '',
                            'opsi_b' => $row[3] ?: '',
                            'opsi_c' => $row[4] ?: '',
                            'opsi_d' => $row[5] ?: '',
                            'opsi_e' => $row[6] ?: '',
                            'jawaban_benar' => $row[7] ?: '',
                            'bobot' => (isset($row[8]) && $row[8] !== '') ? (int)$row[8] : 1,
                            'kd' => $row[9] ?? '',
                            'materi' => $row[10] ?? '',
                            'indikator' => $row[11] ?? '',
                            'buku_sumber' => $row[12] ?? ''
                        ];
                        $this->Kuis_model->insert_soal($data);
                        $count++;
                    }
                    $this->session->set_flashdata('success', $count . ' Soal berhasil diimport via Excel (.xlsx)');
                } else {
                    $this->session->set_flashdata('error', 'Gagal membaca file Excel: ' . Shuchkin\SimpleXLSX::parseError());
                }
            } else {
                $handle = fopen($file, "r");
                $header = fgets($handle);
                $delimiter = (strpos($header, ';') !== false) ? ';' : ',';
                rewind($handle);
                fgetcsv($handle, 1000, $delimiter); // skip header
                
                $count = 0;
                while (($row = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
                    if (count($row) < 8) continue;
                    $data = [
                        'kuis_id' => $kuis_id,
                        'tipe_soal' => $row[0] ?? 'pilihan_ganda',
                        'pertanyaan' => $row[1] ?? '',
                        'opsi_a' => $row[2] ?? '',
                        'opsi_b' => $row[3] ?? '',
                        'opsi_c' => $row[4] ?? '',
                        'opsi_d' => $row[5] ?? '',
                        'opsi_e' => $row[6] ?? '',
                        'jawaban_benar' => $row[7] ?? '',
                        'bobot' => (isset($row[8]) && $row[8] !== '') ? (int)$row[8] : 1,
                        'kd' => $row[9] ?? '',
                        'materi' => $row[10] ?? '',
                        'indikator' => $row[11] ?? '',
                        'buku_sumber' => $row[12] ?? ''
                    ];
                    $this->Kuis_model->insert_soal($data);
                    $count++;
                }
                fclose($handle);
                $this->session->set_flashdata('success', $count . ' Soal berhasil diimport via CSV');
            }
        }
        redirect('akademik/manage_soal/' . $kuis_id);
    }

    public function import_soal_bank()
    {
        $kuis_id = $this->input->post('kuis_id');
        $soal_ids = $this->input->post('soal_ids');

        if (empty($soal_ids)) {
            $this->session->set_flashdata('error', 'Pilih soal yang ingin diimpor');
            redirect('akademik/manage_soal/' . $kuis_id);
            return;
        }

        $count = 0;
        $skipped = 0;
        $existing_signatures = [];
        foreach ($this->Kuis_model->get_soal_by_kuis($kuis_id) as $existing) {
            $existing_signatures[$this->Kuis_model->build_soal_signature($existing)] = true;
        }

        foreach ($soal_ids as $sid) {
            $s = $this->db->get_where('tbl_kuis_soal', ['id' => $sid])->row_array();
            if ($s) {
                $signature = $this->Kuis_model->build_soal_signature($s);
                if (isset($existing_signatures[$signature])) {
                    $skipped++;
                    continue;
                }

                unset($s['id']);
                $s['kuis_id'] = $kuis_id;
                $this->db->insert('tbl_kuis_soal', $s);
                $existing_signatures[$signature] = true;
                $count++;
            }
        }

        if ($count === 0 && $skipped > 0) {
            $this->session->set_flashdata('error', $skipped . ' soal sudah ada di kuis ini dan tidak diimpor');
        } else {
            $message = $count . ' Soal berhasil diimpor dari Bank Soal';
            if ($skipped > 0) {
                $message .= ' (' . $skipped . ' soal duplikat dilewati)';
            }
            $this->session->set_flashdata('success', $message);
        }

        redirect('akademik/manage_soal/' . $kuis_id);
    }

    /**
     * Halaman Portofolio Pembelajaran & Ketuntasan Tugas Siswa
     */
    public function detail_jadwal($jadwal_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $this->db->select('j.*, m.nama_mapel, r.rombel_nama, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id');
        $this->db->where('j.id', $jadwal_id);
        $jadwal = $this->db->get()->row();

        if (!$jadwal) {
            show_404();
            return;
        }

        $data['title'] = 'Detail Kelas & Portofolio';
        $data['jadwal'] = $jadwal;
        $data['info'] = [
            'id' => $jadwal->id,
            'mapel' => $jadwal->nama_mapel,
            'rombel' => $jadwal->rombel_nama,
            'guru' => $jadwal->nama_guru,
            'hari' => $jadwal->hari,
            'jam' => date('H:i', strtotime($jadwal->jam_mulai)) . ' - ' . date('H:i', strtotime($jadwal->jam_selesai))
        ];

        // 1. Get Students
        $students = $this->Jadwal_model->get_students_by_jadwal($jadwal_id);
        $data['students'] = $students;

        // 2. Materi yang sudah disampaikan (Status = 1)
        $data['materi_list'] = $this->db->get_where('tbl_materi', ['jadwal_id' => $jadwal_id, 'status' => 1])->result();

        // 3. Siswa yang pernah absen (Sakit, Izin, Alpa)
        $absen = $this->db->select('tbl_siswa.nama, tbl_absensi_mapel.status, COUNT(*) as total')
            ->from('tbl_absensi_mapel')
            ->join('tbl_siswa', 'tbl_absensi_mapel.siswa_nim = tbl_siswa.nim')
            ->where('tbl_absensi_mapel.mapel_id', $jadwal->mapel_id)
            ->where('tbl_absensi_mapel.rombel_id', $jadwal->rombel_id)
            ->where_in('tbl_absensi_mapel.status', ['Sakit', 'Izin', 'Alpa'])
            ->group_by(['tbl_absensi_mapel.siswa_nim', 'tbl_absensi_mapel.status'])
            ->order_by('total', 'DESC')
            ->get()->result();
        $data['absen_list'] = $absen;

        // 4. Sudah Melaksanakan Kuis
        $kuis_list = $this->db->get_where('tbl_kuis', ['jadwal_id' => $jadwal_id])->result();
        $data['kuis_list'] = $kuis_list;

        // 5. Siswa yang belum Kuis & 6. Nilai Kuis (Min & Max)
        $belum_kuis = [];
        $kuis_ids = array_column($kuis_list, 'id');
        $data['total_kuis'] = count($kuis_list);

        if (!empty($kuis_ids)) {
            // Find students who missed AT LEAST one quiz
            $all_siswa = array_column($students, 'nim');
            
            // Get all taken quizzes by student
            $taken = $this->db->select('siswa_nim, kuis_id, skor')
                ->where_in('kuis_id', $kuis_ids)
                ->get('tbl_kuis_hasil')
                ->result();
                
            $taken_map = [];
            $skor_map = [];
            foreach ($taken as $t) {
                $taken_map[$t->siswa_nim][] = $t->kuis_id;
                if (!isset($skor_map[$t->siswa_nim])) $skor_map[$t->siswa_nim] = 0;
                $skor_map[$t->siswa_nim] += $t->skor;
            }

            foreach ($all_siswa as $nim) {
                $taken_by_student = isset($taken_map[$nim]) ? $taken_map[$nim] : [];
                $missed_count = count($kuis_ids) - count(array_unique($taken_by_student));
                
                // Attach to student objects for view
                foreach ($students as $stu) {
                    if ($stu->nim == $nim) {
                        $stu->jumlah_kuis_diikuti = count($taken_by_student);
                        $stu->rata_rata_kuis = $stu->jumlah_kuis_diikuti > 0 ? ($skor_map[$nim] / $stu->jumlah_kuis_diikuti) : 0;
                        if ($missed_count > 0) {
                            $belum_kuis[] = [
                                'nama' => $stu->nama,
                                'missed_count' => $missed_count
                            ];
                        }
                        break;
                    }
                }
            }
            
            // Get stats
            $stats = $this->db->select('MAX(skor) as max_nilai, MIN(skor) as min_nilai')
                ->where_in('kuis_id', $kuis_ids)
                ->get('tbl_kuis_hasil')
                ->row();
                
            $data['kuis_stats'] = $stats;
        } else {
            $data['kuis_stats'] = (object) ['max_nilai' => 0, 'min_nilai' => 0];
            foreach ($students as $stu) {
                $stu->jumlah_kuis_diikuti = 0;
                $stu->rata_rata_kuis = 0;
            }
        }
        
        $data['belum_kuis'] = $belum_kuis;

        $this->load->view('head', $data);
        $this->load->view('akademik/detail_jadwal', $data);
        $this->load->view('footer', $data);
    }

    public function portofolio_pembelajaran($jadwal_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $this->load->model('Siswa_model');
        $this->load->model('Kuis_model');
        $this->load->model('Materi_model');

        // Get jadwal info
        $this->db->select('j.*, m.nama_mapel, r.rombel_nama, g.guru_namalengkap as nama_guru');
        $this->db->from('tbl_jadwal j');
        $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
        $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
        $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id');
        $this->db->where('j.id', $jadwal_id);
        $jadwal = $this->db->get()->row();

        if (!$jadwal) {
            redirect('akademik/jadwal');
            return;
        }

        // 1. Get all students in class (active status 1)
        $siswa_query = $this->Siswa_model->get_siswa_by_kelas($jadwal->rombel_id);
        $siswa = [];
        if ($siswa_query !== FALSE) {
            $siswa = $siswa_query->result_array();
        }

        // 2. Get all quizzes for this schedule
        $kuis = $this->Kuis_model->get_kuis_by_jadwal($jadwal_id);

        // 3. Get all materials for this schedule
        $materi = $this->Materi_model->get_materi_by_jadwal($jadwal_id);

        // 4. Get student results for quizzes & materials
        $hasil_kuis = [];
        if (!empty($kuis)) {
            $kuis_ids = array_column($kuis, 'id');
            $this->db->where_in('kuis_id', $kuis_ids);
            $hasil_kuis_raw = $this->db->get('tbl_kuis_hasil')->result();
            foreach ($hasil_kuis_raw as $hk) {
                $hasil_kuis[$hk->siswa_nim][$hk->kuis_id] = $hk->skor;
            }
        }

        $hasil_materi = [];
        if (!empty($materi)) {
            $materi_ids = array_column($materi, 'id');
            $this->db->where_in('materi_id', $materi_ids);
            $hasil_materi_raw = $this->db->get('tbl_materi_respon')->result();
            foreach ($hasil_materi_raw as $hm) {
                $hasil_materi[$hm->siswa_nim][$hm->materi_id] = $hm->skor;
            }
        }

        // 5. Get main grade registry
        $this->load->model('Nilai_mapel_model');
        $nilai_raw = $this->Nilai_mapel_model->get_siswa_with_nilai($jadwal_id, $jadwal->rombel_id);
        $nilai_map = [];
        if (!empty($nilai_raw)) {
            foreach ($nilai_raw as $nr) {
                $nilai_map[$nr['nim']] = (object) $nr;
            }
        }

        $data = [
            'judul' => 'Portofolio & Ketuntasan Belajar',
            'jadwal' => $jadwal,
            'siswa' => $siswa,
            'kuis' => $kuis,
            'materi' => $materi,
            'hasil_kuis' => $hasil_kuis,
            'hasil_materi' => $hasil_materi,
            'nilai_map' => $nilai_map
        ];

        $this->load->view('head', $data);
        $this->load->view('akademik/portofolio_pembelajaran', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Fitur Pembagian Kelompok Heterogen
     */
    public function kelompok($jadwal_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $jadwal = $this->Jadwal_model->get_jadwal_by_id($jadwal_id);
        if (!$jadwal) {
            redirect('akademik/jadwal');
            return;
        }

        $data['jadwal'] = $jadwal;
        $data['info'] = [
            'id' => $jadwal->id,
            'mapel' => $this->db->get_where('tbl_mapel', ['id' => $jadwal->mapel_id])->row()->nama_mapel,
            'rombel' => $this->db->get_where('tbl_rombel', ['rombel_id' => $jadwal->rombel_id])->row()->rombel_nama,
        ];

        $data['kelompok'] = $this->Kelompok_model->get_kelompok_by_jadwal($jadwal_id);
        foreach ($data['kelompok'] as &$k) {
            $k->members = $this->Kelompok_model->get_members($k->id);
        }

        $data['available_students'] = $this->Kelompok_model->get_available_students($jadwal_id, $jadwal->rombel_id);

        $this->load->view('head', $data);
        $this->load->view('akademik/kelompok', $data);
        $this->load->view('footer', $data);
    }

    public function generate_kelompok()
    {
        $jadwal_id = $this->input->post('jadwal_id');
        $num_groups = intval($this->input->post('jumlah_kelompok'));

        if ($num_groups < 1) {
            $this->session->set_flashdata('error', 'Jumlah kelompok harus lebih dari 0');
            redirect('akademik/kelompok/' . $jadwal_id);
            return;
        }

        $jadwal = $this->Jadwal_model->get_jadwal_by_id($jadwal_id);

        // 1. Ambil data siswa dengan nilainya
        $students = $this->Nilai_mapel_model->get_siswa_with_nilai($jadwal_id, $jadwal->rombel_id);

        foreach ($students as &$s) {
            // Hitung rata-rata nilai sebagai parameter kemampuan (heterogen)
            $total_nilai = (int) $s['uh1'] + (int) $s['uh2'] + (int) $s['uts'] + (int) $s['uas'] +
                (int) $s['tugas1'] + (int) $s['tugas2'] + (int) $s['tugas3'] + (int) $s['tugas4'];
            $s['avg_score'] = $total_nilai / 8;
        }

        // 2. Pisahkan berdasarkan Jenis Kelamin untuk keseimbangan gender
        $males = array_values(array_filter($students, function ($s) {
            return strtolower($s['jk']) == 'l';
        }));
        $females = array_values(array_filter($students, function ($s) {
            return strtolower($s['jk']) == 'p';
        }));

        // 3. Urutkan berdasarkan nilai (Besar ke Kecil)
        usort($males, function ($a, $b) {
            return $b['avg_score'] <=> $a['avg_score'];
        });
        usort($females, function ($a, $b) {
            return $b['avg_score'] <=> $a['avg_score'];
        });

        // 4. Distribusi Heterogen menggunakan metode "Snake" (Ular)
        $groups_data = array_fill(0, $num_groups, []);

        // Bagi Laki-laki
        $curr = 0;
        $dir = 1;
        foreach ($males as $m) {
            $groups_data[$curr][] = $m;
            $curr += $dir;
            if ($curr >= $num_groups) {
                $curr = $num_groups - 1;
                $dir = -1;
            } elseif ($curr < 0) {
                $curr = 0;
                $dir = 1;
            }
        }

        // Bagi Perempuan (lanjutkan atau reset? Reset agar seimbang per kelompok)
        $curr = 0;
        $dir = 1;
        foreach ($females as $f) {
            $groups_data[$curr][] = $f;
            $curr += $dir;
            if ($curr >= $num_groups) {
                $curr = $num_groups - 1;
                $dir = -1;
            } elseif ($curr < 0) {
                $curr = 0;
                $dir = 1;
            }
        }

        // 5. Simpan ke Database
        $this->db->trans_start();
        $this->Kelompok_model->delete_all_by_jadwal($jadwal_id);

        for ($i = 0; $i < $num_groups; $i++) {
            if (empty($groups_data[$i]))
                continue;

            $group_id = $this->Kelompok_model->insert_kelompok([
                'jadwal_id' => $jadwal_id,
                'nama_kelompok' => 'Kelompok ' . ($i + 1),
                'keterangan' => 'Pembagian Heterogen Otomatis'
            ]);

            foreach ($groups_data[$i] as $student) {
                $this->Kelompok_model->insert_member([
                    'kelompok_id' => $group_id,
                    'siswa_nim' => $student['nim']
                ]);
            }
        }
        $this->db->trans_complete();

        $this->session->set_flashdata('success', 'Kelompok berhasil di-generate secara heterogen berdasarkan gender dan nilai.');
        redirect('akademik/kelompok/' . $jadwal_id);
    }

    public function hapus_semua_kelompok($jadwal_id)
    {
        $this->Kelompok_model->delete_all_by_jadwal($jadwal_id);
        $this->session->set_flashdata('success', 'Data kelompok berhasil dibersihkan.');
        redirect('akademik/kelompok/' . $jadwal_id);
    }

    public function simpan_nilai_kelompok()
    {
        $jadwal_id = $this->input->post('jadwal_id');
        $kelompok_id = $this->input->post('kelompok_id');
        $nilai = intval($this->input->post('nilai'));
        $target_kolom = $this->input->post('target_kolom'); // tugas1, tugas2, dll

        if (!$kelompok_id || !$target_kolom) {
            $this->session->set_flashdata('error', 'Parameter tidak lengkap');
            redirect('akademik/kelompok/' . $jadwal_id);
            return;
        }

        // 1. Update nilai di tabel kelompok
        $this->Kelompok_model->update_nilai_kelompok($kelompok_id, $nilai);

        // 2. Distribusikan nilai ke semua anggota kelompok di tabel nilai utama
        $members = $this->Kelompok_model->get_members($kelompok_id);
        foreach ($members as $m) {
            $data_nilai = [
                'jadwal_id' => $jadwal_id,
                'siswa_nim' => $m->nim,
                $target_kolom => $nilai
            ];
            $this->Nilai_mapel_model->simpan_nilai([$data_nilai]);
        }

        $this->session->set_flashdata('success', 'Nilai kelompok berhasil disimpan dan didistribusikan ke seluruh anggota.');
        redirect('akademik/kelompok/' . $jadwal_id);
    }

    public function tambah_kelompok_manual()
    {
        $jadwal_id = $this->input->post('jadwal_id');
        $nama = $this->input->post('nama_kelompok');

        if (!$nama) {
            $this->session->set_flashdata('error', 'Nama kelompok harus diisi');
            redirect('akademik/kelompok/' . $jadwal_id);
            return;
        }

        $this->Kelompok_model->insert_kelompok([
            'jadwal_id' => $jadwal_id,
            'nama_kelompok' => $nama,
            'keterangan' => 'Input Manual'
        ]);

        $this->session->set_flashdata('success', 'Kelompok berhasil ditambahkan secara manual.');
        redirect('akademik/kelompok/' . $jadwal_id);
    }

    public function hapus_satu_kelompok($kelompok_id, $jadwal_id)
    {
        $this->Kelompok_model->delete_kelompok($kelompok_id);
        $this->session->set_flashdata('success', 'Kelompok berhasil dihapus.');
        redirect('akademik/kelompok/' . $jadwal_id);
    }

    public function tambah_anggota_kelompok()
    {
        $jadwal_id = $this->input->post('jadwal_id');
        $kelompok_id = $this->input->post('kelompok_id');
        $siswa_nim = $this->input->post('siswa_nim'); // This will now be an array

        if (empty($siswa_nim)) {
            $this->session->set_flashdata('error', 'Pilih setidaknya satu siswa');
            redirect('akademik/kelompok/' . $jadwal_id);
            return;
        }

        $count = 0;
        foreach ($siswa_nim as $nim) {
            $this->Kelompok_model->insert_member([
                'kelompok_id' => $kelompok_id,
                'siswa_nim' => $nim
            ]);
            $count++;
        }

        $this->session->set_flashdata('success', $count . ' Anggota berhasil ditambahkan.');
        redirect('akademik/kelompok/' . $jadwal_id);
    }

    public function hapus_anggota_kelompok($kelompok_id, $siswa_nim, $jadwal_id)
    {
        $this->Kelompok_model->delete_member($kelompok_id, $siswa_nim);
        $this->session->set_flashdata('success', 'Anggota berhasil dikeluarkan dari kelompok.');
        redirect('akademik/kelompok/' . $jadwal_id);
    }

    /**
    * Upload and resize option image.
    * @param string $field Input name of the file field (e.g., 'opsi_a_foto')
    * @return string|null Uploaded file name or null on failure
    */
    private function _upload_option_image(string $field)
    {
        $config = [
            'upload_path'   => './assets/kuis/',
            'allowed_types' => 'jpg|jpeg|png|gif',
            'max_size'      => 2000, // KB
            'encrypt_name'  => TRUE,
        ];
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload($field)) {
            return NULL;
        }
        $uploadData = $this->upload->data();
        $fullPath   = $uploadData['full_path'];
        // Resize image to max 800x800 while keeping aspect ratio
        $this->load->library('image_lib');
        $resizeCfg = [
            'image_library'  => 'gd2',
            'source_image'   => $fullPath,
            'maintain_ratio' => TRUE,
            'width'          => 800,
            'height'         => 800,
            'quality'        => '75%',
        ];
        $this->image_lib->clear();
        $this->image_lib->initialize($resizeCfg);
        $this->image_lib->resize();
        $this->image_lib->clear();
        return $uploadData['file_name'];
    }

    /**
     * Halaman Rekap Laporan Dinas (ADMIN ONLY) - Per Mata Pelajaran
     */
    /**
     * Halaman Rekap Laporan Dinas (ADMIN ONLY) - Per Mata Pelajaran / PPP
     */
    public function laporan_dinas()
    {
        $level = $this->session->userdata('level');
        $current_role = $this->session->userdata('current_role') ?: $level;
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $is_admin = in_array($current_role, ['administrator', 'admin', 'superadmin']);

        if ($is_admin) {
            $this->db->order_by('guru_namalengkap', 'ASC');
            $data['guru_list'] = $this->db->get('tbl_guru')->result();
            $guru_id = $this->input->get('guru_id');
            $data['guru_id'] = $guru_id;
        } else {
            $guru_id = $this->session->userdata('guru_id');
            if (empty($guru_id)) {
                $nip = $this->session->userdata('username');
                $guru = $this->Guru_model->get_guru_by_nip($nip);
                if ($guru) {
                    $guru_id = is_array($guru) ? $guru['guru_id'] : $guru->guru_id;
                    $this->session->set_userdata('guru_id', $guru_id);
                }
            }
            $data['guru_id'] = $guru_id;
        }

        // Ambil semua rombel/kelas aktif
        $this->db->select('r.*, ta.tahun_ajaran');
        $this->db->from('tbl_rombel r');
        $this->db->join('tbl_tahunajaran ta', 'r.tahun_id = ta.tahun_id', 'left');

        if (!$is_admin || ($is_admin && !empty($guru_id) && $guru_id != 'semua')) {
            $this->db->join('tbl_jadwal j_filter', 'j_filter.rombel_id = r.rombel_id');
            $this->db->where('j_filter.guru_id', $guru_id);
            $this->db->group_by('r.rombel_id');
        }

        $this->db->where('ta.status', 'Aktif');
        $this->db->order_by('r.rombel_nama', 'ASC');
        $data['rombel_list'] = $this->db->get()->result();

        // Get filter inputs
        $rombel_id = $this->input->get('rombel_id');
        if (empty($rombel_id) && !empty($data['rombel_list'])) {
            $rombel_id = $data['rombel_list'][0]->rombel_id;
        }
        $data['rombel_id'] = $rombel_id;

        // Ambil list mata pelajaran / jadwal untuk rombel ini
        $data['mapel_list'] = [];
        if ($rombel_id == 'semua') {
            $this->db->select('j.id as jadwal_id, m.nama_mapel, g.guru_namalengkap, j.rombel_id, j.mapel_id, r.rombel_nama');
            $this->db->from('tbl_jadwal j');
            $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
            $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
            $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id', 'left');
            if (!$is_admin || ($is_admin && !empty($guru_id) && $guru_id != 'semua')) {
                $this->db->where('j.guru_id', $guru_id);
            }
            
            // Hanya ambil mapel untuk kelas yang aktif di tahun ajaran saat ini
            $all_active_rombel_ids = array_column($data['rombel_list'], 'rombel_id');
            if (!empty($all_active_rombel_ids)) {
                $this->db->where_in('j.rombel_id', $all_active_rombel_ids);
            } else {
                $this->db->where('1=0');
            }

            $this->db->not_like('m.nama_mapel', 'Pembiasaan Positif Pagi');


            $this->db->order_by('r.rombel_nama', 'ASC');
            $this->db->order_by('m.no_urut', 'ASC');
            $this->db->order_by('m.nama_mapel', 'ASC');
            $data['mapel_list'] = $this->db->get()->result();
        } elseif (!empty($rombel_id)) {
            $this->db->select('j.id as jadwal_id, m.nama_mapel, g.guru_namalengkap, j.rombel_id, j.mapel_id, r.rombel_nama');
            $this->db->from('tbl_jadwal j');
            $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
            $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
            $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id', 'left');
            $this->db->where('j.rombel_id', $rombel_id);
            if (!$is_admin || ($is_admin && !empty($guru_id) && $guru_id != 'semua')) {
                $this->db->where('j.guru_id', $guru_id);
            }
            $this->db->not_like('m.nama_mapel', 'Pembiasaan Positif Pagi');

            $this->db->order_by('m.no_urut', 'ASC');
            $this->db->order_by('m.nama_mapel', 'ASC');
            $data['mapel_list'] = $this->db->get()->result();
        }

        $jadwal_id = $this->input->get('jadwal_id');
        // Jika jadwal_id kosong atau tidak ada di list mapel Rombel ini, set default ke yang pertama
        $valid_jadwal = false;
        if ($jadwal_id == 'semua' || $rombel_id == 'semua') {
            $jadwal_id = 'semua';
            $valid_jadwal = true;
        } elseif (!empty($data['mapel_list'])) {
            foreach ($data['mapel_list'] as $m) {
                if ($m->jadwal_id == $jadwal_id) {
                    $valid_jadwal = true;
                    break;
                }
            }
            if (!$valid_jadwal) {
                $jadwal_id = $data['mapel_list'][0]->jadwal_id;
            }
        }
        $data['jadwal_id'] = $jadwal_id;

        $tab = $this->input->get('tab');
        if (empty($tab)) {
            $tab = 'absensi';
        }
        $data['tab'] = $tab;

        // Get Month and Year filters for absensi / ppp
        $bulan = $this->input->get('bulan') ?: date('m');
        $tahun = $this->input->get('tahun') ?: date('Y');
        $data['bulan'] = $bulan;
        $data['tahun'] = $tahun;

        $data['sekolah'] = $this->db->get('tbl_sekolah')->row();
        $data['siswa'] = [];
        $data['jadwal_info'] = null;

        if ($tab == 'ppp') {
            if (!empty($rombel_id)) {
                $target_month = $tahun . '-' . sprintf('%02d', $bulan);

                $this->db->select("s.nim, s.nama, s.jenis_kelamin as jk, r.rombel_nama as kelas,
                    SUM(CASE WHEN a.status = 'Hadir' THEN 1 ELSE 0 END) as total_hadir,
                    SUM(CASE WHEN a.status = 'Tidak Hadir' THEN 1 ELSE 0 END) as total_tidak_hadir,
                    COUNT(a.id) as total_sesi", FALSE);
                $this->db->from('tbl_siswa s');
                $this->db->join('tbl_rombel r', 's.rombel_id = r.rombel_id', 'left');
                $this->db->join('tbl_absensi_ppp a', "s.nim = a.siswa_nim AND a.tanggal LIKE '{$target_month}-%'", 'left', FALSE);
                
                if ($rombel_id == 'semua') {
                    $all_rombel_ids = array_column($data['rombel_list'], 'rombel_id');
                    if (!empty($all_rombel_ids)) {
                        $this->db->where_in('s.rombel_id', $all_rombel_ids);
                    }
                    $rombel_nama_label = 'Semua Kelas';
                } else {
                    $this->db->where('s.rombel_id', $rombel_id);
                    $rombel_nama_label = 'Kelas';
                    if (!empty($data['rombel_list'])) {
                        foreach ($data['rombel_list'] as $r_item) {
                            if ($r_item->rombel_id == $rombel_id) {
                                $rombel_nama_label = $r_item->rombel_nama;
                                break;
                            }
                        }
                    }
                }
                
                $this->db->where('s.status', '1');
                $this->db->group_by('s.nim');
                $this->db->order_by('r.rombel_nama', 'ASC');
                $this->db->order_by('s.nama', 'ASC');
                $data['siswa'] = $this->db->get()->result_array();

                $data['jadwal_info'] = (object)[
                    'nama_mapel' => 'Pembiasaan Positif Pagi (PPP)',
                    'rombel_nama' => $rombel_nama_label,
                    'guru_namalengkap' => 'Koordinator PPP'
                ];
            }
        } else {
            if (!empty($jadwal_id)) {
                if ($jadwal_id == 'semua') {
                    $semua_siswa = [];
                    if ($tab == 'absensi') {
                        $this->load->model('Absensi_mapel_model');
                        foreach ($data['mapel_list'] as $m) {
                            $siswa_mapel = $this->Absensi_mapel_model->get_rekap_absensi($m->jadwal_id, $m->rombel_id, $m->mapel_id);
                            foreach ($siswa_mapel as &$sm) {
                                $sm['nama_mapel'] = $m->nama_mapel;
                                $sm['rombel_nama'] = $m->rombel_nama;
                            }
                            $semua_siswa = array_merge($semua_siswa, $siswa_mapel);
                        }
                    } else {
                        $this->load->model('Nilai_mapel_model');
                        foreach ($data['mapel_list'] as $m) {
                            $siswa_mapel = $this->Nilai_mapel_model->get_siswa_with_nilai($m->jadwal_id, $m->rombel_id);
                            foreach ($siswa_mapel as &$sm) {
                                $sm['nama_mapel'] = $m->nama_mapel;
                                $sm['rombel_nama'] = $m->rombel_nama;
                                $sm['kelas'] = $m->rombel_nama;
                            }
                            $semua_siswa = array_merge($semua_siswa, $siswa_mapel);
                        }
                    }
                    $data['siswa'] = $semua_siswa;
                    
                    $guru_nip = '';
                    $guru_nama = $this->session->userdata('nama');
                    
                    if ($this->session->userdata('level') == 'guru') {
                        $this->db->select('guru_nip, guru_namalengkap');
                        $this->db->where('guru_id', $this->session->userdata('guru_id'));
                        $guru = $this->db->get('tbl_guru')->row();
                        if ($guru) {
                            $guru_nip = $guru->guru_nip;
                            $guru_nama = $guru->guru_namalengkap;
                        }
                    } elseif ($this->session->userdata('level') == 'administrator') {
                        if (!empty($guru_id) && $guru_id != 'semua') {
                            $this->db->select('guru_nip, guru_namalengkap');
                            $this->db->where('guru_id', $guru_id);
                            $guru = $this->db->get('tbl_guru')->row();
                            if ($guru) {
                                $guru_nip = $guru->guru_nip;
                                $guru_nama = $guru->guru_namalengkap;
                            }
                        } else {
                            $guru_nama = 'Semua Guru (Administrator)';
                        }
                    }

                    $data['jadwal_info'] = (object)[
                        'nama_mapel' => 'Semua Mata Pelajaran',
                        'rombel_nama' => 'Semua Kelas',
                        'guru_namalengkap' => $guru_nama,
                        'guru_nip' => $guru_nip,
                        'bobot_tugas' => 30, 'bobot_uh' => 30, 'bobot_ujian' => 40, 'bobot_sikap' => 0,
                        'jumlah_tugas' => 4, 'jumlah_uh' => 2
                    ];
                } else {
                    // Ambil detail info jadwal
                    $this->db->select('j.*, m.nama_mapel, r.rombel_nama, g.guru_namalengkap, g.guru_nip');
                    $this->db->from('tbl_jadwal j');
                    $this->db->join('tbl_mapel m', 'j.mapel_id = m.id');
                    $this->db->join('tbl_rombel r', 'j.rombel_id = r.rombel_id');
                    $this->db->join('tbl_guru g', 'j.guru_id = g.guru_id', 'left');
                    $this->db->where('j.id', $jadwal_id);
                    $data['jadwal_info'] = $this->db->get()->row();

                    if ($tab == 'absensi') {
                        // Fetch subject-based attendance recap
                        $this->load->model('Absensi_mapel_model');
                        $data['siswa'] = $this->Absensi_mapel_model->get_rekap_absensi($jadwal_id, $rombel_id, $data['jadwal_info']->mapel_id);
                    } else {
                        // Fetch subject-based grades recap
                        $this->load->model('Nilai_mapel_model');
                        $data['siswa'] = $this->Nilai_mapel_model->get_siswa_with_nilai($jadwal_id, $rombel_id);
                    }
                }
            }
        }

        // Handle Excel Export trigger
        $export = $this->input->get('export');
        if ($export == 'excel') {
            $mapel_name = $data['jadwal_info'] ? $data['jadwal_info']->nama_mapel : 'Mapel';
            $rombel_name = $data['jadwal_info'] ? $data['jadwal_info']->rombel_nama : 'Kelas';
            $filename = "Rekap_" . ($tab == 'absensi' ? "Absen" : ($tab == 'ppp' ? "PPP" : "Nilai")) . "_" . str_replace(' ', '_', $mapel_name) . "_" . str_replace(' ', '_', $rombel_name) . ".xls";
            header("Content-type: application/vnd-ms-excel");
            header("Content-Disposition: attachment; filename=$filename");
            header("Pragma: no-cache");
            header("Expires: 0");
            $this->load->view('akademik/excel_laporan_dinas', $data);
            return;
        } elseif ($export == 'print') {
            $this->load->view('akademik/print_laporan_dinas', $data);
            return;
        }

        $this->load->view('head', $data);
        $this->load->view('akademik/laporan_dinas', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Cetak PDF / Print Rekap Laporan Dinas (ADMIN ONLY)
     */
    public function print_laporan_dinas()
    {
        $_GET['export'] = 'print';
        $this->laporan_dinas();
    }

    /**
     * Export Hasil Kuis Siswa Umum / Eksternal ke File Excel (.xlsx)
     */
    public function export_hasil_umum_excel($kuis_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $kuis = $this->Kuis_model->get_kuis_by_id($kuis_id);
        if (!$kuis) {
            redirect('akademik/jadwal');
            return;
        }

        $hasil_umum = $this->Kuis_model->get_hasil_peserta_umum_by_kuis($kuis_id);

        require_once APPPATH . 'third_party/SimpleXLSXGen.php';

        $data_excel = [
            ['<b>REKAPITULASI NILAI KUIS SISWA UMUM / EKSTERNAL</b>'],
            ['<b>SMAN 4 TASIKMALAYA</b>'],
            ['Kuis: ' . $kuis->judul],
            ['Tanggal Export: ' . date('d/m/Y H:i') . ' WIB'],
            [],
            ['Peringkat', 'Nomor Peserta', 'Nama Lengkap', 'Asal Sekolah / Instansi', 'No. WhatsApp', 'Email', 'Jawaban Benar', 'Skor Akhir', 'Status', 'Waktu Mulai', 'Waktu Selesai']
        ];

        $rank = 1;
        foreach ($hasil_umum as $h) {
            $data_excel[] = [
                $rank++,
                $h->nomor_peserta,
                $h->nama_lengkap,
                $h->asal_sekolah,
                $h->no_wa,
                $h->email ?: '-',
                $h->jawaban_benar ?? 0,
                (float)($h->skor ?? 0),
                ucfirst($h->status ?? 'Belum'),
                !empty($h->waktu_mulai) ? date('d/m/Y H:i', strtotime($h->waktu_mulai)) : '-',
                !empty($h->waktu_selesai) ? date('d/m/Y H:i', strtotime($h->waktu_selesai)) : '-'
            ];
        }

        $filename = 'Hasil_Kuis_Umum_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $kuis->judul) . '_' . date('Ymd_His') . '.xlsx';
        SimpleXLSXGen::fromArray($data_excel)->downloadAs($filename);
        exit;
    }

    /**
     * Hapus Data Peserta Umum & Hasil Ujiannya
     */
    public function hapus_peserta_umum($peserta_id, $kuis_id)
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
            return;
        }

        $peserta = $this->Kuis_model->get_peserta_umum_by_id($peserta_id);
        if ($peserta) {
            $this->db->where('kuis_id', (int)$kuis_id)
                     ->where('siswa_nim', $peserta->nomor_peserta)
                     ->delete('tbl_kuis_hasil');

            $this->db->delete('tbl_kuis_peserta_umum', ['id' => (int)$peserta_id]);
            $this->session->set_flashdata('success', 'Data peserta ' . htmlspecialchars($peserta->nama_lengkap) . ' berhasil dihapus.');
        }

        redirect('akademik/lihat_hasil_kuis/' . $kuis_id);
    }
}
