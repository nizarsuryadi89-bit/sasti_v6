<style>
    .player-bg {
        background: #f8fafc;
        min-height: calc(100vh - 60px);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        font-family: 'Inter', sans-serif;
    }
    .waiting-card {
        background: white;
        padding: 3rem;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        max-width: 500px;
        width: 100%;
    }
    .loader-bounce {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 2rem;
    }
    .loader-bounce div {
        width: 15px;
        height: 15px;
        background: #4f46e5;
        border-radius: 50%;
        animation: bounce 0.5s alternate infinite;
    }
    .loader-bounce div:nth-child(2) { animation-delay: 0.15s; }
    .loader-bounce div:nth-child(3) { animation-delay: 0.3s; }
    @keyframes bounce {
        from { transform: translateY(0); }
        to { transform: translateY(-15px); }
    }
</style>

<div class="player-bg">
    <!-- Score Badge -->
    <div style="position: absolute; top: 1rem; right: 1rem; background: #fff; padding: 0.5rem 1rem; border-radius: 50px; font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.1); color: #0f172a;">
        <i class="bi bi-star-fill text-warning me-2"></i>Score: <?= number_format($score, 0, ',', '.') ?>
    </div>

    <div class="waiting-card">
        <div class="loader-bounce">
            <div></div><div></div><div></div>
        </div>
        <h3 class="fw-bold text-dark mb-2">Kamu sudah masuk!</h3>
        <p class="text-muted">Lihat layarmu, apakah namamu sudah muncul di layar depan?</p>
        <div class="mt-4 p-3 bg-light rounded-3 fw-bold text-primary">
            Menunggu guru memulai kuis...
        </div>
    </div>
</div>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sessionId = <?= $session->id ?>;

        // Pusher integration (Instant)
        try {
            var pusher = new Pusher('<?= $pusher_key ?>', {
                cluster: '<?= $pusher_cluster ?>'
            });

            var channel = pusher.subscribe('live-kuis-' + sessionId);
            
            channel.bind('quiz_started', function(data) {
                window.location.href = '<?= base_url("livekuis/play") ?>';
            });
        } catch(e) {
            console.log("Pusher tidak terkonfigurasi, menggunakan fallback polling.");
        }

        // AJAX Polling fallback (runs every 10 seconds)
        setInterval(function() {
            fetch('<?= base_url("livekuis/check_status") ?>')
            .then(res => res.json())
            .then(data => {
                if(data.status === 'active') {
                    window.location.href = '<?= base_url("livekuis/play") ?>';
                }
            })
            .catch(err => console.error(err));
        }, 10000);
    });
</script>
