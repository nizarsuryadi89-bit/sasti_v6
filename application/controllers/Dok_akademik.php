<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller Administrasi Guru: CP, TP & ATP (Referensi Kemendikdasmen)
 * URL: /dok_akademik
 */
class Dok_akademik extends CI_Controller
{
    protected $is_admin_kurikulum = false;
    protected $guru_id = 0;

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');

        if (!$this->session->userdata('username') && !$this->session->userdata('user_id')) {
            redirect('auth');
            return;
        }

        $this->load->model('Dok_akademik_model');
        $this->load->model('Sekolah_model');
        $this->load->helper(['url', 'form']);

        $this->Dok_akademik_model->ensure_menu_registered();

        $level = strtolower((string) $this->session->userdata('level'));
        $current_role = strtolower((string) ($this->session->userdata('current_role') ?: $level));
        $roles = array_map('strtolower', (array) ($this->session->userdata('roles') ?: []));
        $allowed = ['administrator', 'superadmin', 'admin', 'kurikulum', 'wakasek', 'operator', 'kepsek'];

        if (in_array($level, $allowed, true) || in_array($current_role, $allowed, true) || !empty(array_intersect($roles, $allowed))) {
            $this->is_admin_kurikulum = true;
        }

        if ($this->session->userdata('guru_id')) {
            $this->guru_id = (int) $this->session->userdata('guru_id');
        } else {
            $username = (string) $this->session->userdata('username');
            if ($username !== '') {
                $guru_row = $this->db->where('guru_nip', $username)->get('tbl_guru')->row();
                if ($guru_row) {
                    $this->guru_id = (int) $guru_row->guru_id;
                    $this->session->set_userdata('guru_id', $this->guru_id);
                }
            }
        }

