<?php
$file = '/Applications/XAMPP/xamppfiles/htdocs/sasti_v5/application/controllers/Rombel.php';
$lines = file($file);

// Keep lines from 0 to 411
$new_lines = array_slice($lines, 0, 412);

$rest = <<<'EOT'
        if ($this->db->trans_status() === FALSE) {
            $this->session->set_flashdata('error', 'Gagal memperbarui rombel!');
        } else {
            $this->session->set_flashdata('success', 'Rombel berhasil diperbarui!');
        }

        redirect('rombel');
    }

    /**
     * Halaman Manajemen Anggota Rombel (Distribusi Siswa)
     */
    public function anggota($rombel_id)
    {
        // Hanya administrator yang bisa akses
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini!');
            redirect('rombel');
        }

        if (empty($rombel_id)) {
            redirect('rombel');
        }

        // Ambil data rombel
        $rombel = $this->db->get_where('tbl_rombel', ['rombel_id' => $rombel_id])->row();
        if (!$rombel) {
            $this->session->set_flashdata('error', 'Rombel tidak ditemukan!');
            redirect('rombel');
        }

        // Ambil daftar anggota saat ini + riwayat historis jika ini kelas lampau
        $rombel_id_safe = $this->db->escape($rombel_id);
        $sql_anggota = "
            SELECT s.* FROM tbl_siswa s WHERE s.rombel_id = $rombel_id_safe AND s.status = '1'
            UNION
            SELECT s.* FROM tbl_riwayat_kelas r 
            JOIN tbl_siswa s ON r.nim = s.nim 
            WHERE r.rombel_id = $rombel_id_safe 
            AND r.nim NOT IN (SELECT nim FROM tbl_siswa WHERE rombel_id = $rombel_id_safe AND status = '1')
        ";
        $anggota = $this->db->query($sql_anggota)->result();

        // Ambil daftar SEMUA siswa aktif beserta nama rombelnya saat ini (untuk tabel pencarian)
        $this->db->select('tbl_siswa.nim, tbl_siswa.nama, tbl_siswa.jenis_kelamin, tbl_siswa.rombel_id, tbl_rombel.rombel_nama');
        $this->db->from('tbl_siswa');
        $this->db->join('tbl_rombel', 'tbl_siswa.rombel_id = tbl_rombel.rombel_id', 'left');
        $this->db->where('tbl_siswa.status', '1');
        // Filter out siswa yang sudah ada di rombel ini
        $this->db->where("tbl_siswa.rombel_id != '$rombel_id' OR tbl_siswa.rombel_id IS NULL", NULL, FALSE);
        $semua_siswa = $this->db->get()->result();

        $data = array(
            'rombel' => $rombel,
            'anggota' => $anggota,
            'semua_siswa' => $semua_siswa
        );

        $this->load->view('head', $data);
        $this->load->view('rombel_anggota', $data);
        $this->load->view('footer', $data);
    }

    /**
     * Aksi tambah anggota secara massal via checkbox
     */
    public function tambah_anggota_massal()
    {
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('rombel');
        }

        $rombel_id = $this->input->post('rombel_id');
        $nim_list = $this->input->post('nim'); // array of NIMs

        if (empty($rombel_id)) {
            $this->session->set_flashdata('error', 'Rombel tidak valid!');
            redirect('rombel');
        }

        if (!empty($nim_list) && is_array($nim_list)) {
            $this->db->trans_start();
            
            // Coba ambil gurubp_id dari salah satu anggota lama di rombel ini agar seragam (opsional)
            $existing_member = $this->db->get_where('tbl_siswa', ['rombel_id' => $rombel_id, 'status' => '1'])->row();
            $gurubp_id = $existing_member && isset($existing_member->gurubp_id) ? $existing_member->gurubp_id : NULL;

            $update_data = ['rombel_id' => $rombel_id];
            if ($this->db->field_exists('gurubp_id', 'tbl_siswa') && $gurubp_id !== NULL) {
                $update_data['gurubp_id'] = $gurubp_id;
            }

            $this->db->where_in('nim', $nim_list);
            $this->db->update('tbl_siswa', $update_data);
            
            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                $this->session->set_flashdata('error', 'Terjadi kesalahan saat memindahkan siswa.');
            } else {
                $count = count($nim_list);
                $this->session->set_flashdata('success', "$count Siswa berhasil ditambahkan ke rombel!");
            }
        } else {
            $this->session->set_flashdata('error', 'Tidak ada siswa yang dipilih.');
        }

        redirect('rombel/anggota/' . $rombel_id);
    }

    /**
     * Aksi mengeluarkan satu siswa dari rombel
     */
    public function keluarkan_anggota($nim, $rombel_id)
    {
        if ($this->session->userdata('level') != 'administrator') {
            $this->session->set_flashdata('error', 'Akses ditolak!');
            redirect('rombel');
        }

        if (!empty($nim)) {
            // Set rombel_id ke 0 atau NULL (disini diset 0 untuk konsistensi jika kolom int)
            // Cek apakah rombel_id membolehkan NULL, jika tidak gunakan 0
            $update_data = ['rombel_id' => 0]; 
            
            if ($this->db->field_exists('gurubp_id', 'tbl_siswa')) {
                $update_data['gurubp_id'] = NULL;
            }

            $this->db->where('nim', $nim);
            $this->db->update('tbl_siswa', $update_data);
            
            $this->session->set_flashdata('success', 'Siswa berhasil dikeluarkan dari kelas.');
        }

        redirect('rombel/anggota/' . $rombel_id);
    }

}
EOT;

$final_content = implode("", $new_lines) . $rest;
file_put_contents($file, $final_content);
echo "Berhasil.\n";
