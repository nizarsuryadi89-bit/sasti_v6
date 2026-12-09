<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migrate_belajarid extends CI_Controller {

    public function index() {
        // Akses untuk administrator atau via token rahasia
        $is_admin = ($this->session->userdata('level') === 'administrator');
        $token = $this->input->get('token');
        if (!$is_admin && $token !== 'patasbelajarid2026') {
            show_error('Akses ditolak. Silakan login sebagai Administrator atau sertakan parameter token.', 403);
            return;
        }

        $this->load->dbforge();

        // 1. Pastikan kolom-kolom baru tersedia di tbl_siswa
        $fields = [];
        if (!$this->db->field_exists('belajarid_email', 'tbl_siswa')) {
            $fields['belajarid_email'] = [
                'type' => 'VARCHAR',
                'constraint' => '150',
                'null' => TRUE,
                'after' => 'nama'
            ];
        }
        if (!$this->db->field_exists('belajarid_password', 'tbl_siswa')) {
            $fields['belajarid_password'] = [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'null' => TRUE,
                'after' => 'belajarid_email'
            ];
        }
        if (!$this->db->field_exists('belajarid_status', 'tbl_siswa')) {
            $fields['belajarid_status'] = [
                'type' => 'VARCHAR',
                'constraint' => '50',
                'null' => TRUE,
                'after' => 'belajarid_password'
            ];
        }
        if (!$this->db->field_exists('belajarid_updated_at', 'tbl_siswa')) {
            $fields['belajarid_updated_at'] = [
                'type' => 'DATETIME',
                'null' => TRUE,
                'after' => 'belajarid_status'
            ];
        }
        if (!empty($fields)) {
            $this->dbforge->add_column('tbl_siswa', $fields);
        }

        // 2. Load dataset Belajar.id
        $dataset_file = APPPATH . 'data/belajarid_dataset.php';
        if (!file_exists($dataset_file)) {
            show_error('File dataset Belajar.id tidak ditemukan di: ' . $dataset_file, 404);
            return;
        }

        require $dataset_file; // defines $belajarid_dataset

        if (empty($belajarid_dataset)) {
            show_error('Dataset kosong.', 400);
            return;
        }

        // 3. Lakukan matching dan update berdasarkan nama
        $total = count($belajarid_dataset);
        $updated_count = 0;
        $not_found = [];
        $now = date('Y-m-d H:i:s');

        // Menggunakan transaksi database agar cepat & aman
        $this->db->trans_start();

        foreach ($belajarid_dataset as $item) {
            $clean_name = trim($item['clean_name']);
            if (empty($clean_name)) continue;

            // Cek kecocokan di tbl_siswa
            $this->db->where("UPPER(TRIM(nama)) =", $clean_name);
            $query = $this->db->get('tbl_siswa');
            
            if ($query->num_rows() > 0) {
                $this->db->where("UPPER(TRIM(nama)) =", $clean_name);
                $this->db->update('tbl_siswa', [
                    'belajarid_email' => $item['email'],
                    'belajarid_password' => $item['password'],
                    'belajarid_status' => $item['status'],
                    'belajarid_updated_at' => $now
                ]);
                $updated_count += $query->num_rows();
            } else {
                $not_found[] = $clean_name;
            }
        }

        $this->db->trans_complete();

        // 4. Render Hasil Sinkronisasi
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Migrasi Data Belajar.id Siswa - SASTI</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
            <style>
                body { background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
                .card { border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
            </style>
        </head>
        <body class="py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card border-0 p-4 p-md-5 bg-white">
                            <div class="text-center mb-4">
                                <div class="d-inline-flex p-3 rounded-circle bg-success bg-opacity-10 text-success mb-3">
                                    <i class="bi bi-cloud-check-fill fs-1"></i>
                                </div>
                                <h3 class="fw-bold text-dark">Sinkronisasi Belajar.id Siswa Selesai!</h3>
                                <p class="text-muted">Data akun belajar.id dan password telah berhasil di-inject ke database siswa.</p>
                            </div>

                            <div class="row g-3 text-center mb-4">
                                <div class="col-4">
                                    <div class="p-3 bg-light rounded-4">
                                        <div class="fs-4 fw-bold text-dark"><?= number_format($total) ?></div>
                                        <div class="small text-muted">Total Data Excel</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-3 bg-success bg-opacity-10 rounded-4">
                                        <div class="fs-4 fw-bold text-success"><?= number_format($updated_count) ?></div>
                                        <div class="small text-success fw-semibold">Berhasil Dicocokkan</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-3 bg-warning bg-opacity-10 rounded-4">
                                        <div class="fs-4 fw-bold text-warning"><?= number_format(count($not_found)) ?></div>
                                        <div class="small text-warning fw-semibold">Tidak Ditemukan</div>
                                    </div>
                                </div>
                            </div>

                            <?php if (!empty($not_found) && count($not_found) < 50): ?>
                                <div class="alert alert-warning border-0 rounded-4">
                                    <h6 class="fw-bold mb-2"><i class="bi bi-info-circle-fill me-1"></i> Siswa tidak cocok berdasarkan nama (<?= count($not_found) ?>):</h6>
                                    <ul class="mb-0 small" style="max-height: 150px; overflow-y: auto;">
                                        <?php foreach ($not_found as $nf): ?>
                                            <li><?= htmlspecialchars($nf) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <div class="d-flex justify-content-center gap-2 mt-3">
                                <a href="<?= base_url('home') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                                </a>
                                <a href="<?= base_url('user/siswa') ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-people me-1"></i> Cek Data Siswa
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        <?php
    }
}

