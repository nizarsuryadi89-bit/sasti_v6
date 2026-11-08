<style>
    .pengguna-body {
        background: #f8fafc;
        min-height: 100vh;
        padding: 1.5rem;
        font-family: 'Inter', sans-serif;
    }
</style>

<div class="pengguna-body">
    <!-- Header Section -->
    <?php
    ob_start();
    ?>
    <div class="text-md-end text-center bg-white border px-4 py-2 shadow-sm" style="border-radius: 12px;">
        <h3 class="fw-bold mb-0 text-primary"><?= $total_kasus ?></h3>
        <small class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem;">Total Kasus</small>
    </div>
    <?php
    $header_actions = ob_get_clean();

    $this->load->view('components/header', [
        'title' => 'Dashboard e-Konseling 📊',
        'subtitle' => 'Statistik penanganan kasus siswa secara real-time.',
        'actions' => $header_actions
    ]);
    ?>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Status Penanganan</h5>
                </div>
                <div class="card-body">
                    <div id="chart_status" style="width: 100%; height: 350px;"></div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Kategori Kasus</h5>
                </div>
                <div class="card-body">
                    <div id="chart_kategori" style="width: 100%; height: 350px;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 text-center">
        <a href="<?= base_url('ekonseling/kasus') ?>" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow">
            <i class="bi bi-list-check me-2"></i> Kelola Daftar Kasus
        </a>
    </div>
</div>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawCharts);

    function drawCharts() {
        // Status Chart
        var dataStatus = google.visualization.arrayToDataTable([
            ['Status', 'Jumlah'],
            <?php foreach($stats_status as $s): ?>
                ['<?= $s->label ?>', <?= $s->value ?>],
            <?php endforeach; ?>
        ]);

        var optionsStatus = {
            pieHole: 0.4,
            colors: ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4'],
            chartArea: {width: '90%', height: '80%'},
            legend: {position: 'bottom'}
        };

        var chartStatus = new google.visualization.PieChart(document.getElementById('chart_status'));
        chartStatus.draw(dataStatus, optionsStatus);

        // Kategori Chart
        var dataKat = google.visualization.arrayToDataTable([
            ['Kategori', 'Jumlah'],
            <?php foreach($stats_kategori as $s): ?>
                ['<?= $s->label ?>', <?= $s->value ?>],
            <?php endforeach; ?>
        ]);

        var optionsKat = {
            colors: ['#10b981', '#f59e0b', '#ef4444'],
            chartArea: {width: '90%', height: '80%'},
            legend: {position: 'bottom'}
        };

        var chartKat = new google.visualization.PieChart(document.getElementById('chart_kategori'));
        chartKat.draw(dataKat, optionsKat);
    }
</script>
