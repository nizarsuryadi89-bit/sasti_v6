<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="container-fluid px-3 px-md-4 py-4 patas-ai-page">
    <?php $this->load->view('components/header', [
        'title' => 'PatasAI', 'subtitle' => 'Asisten Cerdas Ekosistem SASTI', 'full_width' => true
    ]); ?>

    <div class="patas-hero mt-4 p-4 p-lg-5 rounded-4 text-white shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge rounded-pill text-bg-light text-primary mb-3"><i class="bi bi-stars me-1"></i> Controlled Tools STEP 3</span>
                <h2 class="fw-bold mb-2">Selamat datang, <?= html_escape($user_context['nama']) ?></h2>
                <p class="fs-5 mb-2">Apa yang ingin Anda ketahui tentang sekolah hari ini?</p>
                <p class="mb-0 opacity-75">Memahami data, membantu mengambil langkah, tetap memanusiakan keputusan.</p>
            </div>
            <div class="col-lg-4 text-lg-end d-none d-lg-block"><i class="bi bi-robot patas-hero-icon" aria-hidden="true"></i></div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <div class="card-header bg-white border-0 px-4 pt-4 pb-2">
                    <h5 class="fw-bold mb-1"><i class="bi bi-chat-dots text-primary me-2"></i>Percakapan</h5>
                    <p class="text-muted small mb-0">Fitur percakapan belum terhubung ke provider AI.</p>
                </div>
                <div class="card-body px-4 py-3">
                    <div id="patas-notice" class="alert alert-primary d-flex gap-3 align-items-start mb-4" role="status">
                        <i class="bi bi-info-circle-fill mt-1"></i>
                        <div>PatasAI sedang dalam tahap pengembangan. Fitur percakapan AI akan diaktifkan pada tahap berikutnya.</div>
                    </div>
                    <div class="patas-chat-placeholder rounded-4 p-4 d-flex flex-column justify-content-center align-items-center text-center">
                        <div class="patas-avatar mb-3"><i class="bi bi-stars"></i></div>
                        <h6 class="fw-bold">Ruang percakapan siap dikembangkan</h6>
                        <p class="text-muted small mb-0">Belum ada pertanyaan atau jawaban yang disimpan pada tahap ini.</p>
                    </div>
                </div>
                <div class="card-footer bg-white border-top p-3 p-md-4">
                    <form id="patas-chat-form" class="d-flex flex-column flex-sm-row gap-2" novalidate>
                        <label for="patas-prompt" class="visually-hidden">Pertanyaan untuk PatasAI</label>
                        <input id="patas-prompt" class="form-control rounded-pill px-4" type="text" maxlength="500" placeholder="Tanyakan sesuatu kepada PatasAI..." autocomplete="off">
                        <button class="btn btn-primary rounded-pill px-4 flex-shrink-0" type="submit"><i class="bi bi-send me-1"></i> Kirim</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100"><div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-activity text-primary me-2"></i>Status PatasAI</h5>
                <div class="d-grid gap-2">
                    <?php foreach ($module_status as $status): ?>
                        <div class="d-flex align-items-center justify-content-between rounded-3 border px-3 py-2">
                            <span><?= html_escape($status['label']) ?></span>
                            <span class="<?= $status['ready'] ? 'text-success' : 'text-secondary' ?>" aria-label="<?= $status['ready'] ? 'Siap' : 'Belum tersedia' ?>">
                                <i class="bi <?= $status['ready'] ? 'bi-check-circle-fill' : 'bi-circle' ?>"></i>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div></div>
        </div>
    </div>

    <section class="mt-4" aria-labelledby="quick-action-title">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
            <h5 id="quick-action-title" class="fw-bold mb-0">Quick Action</h5>
            <span class="text-muted small">Hanya keterlambatan yang aktif tanpa AI</span>
        </div>
        <div id="patas-tool-result" class="alert d-none" role="status" aria-live="polite"></div>
        <div class="row g-3">
            <?php $actions = [
                ['bi-clock-history','Analisis Keterlambatan',true], ['bi-people','Kondisi Kelas Saya',false],
                ['bi-graph-up-arrow','Analisis Pembelajaran',false], ['bi-person-exclamation','Siswa Perlu Perhatian',false],
                ['bi-search','Cari Tata Tertib',false], ['bi-building','Ringkasan Sekolah',false]
            ]; foreach ($actions as $action): ?>
                <div class="col-sm-6 col-xl-4">
                    <button type="button" class="card patas-action-card border-0 shadow-sm rounded-4 w-100 text-start<?= $action[2] ? ' patas-tool-action' : '' ?>"
                            <?= $action[2] ? 'data-tool="get_lateness_summary"' : 'disabled' ?>>
                        <span class="card-body p-4 d-block">
                            <span class="d-flex justify-content-between align-items-start gap-2">
                                <span class="patas-action-icon"><i class="bi <?= $action[0] ?>"></i></span>
                                <span class="badge rounded-pill <?= $action[2] ? 'text-bg-primary' : 'text-bg-secondary' ?>"><?= $action[2] ? 'Controlled Tool' : 'Segera Hadir' ?></span>
                            </span>
                            <span class="fw-semibold d-block mt-3"><?= html_escape($action[1]) ?></span>
                        </span>
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<style>
.patas-ai-page{min-height:80vh}.patas-hero{background:linear-gradient(135deg,#2563eb 0%,#4338ca 62%,#7c3aed 100%)}
.patas-hero-icon{font-size:7rem;opacity:.18}.patas-chat-placeholder{min-height:260px;background:#f8fafc;border:1px dashed #cbd5e1}
.patas-avatar,.patas-action-icon{display:inline-flex;align-items:center;justify-content:center;color:#fff;background:linear-gradient(135deg,#3b82f6,#7c3aed)}
.patas-avatar{width:58px;height:58px;border-radius:18px;font-size:1.5rem}.patas-action-icon{width:42px;height:42px;border-radius:13px;font-size:1.1rem}
.patas-action-card:disabled{opacity:1;color:inherit;background:#fff;cursor:not-allowed}.patas-tool-action{cursor:pointer;transition:transform .15s ease}.patas-tool-action:hover{transform:translateY(-2px)}@media(max-width:575.98px){.patas-hero{padding:1.5rem!important}.patas-chat-placeholder{min-height:210px}}
</style>
<script>
document.addEventListener('DOMContentLoaded',function(){
    var f=document.getElementById('patas-chat-form'),i=document.getElementById('patas-prompt'),n=document.getElementById('patas-notice');
    if(f&&i&&n)f.addEventListener('submit',function(e){e.preventDefault();i.value='';n.classList.remove('alert-primary');n.classList.add('alert-warning');n.querySelector('div').textContent='PatasAI sedang dalam tahap pengembangan. Fitur percakapan AI akan diaktifkan pada tahap berikutnya.';n.scrollIntoView({behavior:'smooth',block:'nearest'});});
    var action=document.querySelector('.patas-tool-action'),result=document.getElementById('patas-tool-result');
    if(!action||!result)return;
    action.addEventListener('click',function(){
        action.disabled=true;result.className='alert alert-info';result.textContent='Memuat ringkasan keterlambatan terotorisasi...';
        var formData=new FormData();formData.append('tool','get_lateness_summary');formData.append('tool_token','<?= html_escape($tool_token) ?>');
        fetch('<?= base_url('patas-ai/tools/run') ?>',{method:'POST',body:formData,headers:{'X-Requested-With':'XMLHttpRequest'}})
            .then(function(response){return response.json().then(function(body){return {ok:response.ok,body:body};});})
            .then(function(payload){
                if(!payload.ok||!payload.body.success)throw new Error(payload.body.error?payload.body.error.message:'Tool tidak tersedia.');
                result.className='alert alert-success';result.textContent='Jumlah catatan keterlambatan hari ini dalam scope Anda: '+payload.body.data.total_late;
            }).catch(function(error){result.className='alert alert-warning';result.textContent=error.message;})
            .finally(function(){action.disabled=false;});
    });
});
</script>
