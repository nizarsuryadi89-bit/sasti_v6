<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nilai extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) {
            redirect('auth');
        }
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Nilai_model'); // Pastikan model Nilai_model sudah ada
        $this->load->model('Siswa_model');
        // $this->load->model('Mapel_model');
    }

    public function index()
    {
        $data['nilai'] = $this->Nilai_model->get_all_nilai();
        $this->load->view('head');
        $this->load->view('nilai', $data);
        $this->load->view('footer');
    }

    public function nilai_kelas($rombel_id)
    {
        $data['nilai'] = $this->Nilai_model->get_nilai_by_rombel($rombel_id);
        $this->load->view('head');
        $this->load->view('nilai', $data);
        $this->load->view('footer');
    }

    public function input()
    {
        $data['siswa'] = $this->Siswa_model->get_all_siswa()->result();
        // $data['mapel'] = $this->Mapel_model->get_all_mapel()->result();
        $this->load->view('head');
        $this->load->view('input_nilai', $data);
        $this->load->view('footer');
    }

    public function simpan()
    {
        $nim = $this->input->post('nim');
        $mapel_id = $this->input->post('mapel_id');
        $nilai = $this->input->post('nilai');

        // Validasi sederhana
        if (!$nim || !$mapel_id || $nilai === null) {
            $this->session->set_flashdata('error', 'Semua field harus diisi!');
            redirect('nilai/input');
        }

        $data = [
            'nim' => $nim,
            'mapel_id' => $mapel_id,
            'nilai' => $nilai,
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->Nilai_model->insert_nilai($data)) {
            $this->session->set_flashdata('success', 'Nilai berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan nilai.');
        }
        redirect('nilai');
    }

    public function hapus($id)
    {
        if ($this->Nilai_model->hapus_nilai($id)) {
            $this->session->set_flashdata('success', 'Nilai berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus nilai.');
        }
        redirect('nilai');
    }

    public function download_template()
    {
        $this->load->helper('download');

        $subjects = [
            'pai',
            'ppkn',
            'indo',
            'mat',
            'ing',
            'sji',
            'pkwu',
            'pjok',
            'inf',
            'seni',
            'sun',
            'mam',
            'bio',
            'sos',
            'kim',
            'inglm',
            'indl',
            'jer',
            'sejm',
            'fis',
            'eko',
            'geo'
        ];

        $header = array_merge(['nim', 'nama'], $subjects);

        $filename = 'template_nilai.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        $output = fopen('php://output', 'w');
        fputcsv($output, $header);

        // Add sample data logic if needed, or just include current Rommbel students
        $rombel_id = $this->input->get('rombel_id');
        if ($rombel_id) {
            $students = $this->db->get_where('tbl_siswa', ['rombel_id' => $rombel_id])->result();
            foreach ($students as $s) {
                $row = [$s->nim, $s->nama];
                foreach ($subjects as $sub)
                    $row[] = '';
                fputcsv($output, $row);
            }
        }

        fclose($output);
        exit;
    }

    public function proses_import()
    {
        $level = $this->session->userdata('level');
        if ($level != 'administrator' && $level != 'guru') {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('nilai');
        }

        $semester = $this->input->post('semester');
        if (!$semester) {
            $this->session->set_flashdata('error', 'Silakan pilih semester.');
            redirect('nilai');
        }

        if (!isset($_FILES['file_csv']) || $_FILES['file_csv']['error'] != UPLOAD_ERR_OK) {
            $this->session->set_flashdata('error', 'Gagal upload file.');
            redirect('nilai');
        }

        $file = $_FILES['file_csv']['tmp_name'];
        $handle = fopen($file, "r");
        if (!$handle) {
            $this->session->set_flashdata('error', 'File CSV tidak dapat dibaca.');
            redirect('nilai');
            return;
        }

        // Deteksi otomatis delimiter (koma, titik koma, atau tab) & bersihkan UTF-8 BOM
        $first_line = fgets($handle);
        if ($first_line === false) {
            fclose($handle);
            $this->session->set_flashdata('error', 'CSV kosong atau format tidak valid.');
            redirect('nilai');
            return;
        }
        $first_line = preg_replace('/^\xEF\xBB\xBF/', '', $first_line);
        $delimiter = ',';
        if (substr_count($first_line, ';') > substr_count($first_line, ',')) {
            $delimiter = ';';
        } elseif (substr_count($first_line, "\t") > substr_count($first_line, ',')) {
            $delimiter = "\t";
        }
        rewind($handle);

        // Read header
        $header = fgetcsv($handle, 4096, $delimiter);
        if (!$header || count($header) < 3) {
            fclose($handle);
            $this->session->set_flashdata('error', 'CSV kosong atau format kolom tidak valid.');
            redirect('nilai');
            return;
        }
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);

        $count = 0;
        $subjects = [
            'pai',
            'ppkn',
            'indo',
            'mat',
            'ing',
            'sji',
            'pkwu',
            'pjok',
            'inf',
            'seni',
            'sun',
            'mam',
            'bio',
            'sos',
            'kim',
            'inglm',
            'indl',
            'jer',
            'sejm',
            'fis',
            'eko',
            'geo'
        ];

        while (($data = fgetcsv($handle, 4096, $delimiter)) !== FALSE) {
            $nim = trim((string) ($data[0] ?? ''));
            if ($nim === '') {
                continue;
            }

            $update_data = [];
            foreach ($header as $idx => $col_name) {
                if ($idx < 2) {
                    continue; // Skip nim, nama
                }

                $col_name = strtolower(trim((string) $col_name));
                if (in_array($col_name, $subjects)) {
                    $raw_val = str_replace(',', '.', trim((string) ($data[$idx] ?? '')));
                    $grade = is_numeric($raw_val) ? (float) $raw_val : 0;
                    if ($grade > 0) {
                        $update_data[$col_name . '_' . $semester] = $grade;
                    }
                }
            }

            if (!empty($update_data)) {
                $this->Nilai_model->save_nilai($nim, $update_data);
                $count++;
            }
        }

        fclose($handle);
        $this->session->set_flashdata('success', "Berhasil mengimpor nilai untuk $count siswa di Semester $semester.");
        redirect('nilai');
    }
    public function rangking_paralel()
    {
        $all_nilai = $this->Nilai_model->get_all_nilai();
        $subjects = ['pai', 'ppkn', 'indo', 'mat', 'ing', 'sji', 'pkwu', 'pjok', 'inf', 'seni', 'sun', 'mam', 'bio', 'sos', 'kim', 'inglm', 'indl', 'jer', 'sejm', 'fis', 'eko', 'geo'];

        $rankings = [
            'X' => [],
            'XI' => [],
            'XII' => []
        ];

        foreach ($all_nilai as $n) {
            $rombel = $n['rombel_nama'] ?? '';
            $group = '';
            $semesters = [];

            if (strpos($rombel, 'XII') === 0) {
                $group = 'XII';
                $semesters = [5, 6];
            } elseif (strpos($rombel, 'XI') === 0) {
                $group = 'XI';
                $semesters = [3, 4];
            } elseif (strpos($rombel, 'X') === 0) {
                $group = 'X';
                $semesters = [1, 2];
            }

            if ($group) {
                $total_score = 0;
                foreach ($semesters as $sem) {
                    foreach ($subjects as $sub) {
                        $total_score += isset($n[$sub . '_' . $sem]) ? (float) $n[$sub . '_' . $sem] : 0;
                    }
                }

                if ($total_score > 0) {
                    $rankings[$group][] = [
                        'nim' => $n['nim'],
                        'nama' => $n['nama_siswa'],
                        'rombel' => $rombel,
                        'total' => $total_score
                    ];
                }
            }
        }

        // Sort and take top 100
        foreach ($rankings as $key => &$students) {
            usort($students, function ($a, $b) {
                if (abs($b['total'] - $a['total']) < 0.001)
                    return 0;
                return $b['total'] > $a['total'] ? 1 : -1;
            });
            $students = array_slice($students, 0, 100);
        }

        $data['rankings'] = $rankings;
        $this->load->view('head');
        $this->load->view('rangking_paralel', $data);
        $this->load->view('footer');
    }
}
