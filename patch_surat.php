<?php
$file = '/Applications/XAMPP/xamppfiles/htdocs/sasti_v5/application/controllers/Surat.php';
$content = file_get_contents($file);

$search = <<< 'SEARCH'
        // Filter status
        $status_filter = $this->input->get('status') ?: 'pending';

        // Ambil daftar pengajuan
        $pengajuan = $this->Surat_model->get_pengajuan_izin_all($status_filter);
SEARCH;

$replace = <<< 'REPLACE'
        // Filter status
        $status_filter = $this->input->get('status') ?: 'pending';
        $nim_filter = $this->input->get('nim');

        // Ambil daftar pengajuan
        $pengajuan = $this->Surat_model->get_pengajuan_izin_all($status_filter, $nim_filter);
REPLACE;

$content = str_replace($search, $replace, $content);
file_put_contents($file, $content);
echo "Patched successfully\n";
?>
