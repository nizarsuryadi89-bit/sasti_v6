<div class="mesh-bg"></div>

<div class="container py-4">
    <!-- Header -->
    <div class="d-flex align-items-center mb-4 reveal">
        <a href="<?= base_url('pelanggaran_kelas') ?>" class="btn btn-white rounded-circle shadow-sm me-3" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <div>
            <h4 class="fw-bold outfit mb-0">Input Poin Kelas</h4>
            <p class="text-muted small mb-0">Berikan apresiasi atau teguran kolektif</p>
        </div>
    </div>

    <form action="<?= base_url('pelanggaran_kelas/simpan') ?>" method="post" id="formPoinKelas">
        <!-- Class Selection -->
        <div class="glass-card p-4 mb-4 reveal" style="animation-delay: 0.1s;">
            <label class="form-label fw-bold small text-uppercase letter-spacing-1 opacity-75">Pilih Kelas</label>
            <select name="rombel_id" id="rombel_id" class="form-select border-0 shadow-none fs-5 fw-bold outfit" required>
                <option value="" disabled selected>-- Pilih Kelas --</option>
                <?php foreach ($rombel as $r): ?>
                <option value="<?= $r->rombel_id ?>"><?= $r->rombel_nama ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Type Toggle -->
        <div class="row g-3 mb-4 reveal" style="animation-delay: 0.2s;">
            <div class="col-6">
                <input type="radio" class="btn-check" name="tipe" id="tipe_reward" value="reward" checked>
                <label class="btn btn-outline-success w-100 py-3 rounded-4 d-flex flex-column align-items-center gap-2" for="tipe_reward">
                    <i class="bi bi-plus-circle fs-3"></i>
                    <span class="fw-bold small">POIN POSITIF</span>
                </label>
            </div>
            <div class="col-6">
                <input type="radio" class="btn-check" name="tipe" id="tipe_pelanggaran" value="pelanggaran">
                <label class="btn btn-outline-danger w-100 py-3 rounded-4 d-flex flex-column align-items-center gap-2" for="tipe_pelanggaran">
                    <i class="bi bi-dash-circle fs-3"></i>
                    <span class="fw-bold small">POIN NEGATIF</span>
                </label>
            </div>
        </div>

        <!-- Points & Presets -->
        <div class="glass-card p-4 mb-4 reveal" style="animation-delay: 0.3s;">
            <label class="form-label fw-bold small text-uppercase letter-spacing-1 opacity-75">Besar Poin</label>
            <div class="d-flex align-items-center gap-3 mb-3">
                <input type="number" name="point" id="point_input" class="form-control form-control-lg border-0 shadow-none text-center fw-bold fs-2 outfit" placeholder="0" required>
            </div>
            
            <div class="d-flex flex-wrap gap-2 justify-content-center" id="presets_container">
                <!-- Presets will be loaded here via JS -->
            </div>
        </div>

        <!-- Description -->
        <div class="glass-card p-4 mb-5 reveal" style="animation-delay: 0.4s;">
            <label class="form-label fw-bold small text-uppercase letter-spacing-1 opacity-75">Keterangan / Kejadian</label>
            <textarea name="keterangan" id="keterangan" class="form-control border-0 shadow-none" rows="3" placeholder="Contoh: Menang lomba kebersihan kelas atau Lingkungan kotor banyak sampah..." required></textarea>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-lg reveal" style="animation-delay: 0.5s;">
            SIMPAN POIN KELAS
        </button>
    </form>
</div>

<style>
    .btn-check:checked + .btn-outline-success {
        background-color: var(--bs-success);
        color: white;
        border-color: var(--bs-success);
        box-shadow: 0 10px 20px rgba(25, 135, 84, 0.2);
    }
    .btn-check:checked + .btn-outline-danger {
        background-color: var(--bs-danger);
        color: white;
        border-color: var(--bs-danger);
        box-shadow: 0 10px 20px rgba(220, 53, 69, 0.2);
    }
    .preset-btn {
        padding: 8px 16px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid #e2e8f0;
        background: white;
    }
    .preset-btn:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const pointInput = document.getElementById('point_input');
        const keteranganArea = document.getElementById('keterangan');
        const presetsContainer = document.getElementById('presets_container');
        const tipeRadios = document.getElementsByName('tipe');

        const presets = {
            reward: [
                { label: 'Kebersihan Terjaga', point: 10, ket: 'Kelas sangat bersih dan rapi hari ini.' },
                { label: 'Kemenangan Lomba', point: 50, ket: 'Juara dalam kegiatan perlombaan antar kelas.' },
                { label: 'Kekompakan Kelas', point: 15, ket: 'Seluruh siswa kelas kompak dalam kegiatan sekolah.' }
            ],
            pelanggaran: [
                { label: 'Lingkungan Kotor', point: 10, ket: 'Ditemukan banyak sampah di dalam atau depan kelas.' },
                { label: 'Kegaduhan Berlebih', point: 15, ket: 'Kelas sangat gaduh sehingga mengganggu kelas lain.' },
                { label: 'Atribut Tidak Lengkap', point: 20, ket: 'Mayoritas siswa di kelas tidak memakai atribut lengkap.' }
            ]
        };

        function loadPresets(type) {
            presetsContainer.innerHTML = '';
            presets[type].forEach(p => {
                const btn = document.createElement('div');
                btn.className = 'preset-btn';
                btn.innerText = p.label;
                btn.onclick = () => {
                    pointInput.value = p.point;
                    keteranganArea.value = p.ket;
                    // Vibration feedback
                    if (window.navigator.vibrate) window.navigator.vibrate(20);
                };
                presetsContainer.appendChild(btn);
            });
        }

        // Initial load
        loadPresets('reward');

        // Listen for type change
        tipeRadios.forEach(radio => {
            radio.addEventListener('change', (e) => {
                loadPresets(e.target.value);
            });
        });
    });
</script>
