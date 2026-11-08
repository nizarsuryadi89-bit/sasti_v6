<style>
    .player-bg {
        background: #f8fafc;
        min-height: calc(100vh - 60px);
        padding: 1rem;
        font-family: 'Inter', sans-serif;
    }
    .question-box {
        background: white;
        padding: 1.5rem;
        border-radius: 15px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .options-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    .btn-option {
        border: none;
        padding: 2rem 1rem;
        border-radius: 15px;
        color: white;
        font-weight: bold;
        font-size: 1.2rem;
        cursor: pointer;
        transition: 0.1s;
        box-shadow: 0 5px 0 rgba(0,0,0,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .btn-option:active {
        transform: translateY(5px);
        box-shadow: 0 0 0 rgba(0,0,0,0.2);
    }
    .opt-a { background: #e11d48; }
    .opt-b { background: #2563eb; }
    .opt-c { background: #d97706; }
    .opt-d { background: #16a34a; }
    .opt-e { background: #9333ea; }
    
    .overlay-status {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.8);
        z-index: 1000;
        display: none;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: white;
    }
    .status-icon {
        font-size: 5rem;
        margin-bottom: 1rem;
    }
    .status-text {
        font-size: 2rem;
        font-weight: bold;
    }
    .points-text {
        font-size: 1.2rem;
        opacity: 0.8;
        margin-top: 0.5rem;
    }
    
    .timer-bar-container {
        height: 10px;
        background: #e2e8f0;
        border-radius: 5px;
        margin-bottom: 1.5rem;
        overflow: hidden;
    }
    .timer-bar {
        height: 100%;
        background: #3b82f6;
        width: 100%;
        transition: width 0.1s linear;
    }
</style>

<div class="player-bg" style="position: relative;">
    <!-- Score Badge -->
    <div style="position: absolute; top: 1rem; right: 1rem; background: #fff; padding: 0.5rem 1rem; border-radius: 50px; font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.1); color: #0f172a; z-index: 10;">
        <i class="bi bi-star-fill text-warning me-2"></i>Score: <?= number_format($score, 0, ',', '.') ?>
    </div>

    <div class="timer-bar-container" style="margin-top: 3rem;">
        <div class="timer-bar" id="timer-bar"></div>
    </div>

    <div class="question-box" id="question-text">
        <?= strip_tags($soal->pertanyaan) ?>
        <?php if (!empty($soal->foto)): ?>
            <div class="mt-3">
                <img src="<?= base_url('assets/kuis/' . $soal->foto) ?>" style="max-width: 100%; max-height: 250px; border-radius: 10px;" alt="Soal Image">
            </div>
        <?php endif; ?>
    </div>

    <div class="options-grid" id="options-container">
        <?php 
        $options = ['a', 'b', 'c', 'd', 'e'];
        foreach ($options as $idx => $opt):
            $text_field = 'opsi_' . $opt;
            $foto_field = 'opsi_' . $opt . '_foto';
            
            if (!empty($soal->$text_field)): 
                $text = trim($soal->$text_field);
        ?>
            <button class="btn-option opt-<?= $opt ?>" onclick="submitAnswer('<?= $opt ?>')" <?= ($opt == 'e') ? 'style="grid-column: span 2;"' : '' ?>>
                <div class="d-flex flex-column align-items-center justify-content-center w-100">
                    <?php if ($text !== '-'): ?>
                        <span><?= $text ?></span>
                    <?php endif; ?>
                    
                    <?php if (!empty($soal->$foto_field)): ?>
                        <img src="<?= base_url('assets/kuis/' . $soal->$foto_field) ?>" alt="Option <?= strtoupper($opt) ?>" style="max-height: 120px; max-width: 100%; border-radius: 8px; margin-top: <?= ($text !== '-' && !empty($text)) ? '10px' : '0' ?>; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <?php endif; ?>
                </div>
            </button>
        <?php 
            endif;
        endforeach; 
        ?>
    </div>
</div>

<div class="overlay-status" id="overlay-status">
    <div class="status-icon" id="status-icon"></div>
    <div class="status-text" id="status-text"></div>
    <div class="points-text" id="points-text"></div>
    <div class="mt-4 opacity-50 small">Menunggu soal berikutnya...</div>
</div>

<audio id="sfxCorrect" src="<?= base_url('assets/audio/correct.mp3') ?>" preload="auto"></audio>
<audio id="sfxWrong" src="<?= base_url('assets/audio/wrong.mp3') ?>" preload="auto"></audio>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    let currentSoalId = <?= $soal->id ?>;
    let timeLimit = 30000; // 30 seconds default
    let timeLeft = timeLimit;
    let timerInterval;
    let hasAnswered = false;

    function startTimer() {
        clearInterval(timerInterval);
        timeLeft = timeLimit;
        const bar = document.getElementById('timer-bar');
        
        timerInterval = setInterval(() => {
            timeLeft -= 100;
            let perc = (timeLeft / timeLimit) * 100;
            bar.style.width = perc + '%';
            
            if (timeLeft <= 0) {
                clearInterval(timerInterval);
                if (!hasAnswered) {
                    showStatus(false, 0, "Waktu Habis!");
                }
            }
        }, 100);
    }

    startTimer();

    window.submitAnswer = function(ans) {
        if (hasAnswered || timeLeft <= 0) return;
        hasAnswered = true;
        clearInterval(timerInterval);

        const formData = new FormData();
        formData.append('soal_id', currentSoalId);
        formData.append('answer', ans);
        formData.append('time_left', timeLeft);

        fetch('<?= base_url("livekuis/submit_answer") ?>', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            showStatus(data.is_correct, data.points, data.is_correct ? "Benar!" : "Salah!");
        });
    }

    function showStatus(isCorrect, points, text) {
        const overlay = document.getElementById('overlay-status');
        const icon = document.getElementById('status-icon');
        const textEl = document.getElementById('status-text');
        const ptsEl = document.getElementById('points-text');

        overlay.style.display = 'flex';
        
        if (isCorrect) {
            document.getElementById('sfxCorrect').play().catch(e => console.log('Audio blocked'));
            overlay.style.background = 'rgba(16, 185, 129, 0.95)';
            icon.innerHTML = '<i class="bi bi-check-circle-fill"></i>';
            ptsEl.textContent = '+' + points + ' Points';
        } else {
            document.getElementById('sfxWrong').play().catch(e => console.log('Audio blocked'));
            overlay.style.background = 'rgba(239, 68, 68, 0.95)';
            icon.innerHTML = '<i class="bi bi-x-circle-fill"></i>';
            ptsEl.textContent = '0 Points';
        }
        
        textEl.textContent = text;
    }

    // Initialize Pusher (Instant)
    try {
        var pusher = new Pusher('<?= $pusher_key ?>', {
            cluster: '<?= $pusher_cluster ?>'
        });

        var channel = pusher.subscribe('live-kuis-<?= $session->id ?>');
        
        channel.bind('next_question', function(data) {
            window.location.reload();
        });

        channel.bind('quiz_ended', function(data) {
            window.location.href = '<?= base_url("livekuis/result") ?>';
        });
    } catch(e) {
        console.log("Pusher fallback active.");
    }

    // AJAX Polling fallback (runs every 10 seconds)
    let lastSoalIndex = <?= $session->current_soal_index ?>;
    setInterval(function() {
        fetch('<?= base_url("livekuis/check_status") ?>')
        .then(res => res.json())
        .then(data => {
            if(data.status === 'finished') {
                window.location.href = '<?= base_url("livekuis/result") ?>';
            } else if (data.status === 'active' && data.current_soal_index != lastSoalIndex) {
                window.location.reload();
            }
        })
        .catch(err => console.error(err));
    }, 10000);
</script>
