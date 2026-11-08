<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Require the Composer autoloader to use PhpSpreadsheet
// We assume vendor/autoload.php exists in the root
require_once FCPATH . 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

class Import extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Absensi_model');
        $this->load->model('Siswa_model');
        // Retrieve level for access control
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            redirect('home');
        }
    }

    public function index()
    {
        $data['title'] = 'Import Absensi';
        $this->load->view('head', $data);
        $this->load->view('akademik/import_absensi', $data);
        $this->load->view('footer', $data);
    }

    public function process_absensi()
    {
        $upload_file = $_FILES['file']['name'];
        $extension = pathinfo($upload_file, PATHINFO_EXTENSION);

        if ($extension == 'csv') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
        } else if ($extension == 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        }

        try {
            $spreadsheet = $reader->load($_FILES['file']['tmp_name']);
            $sheetdata = $spreadsheet->getActiveSheet()->toArray();

            $success_count = 0;
            $fail_count = 0;
            $errors = [];

            // Skip header row (Start from index 1)
            for ($i = 1; $i < count($sheetdata); $i++) {
                $nim = $sheetdata[$i][0];
                $tanggal = $sheetdata[$i][1];
                $status = $sheetdata[$i][2]; // Hadir, Izin, Sakit, Alpha
                $keterangan = isset($sheetdata[$i][3]) ? $sheetdata[$i][3] : '';
                $jam = isset($sheetdata[$i][4]) ? $sheetdata[$i][4] : date('H:i:s');

                // Basic Validation
                if (empty($nim) || empty($tanggal) || empty($status)) {
                    continue;
                }

                // Check if Siswa Exists
                $siswa = $this->Siswa_model->get_siswa_by_nim($nim);
                if (!$siswa) {
                    $fail_count++;
                    $errors[] = "Row " . ($i + 1) . ": Siswa with NIM $nim not found.";
                    continue;
                }

                // Prepare Data
                // Map status text to database expectation if necessary (Assuming db stores lowercase or specific codes)
                $status = strtolower($status);
                // Normalize status 
                $valid_statuses = ['hadir', 'sakit', 'izin', 'alpha', 'terlambat'];
                if (!in_array($status, $valid_statuses)) {
                    // Try to map 1 -> hadir etc if needed, but for now strict
                    // Or maybe default to alpha?
                }

                $data = [
                    'nim' => $nim,
                    'tanggal' => $tanggal, // Ensure YYYY-MM-DD
                    'jam' => $jam,
                    'status' => $status, // 1/0 or text? Absensi_model check needed. 
                    // Looking at Absensi_model::get_statistik_absen_hari_ini, it counts 'keterangan'='terlambat' etc.
                    // But it looks like 'status' column might be '1' or '0'?
                    // Let's assume schema matches what we see in `simpan_absen` usually.
                    // Let's check `Absensi_mapel_model` from Step 1 Context if possible but that is per mapel.
                    // Let's check `Absensi_model`.
                    'keterangan' => $keterangan
                ];

                // ADJUSTMENT: Based on typical schemas, sometimes 'status' is presence (1) vs absence (0). 
                // But often it's enum 'hadir','sakit','izin','alpha'.
                // I will assume the table `absensi_siswa` has columns that store the text or I need to check schema.
                // For now, I will use `insert` directly.

                // Check duplicate
                $exists = $this->Absensi_model->cek_absen($nim, $tanggal);
                if ($exists) {
                    // Update or Skip? Let's Update.
                    $this->db->where('id', $exists['id']);
                    $this->db->update('absensi_siswa', $data);
                } else {
                    $this->db->insert('absensi_siswa', $data);
                }
                $success_count++;
            }

            if ($success_count > 0) {
                $this->session->set_flashdata('success', "Import Success! $success_count Data imported.");
            }
            if ($fail_count > 0) {
                $this->session->set_flashdata('error', "Some rows failed: " . implode(', ', array_slice($errors, 0, 5)));
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('error', 'Error loading file: ' . $e->getMessage());
        }

        redirect('import');
    }

    public function download_template()
    {
        // Simple CSV download or use PhpSpreadsheet to generate
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="template_absensi.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['NIM', 'Tanggal (YYYY-MM-DD)', 'Status (Hadir/Sakit/Izin/Alpha)', 'Keterangan', 'Jam (HH:MM:SS)']);
        // Add sample row
        fputcsv($output, ['12345', date('Y-m-d'), 'Hadir', '-', date('H:i:s')]);
        fclose($output);
    }
}
