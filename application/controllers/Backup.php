<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Backup extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Cek login
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        // Cek level administrator
        if ($this->session->userdata('level') != 'administrator') {
            redirect('home');
        }
    }

    public function index()
    {
        $data['title'] = 'Backup & Restore Database';
        
        // Dapatkan informasi detail tabel
        $tables_status = $this->db->query("SHOW TABLE STATUS")->result_array();
        $data['tables'] = [];
        foreach ($tables_status as $status) {
            $size = $status['Data_length'] + $status['Index_length'];
            $data['tables'][] = [
                'name' => $status['Name'],
                'rows' => $status['Rows'],
                'size' => $size,
                'size_formatted' => $this->formatSizeUnits($size)
            ];
        }

        // Urutkan berdasarkan ukuran terbesar agar lebih mudah diidentifikasi
        usort($data['tables'], function($a, $b) {
            return $b['size'] <=> $a['size'];
        });

        $this->load->view('head', $data);
        $this->load->view('backup_view', $data);
        $this->load->view('footer');
    }

    private function formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824) {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        } elseif ($bytes > 1) {
            $bytes = $bytes . ' bytes';
        } elseif ($bytes == 1) {
            $bytes = $bytes . ' byte';
        } else {
            $bytes = '0 bytes';
        }
        return $bytes;
    }

    public function optimize()
    {
        $this->load->dbutil();
        $result = $this->dbutil->optimize_database();

        if ($result !== FALSE) {
            $this->session->set_flashdata('success', 'Database berhasil dioptimasi dengan sukses.');
        } else {
            // Jika optimize_database() tidak didukung, lakukan optimasi tabel satu per satu
            $tables = $this->db->list_tables();
            foreach ($tables as $table) {
                $this->dbutil->optimize_table($table);
            }
            $this->session->set_flashdata('success', 'Tabel database berhasil dioptimasi.');
        }

        redirect('backup');
    }

    public function view_table($table_name)
    {
        // Pastikan tabel ada
        if (!$this->db->table_exists($table_name)) {
            show_404();
        }

        $data['title'] = 'Preview Tabel: ' . $table_name;
        $data['table_name'] = $table_name;
        
        // Ambil struktur kolom
        $data['columns'] = $this->db->list_fields($table_name);
        
        // Ambil data (limit 100 untuk menghindari out of memory terutama untuk tabel berukuran besar)
        $data['records'] = $this->db->limit(100)->get($table_name)->result_array();

        $this->load->view('head', $data);
        $this->load->view('backup_view_table', $data);
        $this->load->view('footer');
    }

    public function clean_base64_images()
    {
        // Hindari time-out
        set_time_limit(0);
        ini_set('memory_limit', '-1');

        // Fitur khusus superadmin untuk membersihkan tabel tbl_kuis_soal
        $this->load->helper('base64_image');
        
        // Ambil HANYA ID dari data yang mengandung base64 untuk menghindari memory exhausted
        $this->db->select('id');
        $this->db->like('pertanyaan', 'data:image');
        $this->db->or_like('opsi_a', 'data:image');
        $this->db->or_like('opsi_b', 'data:image');
        $this->db->or_like('opsi_c', 'data:image');
        $this->db->or_like('opsi_d', 'data:image');
        $this->db->or_like('opsi_e', 'data:image');
        $soal_ids = $this->db->get('tbl_kuis_soal')->result();
        
        $count = 0;
        foreach ($soal_ids as $row) {
            // Ambil data penuh satu per satu agar irit RAM
            $soal = $this->db->get_where('tbl_kuis_soal', ['id' => $row->id])->row();
            
            $update_data = [];
            
            $fields = ['pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'opsi_e'];
            foreach ($fields as $field) {
                if (strpos($soal->$field, 'data:image') !== false) {
                    $cleaned = extract_base64_images($soal->$field);
                    if ($cleaned !== $soal->$field) {
                        $update_data[$field] = $cleaned;
                    }
                }
            }
            
            if (!empty($update_data)) {
                $this->db->where('id', $soal->id);
                $this->db->update('tbl_kuis_soal', $update_data);
                $count++;
            }
            
            // Bebaskan memory per baris
            unset($soal);
            unset($update_data);
        }
        
        $this->session->set_flashdata('success', "Pembersihan selesai. Berhasil mengekstrak gambar dari $count soal.");
        redirect('backup');
    }

    public function process_backup()
    {
        $this->load->dbutil();
        
        $tables = $this->input->post('tables');

        $prefs = array(
            'format' => 'zip',             // gzip, zip, txt
            'filename' => 'sasti_backup.sql',    // File name - NEEDED ONLY WITH ZIP FILES
            'add_drop' => TRUE,              // Whether to add DROP TABLE statements to backup file
            'add_insert' => TRUE,              // Whether to add INSERT data to backup file
            'newline' => "\n"               // Newline character used in backup file
        );

        if (!empty($tables)) {
            $prefs['tables'] = $tables;
        }

        $backup = $this->dbutil->backup($prefs);

        $db_name = 'backup_db_sasti_' . date("Y-m-d_H-i-s") . '.zip';
        $this->load->helper('download');
        force_download($db_name, $backup);
    }

    public function restore()
    {
        // Konfigurasi upload
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'sql|zip|txt'; // Tambahkan zip
        $config['max_size']      = 20480; // Tingkatkan ke 20MB
        $config['file_name']     = 'restore_db_' . date('YmdHis');

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('sql_file')) {
            $error = $this->upload->display_errors('', '');
            $this->session->set_flashdata('error', 'Upload gagal: ' . $error);
            redirect('backup');
        } else {
            $file_data = $this->upload->data();
            $file_path = $file_data['full_path'];
            $file_ext  = $file_data['file_ext'];

            // Hapus file sementara jika ada
            $temp_sql_path = './uploads/temp_restore_' . time() . '.sql';
            $sql_source_path = '';

            // Jika file zip, extract dulu ke file fisik
            if ($file_ext == '.zip') {
                $zip = new ZipArchive;
                if ($zip->open($file_path) === TRUE) {
                    $found_sql = false;
                    for ($i = 0; $i < $zip->numFiles; $i++) {
                        $filename = $zip->getNameIndex($i);
                        if (pathinfo($filename, PATHINFO_EXTENSION) == 'sql') {
                            $zip->extractTo('./uploads/', $filename);
                            $sql_source_path = './uploads/' . $filename;
                            $found_sql = true;
                            break;
                        }
                    }
                    $zip->close();
                    if (!$found_sql) {
                        unlink($file_path);
                        $this->session->set_flashdata('error', 'File .sql tidak ditemukan di dalam ZIP.');
                        redirect('backup');
                    }
                } else {
                    unlink($file_path);
                    $this->session->set_flashdata('error', 'Gagal membuka file ZIP.');
                    redirect('backup');
                }
            } else {
                $sql_source_path = $file_path;
            }

            // Proses restore dengan pembacaan baris demi baris (Streaming)
            // Lebih aman untuk file besar dan menghemat memory
            try {
                if (!file_exists($sql_source_path)) {
                    throw new Exception("File sumber SQL tidak ditemukan.");
                }

                $this->db->query("SET FOREIGN_KEY_CHECKS = 0;");
                $this->db->query("SET NAMES 'utf8mb4';"); // Pastikan encoding sinkron

                $handle = fopen($sql_source_path, 'r');
                if (!$handle) {
                    throw new Exception("Gagal membuka file SQL untuk dibaca.");
                }

                $templine = '';
                $success_count = 0;
                $error_count = 0;

                while (($line = fgets($handle)) !== false) {
                    // Abaikan komentar
                    if (substr(trim($line), 0, 2) == '--' || substr(trim($line), 0, 1) == '#' || trim($line) == '') {
                        continue;
                    }

                    $templine .= $line;

                    // Jika di akhir baris ada semicolon, berarti satu statement selesai
                    if (substr(trim($line), -1) == ';') {
                        if (!$this->db->query($templine)) {
                            $error_count++;
                        } else {
                            $success_count++;
                        }
                        $templine = '';
                    }
                }
                fclose($handle);

                // Hapus semua file sementara
                if (file_exists($file_path)) unlink($file_path);
                if ($sql_source_path != $file_path && file_exists($sql_source_path)) unlink($sql_source_path);

                $this->db->query("SET FOREIGN_KEY_CHECKS = 1;");
                
                if ($error_count > 0) {
                    $this->session->set_flashdata('success', "Restore selesai dengan peringatan: $success_count query berhasil, $error_count query gagal.");
                } else {
                    $this->session->set_flashdata('success', 'Database berhasil direstore sepenuhnya! (' . $success_count . ' query)');
                }
            } catch (Exception $e) {
                $this->db->query("SET FOREIGN_KEY_CHECKS = 1;");
                if (isset($handle) && $handle) fclose($handle);
                $this->session->set_flashdata('error', 'Terjadi kesalahan saat restore: ' . $e->getMessage());
            }

            redirect('backup');
        }
    }
}
