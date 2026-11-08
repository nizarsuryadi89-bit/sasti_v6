<style>
    .host-active-bg {
        background: #1e293b;
        min-height: calc(100vh - 60px);
        padding: 2rem;
        color: white;
        font-family: 'Inter', sans-serif;
    }
    .question-box {
        background: white;
        color: #0f172a;
        padding: 3rem;
        border-radius: 20px;
        font-size: 2rem;
        font-weight: 700;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        margin-bottom: 2rem;
    }
    .stats-circle {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: #3b82f6;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        border: 8px solid rgba(255,255,255,0.2);
        box-shadow: 0 0 30px rgba(59, 130, 246, 0.5);
    }
    .stats-number {
        font-size: 3rem;
        font-weight: 900;
        line-height: 1;
    }
    .stats-label {
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.8;
    }
    .btn-next {
        background: #10b981;
        color: white;
        border: none;
        padding: 1rem 3rem;
        border-radius: 50px;
        font-size: 1.25rem;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: 0.2s;
        display: inline-block;
    }
    .btn-next:hover {
        background: #059669;
        transform: translateY(-2px);
        color: white;
    }
</style>

<audio id="quizMusic" src="<?= base_url('assets/audio/quiz_bg.mp3') ?>" loop preload="auto" autoplay></audio>

<div class="host-active-bg position-relative">
    <button id="audioToggleBtn" class="btn btn-outline-light position-absolute top-0 end-0 m-4 rounded-circle" style="width: 48px; height: 48px; z-index: 10;" title="Nyalakan Musik">
        <i class="bi bi-volume-mute-fill fs-5"></i>
    </button>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="fs-4 fw-bold">Soal <?= $session->current_soal_index + 1 ?> dari <?= $total_soal ?></div>
        <div class="fs-4 fw-bold opacity-75">PIN: <?= $session->pin ?></div>
    </div>

    <div class="question-box">
        <?= strip_tags($soal->pertanyaan) ?>
        <?php if (!empty($soal->foto)): ?>
            <div class="mt-4">
                <img src="<?= base_url('assets/kuis/' . $soal->foto) ?>" style="max-width: 100%; max-height: 400px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);" alt="Soal Image">
            </div>
        <?php endif; ?>
    </div>

    <div class="text-center mb-5">
        <div class="stats-circle">
            <div class="stats-number" id="answers-count">0</div>
            <div class="stats-label">Jawaban</div>
        </div>
        <div class="mt-3 opacity-75">dari <span id="total-participants">0</span> Peserta</div>
    </div>

    <div class="text-center">
        <div class="form-check form-switch d-inline-flex align-items-center mb-4" style="gap: 0.5rem; background: rgba(255,255,255,0.1); padding: 0.5rem 1.5rem; border-radius: 50px;">
            <input class="form-check-input mt-0" type="checkbox" role="switch" id="auto-next-toggle" checked style="width: 2.5em; height: 1.25em; cursor: pointer;">
            <label class="form-check-label text-white fw-bold" for="auto-next-toggle" style="cursor: pointer; padding-left: 0.5rem;">Otomatis Lanjut (Jika Semua Menjawab)</label>
        </div>
        <br>
        <?php if ($session->current_soal_index + 1 >= $total_soal): ?>
            <a href="<?= base_url('livekuis/end_quiz/' . $session->id) ?>" class="btn-next bg-danger" id="btn-next-action">Selesai Kuis</a>
        <?php else: ?>
            <a href="<?= base_url('livekuis/next_question/' . $session->id) ?>" class="btn-next" id="btn-next-action">Lanjut Soal Berikutnya <i class="bi bi-arrow-right ms-2"></i></a>
        <?php endif; ?>
    </div>
</div>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sessionId = <?= $session->id ?>;
        const soalId = <?= $soal->id ?>;
        const answersCountEl = document.getElementById('answers-count');
        const totalParticipantsEl = document.getElementById('total-participants');
        let currentAnswers = 0;

        // Audio Toggle Logic
        const audioBtn = document.getElementById('audioToggleBtn');
        const quizMusic = document.getElementById('quizMusic');

        function updateAudioBtnState() {
            if (!quizMusic.muted && !quizMusic.paused) {
                audioBtn.innerHTML = '<i class="bi bi-volume-up-fill fs-5"></i>';
                audioBtn.className = 'btn btn-light position-absolute top-0 end-0 m-4 rounded-circle text-primary';
            } else {
                audioBtn.innerHTML = '<i class="bi bi-volume-mute-fill fs-5"></i>';
                audioBtn.className = 'btn btn-outline-light position-absolute top-0 end-0 m-4 rounded-circle text-white';
            }
        }

        audioBtn.addEventListener('click', function() {
            if (quizMusic.muted || quizMusic.paused) {
                quizMusic.muted = false;
                quizMusic.play().catch(e => console.error("Audio error:", e));
            } else {
                quizMusic.muted = true;
                quizMusic.pause();
            }
            updateAudioBtnState();
        });

        // Initialize state
        quizMusic.muted = true;
        updateAudioBtnState();

        function updateStats() {
            fetch('<?= base_url("livekuis/get_answer_stats/") ?>' + sessionId + '/' + soalId)
                .then(res => res.json())
                .then(data => {
                    currentAnswers = data.answered;
                    answersCountEl.textContent = currentAnswers;
                    totalParticipantsEl.textContent = data.total;
                    
                    // Auto-next logic
                    const autoNextEnabled = document.getElementById('auto-next-toggle').checked;
                    if (autoNextEnabled && data.total > 0 && currentAnswers >= data.total) {
                        // Mencegah multiple klik
                        if (!window.autoNextTriggered) {
                            window.autoNextTriggered = true;
                            document.getElementById('btn-next-action').innerHTML = 'Memuat... <i class="spinner-border spinner-border-sm ms-2"></i>';
                            setTimeout(() => {
                                document.getElementById('btn-next-action').click();
                            }, 1000); // Tunggu 1 detik agar host bisa melihat progress bar penuh
                        }
                    }
                });
        }

        updateStats();

        // Initialize Pusher (Instant)
        try {
            var pusher = new Pusher('<?= $pusher_key ?>', {
                cluster: '<?= $pusher_cluster ?>'
            });

            var channel = pusher.subscribe('live-kuis-' + sessionId);
            
            channel.bind('player_answered', function(data) {
                updateStats(); // Refresh the count
            });
        } catch (e) {
            console.log("Pusher fallback active.");
        }

        // AJAX Polling fallback (runs every 10 seconds to save DB connections)
        setInterval(updateStats, 10000);
    });
</script>
