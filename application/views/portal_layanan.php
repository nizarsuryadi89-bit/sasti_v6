<div class="container-fluid px-4 py-4" style="min-height: 80vh;">
    <?php
    $this->load->view('components/header', [
        'title' => 'Portal Aplikasi',
        'subtitle' => 'Pusat layanan digital dan administrasi sekolah terintegrasi',
        'actions' => '',
        'full_width' => true
    ]);
    ?>
    
    <div class="mt-4">
        <?php $this->load->view('dashboard/services_grid'); ?>
    </div>
</div>