        // Auto-seed referensi Kementerian pada kunjungan pertama jika tbl_cp masih kosong
        if ($this->db->table_exists('tbl_cp') && (int) $this->db->count_all('tbl_cp') === 0) {
            $this->Dok_akademik_model->seed_kemendikdasmen_defaults();
        }
    }

    public function index()
    {
        $mapel_id = $this->input->get('mapel_id', TRUE);
        $fase = $this->input->get('fase', TRUE);
        $sumber_mode = $this->input->get('sumber', TRUE) ?: 'semua';

        $username = (string) $this->session->userdata('username');
        $mapels = $this->Dok_akademik_model->get_mapel_list($username, $this->is_admin_kurikulum);

        $bagan = $this->Dok_akademik_model->get_bagan_struktur(
            $mapel_id ? (int) $mapel_id : null,
            $fase ?: null,
            $sumber_mode,
            $this->guru_id
        );

        $total_cp = count($bagan);
        $total_atp = 0;
        $total_tp = 0;
        foreach ($bagan as $cp) {
            $total_atp += count($cp->atps);
            foreach ($cp->atps as $atp) {
                $total_tp += count($atp->tps);
            }
            $total_tp += count($cp->orphan_tps);
        }

        $data = [
            'title'              => 'Administrasi Guru: CP, TP & ATP (Kemendikdasmen)',
            'is_admin_kurikulum' => $this->is_admin_kurikulum,
            'guru_id'            => $this->guru_id,
            'mapels'             => $mapels,
            'bagan'              => $bagan,
            'filter_mapel_id'    => $mapel_id,
            'filter_fase'        => $fase,
            'filter_sumber'      => $sumber_mode,
            'stats'              => [
                'cp'  => $total_cp,
                'atp' => $total_atp,
                'tp'  => $total_tp,
            ],
        ];

        $this->load->view('head', $data);
        $this->load->view('dok_akademik/index', $data);
        $this->load->view('footer', $data);
    }

    public function sync_kementerian()
    {
        $res = $this->Dok_akademik_model->seed_kemendikdasmen_defaults();
        $this->session->set_flashdata(
            'success',
            "Sinkronisasi Referensi Kemendikdasmen selesai ({$res['matched_mapel']} mapel cocok): +{$res['cp']} CP, +{$res['atp']} ATP, +{$res['tp']} TP baru ditambahkan."
        );
        redirect('dok_akademik');
    }

    public function adopsi_cp($cp_id)
    {
        if ($this->guru_id <= 0) {
            $this->session->set_flashdata('error', 'Akun Anda belum terhubung dengan data Guru (NIP) untuk menyalin perangkat ajar pribadi.');
            redirect('dok_akademik');
            return;
        }

        $new_id = $this->Dok_akademik_model->adopt_cp_for_guru((int) $cp_id, $this->guru_id);
        if ($new_id) {
            $this->session->set_flashdata('success', 'CP beserta ATP & TP turunannya berhasil disalin ke perangkat pribadi Anda untuk disesuaikan.');
            redirect('dok_akademik?sumber=pribadi');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyalin CP.');
            redirect('dok_akademik');
        }
    }

    public function simpan_cp()
    {
        if ($this->input->method() !== 'post') {
            redirect('dok_akademik');
            return;
        }

        $id = (int) $this->input->post('id');
        $mapel_id = (int) $this->input->post('mapel_id');
        $fase = trim((string) $this->input->post('fase', TRUE)) ?: 'Fase E';
        $elemen = trim((string) $this->input->post('elemen', TRUE));
        $deskripsi_cp = trim((string) $this->input->post('deskripsi_cp', TRUE));
        $sumber = trim((string) $this->input->post('sumber', TRUE)) ?: ($this->is_admin_kurikulum ? 'Kementerian' : 'Adopsi Guru');

        if ($mapel_id <= 0 || $elemen === '' || $deskripsi_cp === '') {
            $this->session->set_flashdata('error', 'Mata Pelajaran, Elemen, dan Deskripsi CP wajib diisi.');
            redirect('dok_akademik');
            return;
        }

        $payload = [
            'mapel_id'           => $mapel_id,
            'fase'               => $fase,
            'elemen'             => $elemen,
            'deskripsi_cp'       => $deskripsi_cp,
            'sumber'             => $sumber,
            'referensi_regulasi' => trim((string) $this->input->post('referensi_regulasi', TRUE)) ?: 'Kurikulum Merdeka (BSKAP)',
        ];

        if ($id > 0) {
            $this->Dok_akademik_model->update_cp($id, $payload);
            $this->session->set_flashdata('success', 'Capaian Pembelajaran (CP) berhasil diperbarui.');
        } else {
            $payload['guru_id'] = ($sumber === 'Kementerian' && $this->is_admin_kurikulum) ? 0 : $this->guru_id;
            $this->Dok_akademik_model->insert_cp($payload);
            $this->session->set_flashdata('success', 'Capaian Pembelajaran (CP) baru berhasil ditambahkan.');
        }

        redirect('dok_akademik?mapel_id=' . $mapel_id);
    }

    public function hapus_cp($id)
    {
        $id = (int) $id;
        $cp = $this->Dok_akademik_model->get_cp_by_id($id);
        if (!$cp) {
            redirect('dok_akademik');
            return;
        }
        if (!$this->is_admin_kurikulum && (int) $cp->guru_id !== $this->guru_id) {
            $this->session->set_flashdata('error', 'Anda hanya dapat menghapus CP milik Anda sendiri.');
            redirect('dok_akademik');
            return;
        }
        $this->db->where('cp_id', $id)->delete('tbl_tp');
        $this->db->where('cp_id', $id)->delete('tbl_atp');
        $this->Dok_akademik_model->delete_cp($id);
        $this->session->set_flashdata('success', 'CP beserta ATP & TP turunannya berhasil dihapus.');
        redirect('dok_akademik');
    }

    public function simpan_atp()
    {
        if ($this->input->method() !== 'post') {
            redirect('dok_akademik');
            return;
        }

        $id = (int) $this->input->post('id');
        $cp_id = (int) $this->input->post('cp_id');
        $cp = $this->Dok_akademik_model->get_cp_by_id($cp_id);
        $mapel_id = $cp ? (int) $cp->mapel_id : (int) $this->input->post('mapel_id');

        $payload = [
            'cp_id'              => $cp_id > 0 ? $cp_id : null,
            'mapel_id'           => $mapel_id,
            'kode_atp'           => trim((string) $this->input->post('kode_atp', TRUE)),
            'materi_pokok'       => trim((string) $this->input->post('materi_pokok', TRUE)),
            'alur_pembelajaran'  => trim((string) $this->input->post('alur_pembelajaran', TRUE)),
            'alokasi_waktu'      => trim((string) $this->input->post('alokasi_waktu', TRUE)),
            'kelas'              => trim((string) $this->input->post('kelas', TRUE)) ?: 'X',
            'semester'           => trim((string) $this->input->post('semester', TRUE)) ?: '1',
            'sumber'             => ($cp && !empty($cp->sumber)) ? $cp->sumber : 'Kementerian',
        ];

        if ($id > 0) {
            $this->Dok_akademik_model->update_atp($id, $payload);
            $this->session->set_flashdata('success', 'Alur Tujuan Pembelajaran (ATP) berhasil diperbarui.');
        } else {
            $payload['guru_id'] = ($cp && (int) $cp->guru_id === 0 && $this->is_admin_kurikulum) ? 0 : $this->guru_id;
            $this->Dok_akademik_model->insert_atp($payload);
            $this->session->set_flashdata('success', 'Alur Tujuan Pembelajaran (ATP) baru berhasil ditambahkan.');
        }

        redirect('dok_akademik?mapel_id=' . $mapel_id);
    }

    public function hapus_atp($id)
    {
        $id = (int) $id;
        $atp = $this->Dok_akademik_model->get_atp_by_id($id);
        if (!$atp) {
            redirect('dok_akademik');
            return;
        }
        if (!$this->is_admin_kurikulum && (int) $atp->guru_id !== $this->guru_id) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin menghapus ATP ini.');
            redirect('dok_akademik');
            return;
        }
        $this->db->where('atp_id', $id)->delete('tbl_tp');
        $this->Dok_akademik_model->delete_atp($id);
        $this->session->set_flashdata('success', 'ATP beserta TP di dalamnya berhasil dihapus.');
        redirect('dok_akademik?mapel_id=' . $atp->mapel_id);
    }

    public function simpan_tp()
    {
        if ($this->input->method() !== 'post') {
            redirect('dok_akademik');
            return;
        }

        $id = (int) $this->input->post('id');
        $atp_id = (int) $this->input->post('atp_id');
        $atp = $atp_id > 0 ? $this->Dok_akademik_model->get_atp_by_id($atp_id) : null;
        $cp_id = $atp ? (int) $atp->cp_id : (int) $this->input->post('cp_id');
        $mapel_id = $atp ? (int) $atp->mapel_id : (int) $this->input->post('mapel_id');

        $payload = [
            'cp_id'                  => $cp_id > 0 ? $cp_id : null,
            'atp_id'                 => $atp_id > 0 ? $atp_id : null,
            'mapel_id'               => $mapel_id,
            'kode_tp'                => trim((string) $this->input->post('kode_tp', TRUE)),
            'deskripsi_tp'           => trim((string) $this->input->post('deskripsi_tp', TRUE)),
            'indikator_ketercapaian' => trim((string) $this->input->post('indikator_ketercapaian', TRUE)),
            'kelas'                  => trim((string) $this->input->post('kelas', TRUE)) ?: ($atp ? $atp->kelas : 'X'),
            'semester'               => trim((string) $this->input->post('semester', TRUE)) ?: ($atp ? $atp->semester : '1'),
            'sumber'                 => ($atp && !empty($atp->sumber)) ? $atp->sumber : 'Kementerian',
        ];

        if ($id > 0) {
            $this->Dok_akademik_model->update_tp($id, $payload);
            $this->session->set_flashdata('success', 'Tujuan Pembelajaran (TP) berhasil diperbarui.');
        } else {
            $payload['guru_id'] = ($atp && (int) $atp->guru_id === 0 && $this->is_admin_kurikulum) ? 0 : $this->guru_id;
            $this->Dok_akademik_model->insert_tp($payload);
            $this->session->set_flashdata('success', 'Tujuan Pembelajaran (TP) baru berhasil ditambahkan.');
        }

        redirect('dok_akademik?mapel_id=' . $mapel_id);
    }

    public function hapus_tp($id)
    {
        $id = (int) $id;
        $tp = $this->Dok_akademik_model->get_tp_by_id($id);
        if (!$tp) {
            redirect('dok_akademik');
            return;
        }
        if (!$this->is_admin_kurikulum && (int) $tp->guru_id !== $this->guru_id) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki izin menghapus TP ini.');
            redirect('dok_akademik');
            return;
        }
        $this->Dok_akademik_model->delete_tp($id);
        $this->session->set_flashdata('success', 'TP berhasil dihapus.');
        redirect('dok_akademik?mapel_id=' . $tp->mapel_id);
    }

    public function cetak()
    {
        $mapel_id = $this->input->get('mapel_id', TRUE);
        $fase = $this->input->get('fase', TRUE);
        $sumber_mode = $this->input->get('sumber', TRUE) ?: 'semua';

        $q = $this->Sekolah_model->get_sekolah_data();
        $sekolah = ($q && $q->num_rows() > 0) ? $q->row() : (object) $this->Sekolah_model->get_sekolah_data_default();

        $data = [
            'sekolah'       => $sekolah,
            'bagan'         => $this->Dok_akademik_model->get_bagan_struktur($mapel_id ? (int) $mapel_id : null, $fase ?: null, $sumber_mode, $this->guru_id),
            'filter_fase'   => $fase,
            'filter_sumber' => $sumber_mode,
        ];

        $this->load->view('dok_akademik/cetak', $data);
    }
}
