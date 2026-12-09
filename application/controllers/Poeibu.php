<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Poeibu extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }
        $this->load->model('Poeibu_model');
        date_default_timezone_set('Asia/Jakarta');
    }

    private function _is_poeibu_admin()
    {
        $roles = [
            strtolower((string) $this->session->userdata('level')),
            strtolower((string) $this->session->userdata('current_role'))
        ];
        return (bool) array_intersect($roles, ['admin', 'superadmin', 'administrator']);
    }

    private function _can_manage_penyaluran()
    {
        return $this->_is_poeibu_admin() || $this->_has_direct_poeibu_grant();
    }

    private function _can_manage_pemasukan()
    {
        // Direct Poe Ibu grants are full access within this module; they do not
        // change the account's global role in the rest of the application.
        return $this->_is_poeibu_admin() || $this->_has_direct_poeibu_grant();
    }

    private function _has_direct_poeibu_grant()
    {
        $user_id = (string) $this->session->userdata('user_id');
        $username = (string) $this->session->userdata('username');
        if ($user_id === '' && $username === '') {
            return false;
        }

        $has_grant = function ($url, $akses_users) use ($user_id, $username) {
            $path = trim((string) parse_url((string) $url, PHP_URL_PATH), '/');
            $segments = array_values(array_filter(explode('/', strtolower($path)), 'strlen'));
            $segments = array_values(array_filter($segments, function ($segment) {
                return $segment !== 'index.php';
            }));
            if (!in_array('poeibu', $segments, true)) {
                return false;
            }

            $grants = array_filter(array_map('trim', explode(',', (string) $akses_users)), 'strlen');
            return ($user_id !== '' && in_array($user_id, $grants, true))
                || ($username !== '' && in_array($username, $grants, true));
        };

        if ($this->db->table_exists('tbl_menu') && $this->db->field_exists('akses_users', 'tbl_menu')) {
            $menus = $this->db->select('url, akses_users')->where('is_active', 1)->get('tbl_menu')->result();
            foreach ($menus as $menu) {
                if ($has_grant($menu->url, $menu->akses_users)) return true;
            }
        }

        if ($this->db->table_exists('tbl_submenu') && $this->db->field_exists('akses_users', 'tbl_submenu')) {
            $submenus = $this->db->select('sm.url, sm.akses_users')
                ->from('tbl_submenu sm')
                ->join('tbl_menu m', 'm.id = sm.menu_id', 'inner')
                ->where('m.is_active', 1)
                ->where('sm.is_active', 1)
                ->get()->result();
            foreach ($submenus as $submenu) {
                if ($has_grant($submenu->url, $submenu->akses_users)) return true;
            }
        }

        return false;
    }

    public function index()
    {
        $tgl_awal = $this->input->get('tgl_awal') ?: date('Y-m-01');
        $tgl_akhir = $this->input->get('tgl_akhir') ?: date('Y-m-d');
        $rombel_id = $this->input->get('rombel_id') ? (int) $this->input->get('rombel_id') : null;

        if ($tgl_awal > $tgl_akhir) {
            $tmp = $tgl_awal;
            $tgl_awal = $tgl_akhir;
            $tgl_akhir = $tmp;
        }

        $data['tgl_awal']              = $tgl_awal;
        $data['tgl_akhir']             = $tgl_akhir;
        $data['rombel_id']             = $rombel_id;
        $data['rombel_list']           = $this->Poeibu_model->get_all_rombel();
        $data['ringkasan']             = $this->Poeibu_model->get_ringkasan_kas($tgl_awal, $tgl_akhir, $rombel_id);
        $data['rekap_kelas']           = $this->Poeibu_model->get_rekap_per_kelas($tgl_awal, $tgl_akhir, $rombel_id);
        $data['rekap_harian']          = $this->Poeibu_model->get_rekap_harian($tgl_awal, $tgl_akhir, $rombel_id);
        $data['riwayat_kelas']         = $this->Poeibu_model->get_riwayat_setoran_kelas($tgl_awal, $tgl_akhir, $rombel_id, 500);
        $data['penyaluran']            = $this->Poeibu_model->get_penyaluran($tgl_awal, $tgl_akhir);
        $data['rekap_kategori']        = $this->Poeibu_model->get_rekap_penggunaan_per_kategori($tgl_awal, $tgl_akhir);
        $data['buku_kas']              = $this->Poeibu_model->get_buku_kas_saldo($tgl_awal, $tgl_akhir, $rombel_id);
        $data['can_manage_penyaluran'] = $this->_can_manage_penyaluran();
        $data['can_manage_pemasukan']  = $this->_can_manage_pemasukan();

        $this->load->view('head', $data);
        $this->load->view('poeibu/index', $data);
        $this->load->view('footer');
    }

    public function simpan_penyaluran()
    {
        if (!$this->_can_manage_penyaluran()) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses untuk mencatat penggunaan dana Poe Ibu.');
            redirect('poeibu');
            return;
        }

        $edit_id  = (int) $this->input->post('edit_id');
        $tanggal  = trim((string) $this->input->post('tanggal')) ?: date('Y-m-d');
        $kategori = trim((string) $this->input->post('kategori', true)) ?: 'Pendidikan';
        $penerima = trim((string) $this->input->post('penerima', true));
        $uraian   = trim((string) $this->input->post('uraian', true));
        $nominal  = (int) preg_replace('/[^0-9]/', '', (string) $this->input->post('nominal'));
        $redirect_qs = '?tgl_awal=' . urlencode($this->input->post('filter_tgl_awal') ?: date('Y-m-01'))
            . '&tgl_akhir=' . urlencode($this->input->post('filter_tgl_akhir') ?: date('Y-m-d'))
            . ($this->input->post('filter_rombel_id') ? '&rombel_id=' . (int) $this->input->post('filter_rombel_id') : '');

        if ($penerima === '' || $nominal <= 0) {
            $this->session->set_flashdata('error', 'Nama penerima/tujuan penggunaan dan nominal wajib diisi dengan benar.');
            redirect('poeibu' . $redirect_qs);
            return;
        }

        $ringkasan = $this->Poeibu_model->get_ringkasan_kas();
        $saldo_tersedia = (int) ($ringkasan['saldo_kas'] ?? 0);
        if ($edit_id > 0) {
            $old = $this->db->where('id', $edit_id)->get('tbl_poeibu_penyaluran')->row_array();
            if ($old) {
                $saldo_tersedia += (int) $old['nominal'];
            }
        }
        if ($nominal > $saldo_tersedia) {
            $this->session->set_flashdata('error', 'Saldo kas Poe Ibu tidak mencukupi (Saldo tersedia: Rp ' . number_format($saldo_tersedia, 0, ',', '.') . ').');
            redirect('poeibu' . $redirect_qs);
            return;
        }

        $dicatat_oleh = (string) ($this->session->userdata('nama') ?: $this->session->userdata('username'));
        $payload = [
            'tanggal'      => $tanggal,
            'kategori'     => $kategori,
            'penerima'     => $penerima,
            'uraian'       => $uraian,
            'nominal'      => $nominal,
            'dicatat_oleh' => $dicatat_oleh,
        ];

        $ok = $edit_id > 0
            ? $this->Poeibu_model->update_penyaluran($edit_id, $payload)
            : $this->Poeibu_model->simpan_penyaluran($payload);

        if ($ok) {
            $this->session->set_flashdata('success', $edit_id > 0 ? 'Data penggunaan dana Poe Ibu berhasil diperbarui.' : 'Penggunaan dana Gerakan Poe Ibu berhasil dicatat.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data penggunaan dana.');
        }

        redirect('poeibu' . $redirect_qs);
    }

    public function hapus_penyaluran($id)
    {
        if (!$this->_can_manage_penyaluran()) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses.');
            redirect('poeibu');
            return;
        }

        $this->Poeibu_model->hapus_penyaluran((int) $id);
        $this->session->set_flashdata('success', 'Data penggunaan dana berhasil dihapus dan saldo otomatis disesuaikan.');
        redirect('poeibu');
    }

    public function simpan_pemasukan()
    {
        $edit_id      = (int) $this->input->post('edit_id');
        $can_manage_pemasukan = $this->_can_manage_pemasukan();
        $existing     = $edit_id > 0 ? $this->db->where('id', $edit_id)->get('tbl_poeibu_kelas')->row() : null;
        $existing_source = $existing && !empty($existing->sumber_input) ? strtolower((string) $existing->sumber_input) : 'ppp';
        if (!$can_manage_pemasukan) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses untuk menambah atau mengubah pemasukan Poe Ibu.');
            redirect('poeibu');
            return;
        }

        $sumber_input = trim((string) $this->input->post('sumber_input', true));
        if (!in_array($sumber_input, ['manual_admin', 'saldo_awal'], true)) {
            $sumber_input = 'manual_admin';
        }
        $tanggal   = trim((string) $this->input->post('tanggal')) ?: date('Y-m-d');
        $rombel_id = $sumber_input === 'saldo_awal' ? 0 : (int) $this->input->post('rombel_id');
        $jml_siswa = $sumber_input === 'saldo_awal' ? 0 : max(0, (int) $this->input->post('jumlah_siswa_ikut'));

        if ($edit_id > 0 && $existing_source === 'ppp') {
            // Preserve the original source when an authorized Poe Ibu editor updates a PPP deposit.
            $sumber_input = 'ppp';
        }
        $nominal   = (int) preg_replace('/[^0-9]/', '', (string) $this->input->post('total_nominal'));
        $ket       = trim((string) $this->input->post('keterangan', true));

        $redirect_qs = '?tgl_awal=' . urlencode($this->input->post('filter_tgl_awal') ?: date('Y-m-01'))
            . '&tgl_akhir=' . urlencode($this->input->post('filter_tgl_akhir') ?: date('Y-m-d'))
            . ($this->input->post('filter_rombel_id') ? '&rombel_id=' . (int) $this->input->post('filter_rombel_id') : '');

        if ($sumber_input === 'manual_admin' && $rombel_id <= 0) {
            $this->session->set_flashdata('error', 'Silakan pilih kelas untuk setoran susulan.');
            redirect('poeibu' . $redirect_qs);
            return;
        }
        if ($nominal <= 0) {
            $this->session->set_flashdata('error', 'Nominal pemasukan / saldo harus lebih dari Rp 0.');
            redirect('poeibu' . $redirect_qs);
            return;
        }

        if ($ket === '') {
            $ket = $sumber_input === 'saldo_awal'
                ? 'Saldo awal / kas eksisting sebelum sistem'
                : ($sumber_input === 'ppp' ? (string) ($existing->keterangan ?? 'Akumulasi Sukarela Poe Ibu saat PPP') : 'Input susulan kelas oleh admin (lupa input saat PPP)');
        }

        $dicatat_oleh = (string) ($this->session->userdata('nama') ?: $this->session->userdata('username'));
        $payload = [
            'rombel_id'         => $rombel_id,
            'tanggal'           => $tanggal,
            'jumlah_siswa_ikut' => $jml_siswa,
            'total_nominal'     => $nominal,
            'sumber_input'      => $sumber_input,
            'dicatat_oleh'      => $dicatat_oleh,
            'keterangan'        => $ket,
        ];

        if ($edit_id > 0) {
            $ok = $this->Poeibu_model->update_pemasukan_manual($edit_id, $payload);
        } else {
            $payload['jadwal_id'] = 0;
            $payload['guru_id'] = (int) ($this->session->userdata('guru_id') ?: 0);
            $ok = $this->Poeibu_model->simpan_pemasukan_manual($payload);
        }

        if ($ok) {
            $label = $sumber_input === 'saldo_awal' ? 'Saldo awal / kas eksisting' : ($sumber_input === 'ppp' ? 'Setoran PPP' : 'Pemasukan susulan kelas');
            $this->session->set_flashdata('success', $label . ' sebesar Rp ' . number_format($nominal, 0, ',', '.') . ' berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data pemasukan.');
        }
        redirect('poeibu' . $redirect_qs);
    }

    public function hapus_pemasukan($id)
    {
        if (!$this->_can_manage_pemasukan()) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki hak akses untuk menghapus pemasukan/setoran Poe Ibu.');
            redirect('poeibu');
            return;
        }

        $this->Poeibu_model->hapus_pemasukan((int) $id);
        $this->session->set_flashdata('success', 'Data pemasukan / setoran berhasil dihapus dan saldo diperbarui.');
        redirect('poeibu');
    }

    public function export_csv()
    {
        $tgl_awal  = $this->input->get('tgl_awal') ?: date('Y-m-01');
        $tgl_akhir = $this->input->get('tgl_akhir') ?: date('Y-m-d');
        $rombel_id = $this->input->get('rombel_id') ? (int) $this->input->get('rombel_id') : null;

        $rows = $this->Poeibu_model->get_riwayat_setoran_kelas($tgl_awal, $tgl_akhir, $rombel_id, 0);

        $filename = 'laporan_akumulasi_poe_ibu_' . $tgl_awal . '_sd_' . $tgl_akhir . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($out, ['No', 'Tanggal', 'Kelas', 'Jumlah Siswa Ikut', 'Total Akumulasi (Rp)', 'Guru Pencatat', 'Keterangan']);

        $no = 1;
        $total = 0;
        foreach ($rows as $r) {
            $nom = (int) ($r['total_nominal'] ?? 0);
            $total += $nom;
            fputcsv($out, [
                $no++,
                $r['tanggal'],
                $r['rombel_nama'] ?: '-',
                (int) ($r['jumlah_siswa_ikut'] ?? 0),
                $nom,
                $r['nama_guru'] ?: '-',
                $r['keterangan'] ?: 'Akumulasi Sukarela Poe Ibu saat PPP',
            ]);
        }
        fputcsv($out, ['', '', 'TOTAL TERKUMPUL', '', $total, '', '']);
        fclose($out);
        exit;
    }

    public function export_saldo_csv()
    {
        $tgl_awal  = $this->input->get('tgl_awal') ?: date('Y-m-01');
        $tgl_akhir = $this->input->get('tgl_akhir') ?: date('Y-m-d');
        $rombel_id = $this->input->get('rombel_id') ? (int) $this->input->get('rombel_id') : null;

        $kas = $this->Poeibu_model->get_buku_kas_saldo($tgl_awal, $tgl_akhir, $rombel_id);

        $filename = 'buku_kas_saldo_poe_ibu_' . $tgl_awal . '_sd_' . $tgl_akhir . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($out, ['No', 'Tanggal', 'Jenis', 'Kategori', 'Transaksi / Tujuan', 'Uraian', 'Pemasukan (Rp)', 'Penggunaan (Rp)', 'Saldo Berjalan (Rp)', 'Pencatat']);
        fputcsv($out, ['', $tgl_awal, '-', 'Saldo Awal', 'Saldo Kas Sebelum Periode', '', 0, 0, $kas['saldo_awal'], '-']);

        $no = 1;
        foreach ($kas['mutasi'] as $m) {
            fputcsv($out, [
                $no++,
                $m['tanggal'],
                strtoupper($m['jenis']),
                $m['kategori'],
                $m['judul'],
                $m['uraian'],
                $m['debit'],
                $m['kredit'],
                $m['saldo_berjalan'],
                $m['pencatat'],
            ]);
        }
        fputcsv($out, ['', '', '', '', 'TOTAL MUTASI PERIODE', '', $kas['total_masuk_periode'], $kas['total_keluar_periode'], $kas['saldo_akhir_periode'], '']);
        fclose($out);
        exit;
    }

    public function cetak_bku()
    {
        $tgl_awal  = $this->input->get('tgl_awal') ?: date('Y-m-01');
        $tgl_akhir = $this->input->get('tgl_akhir') ?: date('Y-m-d');
        $rombel_id = $this->input->get('rombel_id') ? (int) $this->input->get('rombel_id') : null;

        if ($tgl_awal > $tgl_akhir) {
            $tmp = $tgl_awal;
            $tgl_awal = $tgl_akhir;
            $tgl_akhir = $tmp;
        }

        $this->load->model('Sekolah_model');
        $sekolah = $this->Sekolah_model->get_sekolah_data()->row();

        $kelas_label = 'Semua Kelas';
        if (!empty($rombel_id)) {
            $rb = $this->db->select('rombel_nama')->where('rombel_id', $rombel_id)->get('tbl_rombel')->row();
            if ($rb) $kelas_label = $rb->rombel_nama;
        }

        $data['tgl_awal']    = $tgl_awal;
        $data['tgl_akhir']   = $tgl_akhir;
        $data['rombel_id']   = $rombel_id;
        $data['kelas_label'] = $kelas_label;
        $data['sekolah']     = $sekolah;
        $data['buku_kas']    = $this->Poeibu_model->get_buku_kas_saldo($tgl_awal, $tgl_akhir, $rombel_id);
        $data['ringkasan']   = $this->Poeibu_model->get_ringkasan_kas($tgl_awal, $tgl_akhir, $rombel_id);
        $data['pengelola']   = (string) ($this->session->userdata('nama') ?: $this->session->userdata('username'));

        $this->load->view('poeibu/cetak_bku', $data);
    }
}
