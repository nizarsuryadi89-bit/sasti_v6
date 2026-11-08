<style>
    .lobby-bg {
        background: #4f46e5;
        min-height: calc(100vh - 60px);
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 2rem;
        color: white;
        font-family: 'Inter', sans-serif;
    }
    .pin-box {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 2rem 4rem;
        text-align: center;
        margin-bottom: 2rem;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }
    .pin-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        opacity: 0.9;
    }
    .pin-number {
        font-size: 6rem;
        font-weight: 900;
        letter-spacing: 10px;
        line-height: 1;
        text-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .players-container {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        justify-content: center;
        max-width: 1000px;
        width: 100%;
        margin-top: 2rem;
    }
    .player-card {
        background: rgba(255,255,255,0.9);
        color: #1e293b;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        animation: popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    @keyframes popIn {
        0% { transform: scale(0.5); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }
    .btn-start {
        background: #10b981;
        color: white;
        border: none;
        padding: 1rem 3rem;
        border-radius: 50px;
        font-size: 1.5rem;
        font-weight: 800;
        cursor: pointer;
        transition: 0.2s;
        box-shadow: 0 10px 20px rgba(16, 185, 129, 0.4);
        text-decoration: none;
    }
    .btn-start:hover {
        background: #059669;
        transform: translateY(-3px);
        color: white;
    }
</style>

<audio id="lobbyMusic" src="<?= base_url('assets/audio/lobby.mp3') ?>" loop preload="auto"></audio>
<audio id="joinSfx" src="<?= base_url('assets/audio/join.mp3') ?>" preload="auto"></audio>

<div class="lobby-bg position-relative">
    <button id="audioToggleBtn" class="btn btn-outline-light position-absolute top-0 end-0 m-4 rounded-circle" style="width: 48px; height: 48px;" title="Nyalakan Musik">
        <i class="bi bi-volume-mute-fill fs-5"></i>
    </button>

    <div class="text-center mb-4">
        <h2 class="fw-bold mb-1"><?= htmlspecialchars($session->kuis_judul) ?></h2>
        <p class="opacity-75">Mintalah siswa untuk bergabung menggunakan PIN di bawah ini</p>
    </div>

    <div class="pin-box">
        <div class="pin-title">PIN Kuis:</div>
        <div class="pin-number"><?= $session->pin ?></div>
    </div>

    <div class="d-flex align-items-center justify-content-between w-100 px-md-5 mb-4" style="max-width: 1000px;">
        <div class="fs-4 fw-bold">
            <i class="bi bi-people-fill me-2"></i><span id="player-count">0</span> Siswa Bergabung
        </div>
        <a href="<?= base_url('livekuis/start_quiz/' . $session->id) ?>" class="btn-start" id="btn-start-quiz">Mulai Kuis!</a>
    </div>

    <div class="players-container" id="players-list">
        <!-- Players will be injected here via JS -->
    </div>
</div>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sessionId = <?= $session->id ?>;
        const playersList = document.getElementById('players-list');
        const playerCountEl = document.getElementById('player-count');
        let playerCount = 0;

        function addPlayer(name) {
            const card = document.createElement('div');
            card.className = 'player-card';
            card.textContent = name;
            playersList.appendChild(card);
            playerCount++;
            playerCountEl.textContent = playerCount;
        }

    // Fetch initial players just in case page reloaded
    function fetchPlayers() {
        fetch('<?= base_url("livekuis/get_lobby_participants/" . $session->id) ?>')
            .then(res => res.json())
            .then(data => {
                playersList.innerHTML = '';
                playerCount = 0;
                data.forEach(p => {
                    addPlayer(p.nama);
                });
            });
    }
    
    fetchPlayers();

    // Initialize Pusher (Instant)
    try {
        var pusher = new Pusher('<?= $pusher_key ?>', {
            cluster: '<?= $pusher_cluster ?>'
        });

        var channel = pusher.subscribe('live-kuis-' + sessionId);
        
        channel.bind('player_joined', function(data) {
            fetchPlayers(); // Refresh the list
            
            // Play join sound
            if (!document.getElementById('lobbyMusic').muted) {
                const joinSound = document.getElementById('joinSfx');
                joinSound.currentTime = 0;
                joinSound.play().catch(e => console.log("Audio play blocked"));
            }
        });
    } catch(e) {
        console.log("Pusher fallback active.");
    }

    // Audio Toggle Logic
    const audioBtn = document.getElementById('audioToggleBtn');
    const lobbyMusic = document.getElementById('lobbyMusic');

    function updateLobbyAudioBtnState() {
        if (!lobbyMusic.muted && !lobbyMusic.paused) {
            audioBtn.innerHTML = '<i class="bi bi-volume-up-fill fs-5"></i>';
            audioBtn.className = 'btn btn-light position-absolute top-0 end-0 m-4 rounded-circle text-primary';
        } else {
            audioBtn.innerHTML = '<i class="bi bi-volume-mute-fill fs-5"></i>';
            audioBtn.className = 'btn btn-outline-light position-absolute top-0 end-0 m-4 rounded-circle text-white';
        }
    }

    audioBtn.addEventListener('click', function() {
        if (lobbyMusic.muted || lobbyMusic.paused) {
            lobbyMusic.muted = false;
            lobbyMusic.play().catch(e => console.error("Audio playback blocked", e));
        } else {
            lobbyMusic.muted = true;
            lobbyMusic.pause();
        }
        updateLobbyAudioBtnState();
    });

    // Initialize state
    lobbyMusic.muted = true;
    updateLobbyAudioBtnState();

    // AJAX Polling fallback (runs every 10 seconds to save DB connections)
    setInterval(fetchPlayers, 10000);
});
</script>
