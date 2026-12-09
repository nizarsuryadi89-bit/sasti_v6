<style>
  /* Consolidated Mobile Dock CSS */
  .mobile-dock {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    z-index: 1050;
    background: white !important;
    border-top: 1px solid #f1f5f9 !important;
    border-radius: 24px 24px 0 0;
    box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.05);
    padding: 0.6rem 0.25rem calc(0.4rem + env(safe-area-inset-bottom)) !important;
    transition: all 0.3s ease;
    display: flex;
    justify-content: space-around;
  }

  .dock-item {
    color: #94a3b8 !important;
    font-size: 0.6rem;
    font-weight: 600;
    transition: all 0.3s ease;
    padding: 0.3rem 0 !important;
    display: flex !important;
    flex-direction: column;
    align-items: center;
    gap: 3px;
    border: none !important;
    outline: none !important;
    flex: 1;
    text-decoration: none !important;
  }

  .dock-item i {
    font-size: 1.35rem;
    line-height: 1;
    transition: all 0.3s ease;
  }

  .dock-item span {
    display: block;
    line-height: 1.1;
  }

  .dock-item.active {
    color: #1e293b !important;
  }

  .dock-item.active i {
    color: #6366f1 !important;
    transform: translateY(-2px);
  }

  /* Mobile Alignment */
  @media (max-width: 767.98px) {
    body { padding-bottom: 85px; }
  }

  /* Simulated Mobile on Desktop (For Students) */
  @media (min-width: 768px) {
    <?php if ($this->session->userdata('level') == 'siswa'): ?>
    .mobile-dock {
      left: 50% !important;
      right: auto !important;
      transform: translateX(-50%) !important;
      width: 450px !important;
      border-right: 1px solid #f1f5f9;
      border-left: 1px solid #f1f5f9;
    }
    <?php endif; ?>
  }
</style>

<!-- Modern Bottom Dock for Mobile -->
<nav class="mobile-dock <?= ($this->session->userdata('level') == 'siswa') ? '' : 'd-md-none' ?>">
  <a class="dock-item <?= (current_url() == base_url('home')) ? 'active' : '' ?>" href="<?= base_url('home') ?>">
    <i class="bi bi-grid-1x2-fill"></i><span>Home</span>
  </a>
  
  <a class="dock-item <?= (current_url() == base_url('home/mapel') || strpos(current_url(), 'home/materi_siswa') !== false || strpos(current_url(), 'home/kuis_siswa') !== false || strpos(current_url(), 'home/kerjakan_kuis') !== false) ? 'active' : '' ?>" href="<?= base_url('home/mapel') ?>">
    <i class="bi bi-journals"></i><span>Mapel</span>
  </a>

  <?php if ($this->session->userdata('level') == 'siswa'): ?>
    <a class="dock-item <?= (strpos(current_url(), 'portfolio') !== false) ? 'active' : '' ?>" href="<?= base_url('portfolio') ?>">
      <i class="bi bi-person-badge-fill"></i><span>Portfolio</span>
    </a>
  <?php endif; ?>

  <a class="dock-item <?= (current_url() == base_url('profile')) ? 'active' : '' ?>" href="<?= base_url('profile') ?>">
    <i class="bi bi-person-circle"></i><span>Profil</span>
  </a>

  <?php if ($this->session->userdata('user_id')): ?>
    <a class="dock-item" href="#" id="btnLogoutMobile">
      <i class="bi bi-box-arrow-right"></i><span>Logout</span>
    </a>
  <?php else: ?>
    <a class="dock-item" href="<?= base_url('auth') ?>">
      <i class="bi bi-box-arrow-in-right"></i><span>Login</span>
    </a>
  <?php endif; ?>
</nav>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var btnLogoutMobile = document.getElementById('btnLogoutMobile');
    if (btnLogoutMobile) {
      btnLogoutMobile.addEventListener('click', function (e) {
        e.preventDefault();
        Swal.fire({
          title: 'Logout?',
          text: 'Anda yakin ingin logout?',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Ya, Logout',
          cancelButtonText: 'Batal'
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = '<?= base_url('auth/logout') ?>';
          }
        });
      });
    }

    <?php if ($this->session->userdata('username')): ?>
    // Auto-logout inactivity timer (7200 seconds / 2 hours)
    let idleTime = 0;
    const maxIdleTime = 7200; // in seconds

    const idleInterval = setInterval(function() {
      idleTime++;
      if (idleTime >= maxIdleTime) {
        clearInterval(idleInterval);
        Swal.fire({
          title: 'Sesi Berakhir',
          text: 'Demi keamanan, sesi Anda telah ditutup karena tidak ada aktivitas dalam waktu lama.',
          icon: 'info',
          confirmButtonText: 'Login Kembali',
          allowOutsideClick: false
        }).then(() => {
          window.location.href = '<?= base_url('auth/logout') ?>';
        });
        
        setTimeout(() => {
          window.location.href = '<?= base_url('auth/logout') ?>';
        }, 3000); // Fallback force redirect
      }
    }, 1000);

    const resetIdleTime = function() {
      idleTime = 0;
    };
    
    ['mousemove', 'keydown', 'mousedown', 'touchstart', 'scroll'].forEach(evt => {
        document.addEventListener(evt, resetIdleTime, { passive: true });
    });
    <?php endif; ?>
  });
</script>

<?php if (in_array($this->session->userdata('level'), ['guru', 'admin', 'superadmin', 'administrator', 'kepsek'])): ?>
  <?php $this->load->view('dashboard/modal_inbox_guru'); ?>
<?php endif; ?>
</body>

</html>