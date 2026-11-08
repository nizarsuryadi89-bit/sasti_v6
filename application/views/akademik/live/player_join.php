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
    .join-card {
        background: white;
        padding: 3rem;
        border-radius: 20px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        max-width: 400px;
        width: 100%;
    }
</style>

<div class="player-bg">
    <div class="join-card">
        <i class="bi bi-controller text-primary mb-3" style="font-size: 4rem;"></i>
        <h3 class="fw-bold text-dark mb-4">Gabung Live Kuis</h3>
        
        <form action="<?= base_url('livekuis/join_submit') ?>" method="post" id="form-join">
            <input type="text" class="form-control form-control-lg text-center fw-bold mb-3" name="pin" placeholder="PIN Kuis" required style="letter-spacing: 5px;">
            <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold" id="btn-join">Masuk</button>
        </form>
        <div id="join-error" class="text-danger mt-3 fw-bold d-none"></div>
    </div>
</div>

<script>
    document.getElementById('form-join').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-join');
        const err = document.getElementById('join-error');
        btn.disabled = true;
        btn.textContent = 'Memproses...';
        
        const formData = new FormData(this);
        fetch(this.action, {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = data.redirect;
            } else {
                err.textContent = data.message;
                err.classList.remove('d-none');
                btn.disabled = false;
                btn.textContent = 'Masuk';
            }
        });
    });
</script>
