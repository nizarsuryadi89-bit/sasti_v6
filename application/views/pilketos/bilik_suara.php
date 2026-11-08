<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilik Suara - Pilketos</title>
    <!-- Include Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Full Screen Kiosk App Style */
        .kiosk-header {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
            color: white;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .kiosk-header h1 {
            font-weight: 700;
            margin: 0;
            font-size: 2rem;
            letter-spacing: 1px;
        }

        .kiosk-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        /* Sections */
        .section-login, .section-voting {
            display: none; /* Controlled by JS */
            width: 100%;
        }

        .section-login.active, .section-voting.active {
            display: block;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Login Card */
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            max-width: 450px;
            margin: 0 auto;
            padding: 3rem;
        }

        .login-card .form-control {
            padding: 0.8rem 1rem;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            font-size: 1.1rem;
        }

        .login-card .form-control:focus {
            border-color: #3b82f6;
            box-shadow: none;
        }

        .btn-kiosk {
            padding: 0.8rem 2rem;
            font-weight: 600;
            font-size: 1.2rem;
            border-radius: 50px;
            transition: all 0.2s;
        }

        /* Candidate Cards */
        .candidates-container {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: 0 auto;
        }

        .candidate-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            width: 320px;
            overflow: hidden;
            transition: transform 0.3s;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .candidate-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.12);
        }

        .candidate-number {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #ef4444;
            color: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.5rem;
            box-shadow: 0 4px 10px rgba(239,68,68,0.4);
            z-index: 10;
        }

        .candidate-img {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-bottom: 5px solid #3b82f6;
        }

        .candidate-info {
            padding: 1.5rem;
            text-align: center;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .candidate-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }

        .candidate-slogan {
            color: #64748b;
            font-size: 0.95rem;
            font-style: italic;
            margin-bottom: 1.5rem;
            flex: 1;
        }

        .user-welcome {
            background: #dbeafe;
            color: #1e40af;
            padding: 1rem 2rem;
            border-radius: 50px;
            display: inline-block;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 2rem;
            border: 2px solid #bfdbfe;
        }

        .fullscreen-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            opacity: 0.2;
            transition: opacity 0.3s;
        }
        .fullscreen-btn:hover {
            opacity: 1;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="kiosk-header">
        <div class="container d-flex justify-content-center align-items-center gap-3 gap-md-5">
            <div class="bg-white p-2 rounded-3 shadow-sm d-none d-sm-block">
                <img src="<?= base_url('assets/logo_sasti_baru.png') ?>" alt="Logo SASTI" style="height: 55px;">
            </div>
            
            <div>
                <h1>🗳️ BILIK SUARA E-VOTING</h1>
                <p class="mb-0 mt-2 text-white-50 fs-5 fw-medium">Pemilihan Ketua OSIS SMA Negeri 4 Tasikmalaya</p>
            </div>
            
            <div class="bg-white p-2 rounded-circle shadow-sm d-none d-sm-block" style="width: 75px; height: 75px; display: flex; align-items: center; justify-content: center;">
                <img src="<?= base_url('assets/logo_patas.png') ?>" alt="Logo SMAN 4" style="height: 55px;">
            </div>
        </div>
    </header>

    <main class="kiosk-content">
        <!-- SECTION: LOGIN -->
        <section id="sectionLogin" class="section-login active">
            <div class="login-card">
                <div class="text-center mb-4">
                    <i class="bi bi-person-badge-fill text-primary" style="font-size: 4rem;"></i>
                    <h2 class="fw-bold mt-2 text-dark">Selamat Datang</h2>
                    <p class="text-muted">Silakan masukkan NIS dan Password Anda untuk menggunakan hak suara.</p>
                </div>
                
                <form id="formLogin" autocomplete="off">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">NIS / Username</label>
                        <input type="text" class="form-control form-control-lg text-center fw-bold" id="inputUsername" required placeholder="Ketik NIS Anda">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary">Password</label>
                        <input type="password" class="form-control form-control-lg text-center" id="inputPassword" required placeholder="••••••••">
                    </div>
                    <button type="submit" class="btn btn-primary btn-kiosk w-100" id="btnLogin">
                        <i class="bi bi-box-arrow-in-right me-2"></i> MASUK KE BILIK
                    </button>
                </form>
            </div>
        </section>

        <!-- SECTION: VOTING -->
        <section id="sectionVoting" class="section-voting">
            <div class="text-center">
                <div class="user-welcome">
                    <i class="bi bi-person-circle me-2"></i> Hai, <span id="displayNamaUser">Siswa</span>! Silakan pilih kandidat terbaik Anda.
                </div>
                
                <div class="candidates-container" id="candidatesList">
                    <!-- Candidates will be loaded here via AJAX -->
                </div>
            </div>
        </section>
    </main>

    <!-- Fullscreen toggle -->
    <button class="btn btn-secondary rounded-circle fullscreen-btn" id="btnFullscreen" title="Toggle Fullscreen">
        <i class="bi bi-arrows-fullscreen"></i>
    </button>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        const BASE_URL = '<?= base_url() ?>';
        
        $(document).ready(function() {
            // -- FULLSCREEN LOGIC --
            $('#btnFullscreen').click(function() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen().catch(err => {
                        console.log(`Error attempting to enable fullscreen: ${err.message}`);
                    });
                } else {
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                    }
                }
            });

            // -- LOGIN LOGIC --
            $('#formLogin').on('submit', function(e) {
                e.preventDefault();
                const username = $('#inputUsername').val();
                const password = $('#inputPassword').val();
                const $btn = $('#btnLogin');
                
                // Set loading state
                $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Memeriksa...');

                $.ajax({
                    url: BASE_URL + 'bilik/api_login',
                    type: 'POST',
                    data: { username: username, password: password },
                    dataType: 'json',
                    success: function(res) {
                        $btn.prop('disabled', false).html('<i class="bi bi-box-arrow-in-right me-2"></i> MASUK KE BILIK');
                        
                        if(res.status === 'success') {
                            // Tampilkan nama user
                            $('#displayNamaUser').text(res.data.nama);
                            // Sembunyikan login, tampilkan voting
                            loadCandidates();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Login Gagal',
                                text: res.message,
                                confirmButtonColor: '#3b82f6'
                            });
                            $('#inputPassword').val('');
                        }
                    },
                    error: function() {
                        $btn.prop('disabled', false).html('<i class="bi bi-box-arrow-in-right me-2"></i> MASUK KE BILIK');
                        Swal.fire('Error', 'Terjadi kesalahan jaringan.', 'error');
                    }
                });
            });

            // -- LOAD CANDIDATES --
            function loadCandidates() {
                Swal.fire({
                    title: 'Menyiapkan Surat Suara...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });

                $.ajax({
                    url: BASE_URL + 'bilik/api_calon',
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        Swal.close();
                        if(res.status === 'success') {
                            renderCandidates(res.data);
                            $('#sectionLogin').removeClass('active');
                            $('#sectionVoting').addClass('active');
                        } else {
                            Swal.fire('Error', res.message, 'error');
                            doLogout();
                        }
                    },
                    error: function() {
                        Swal.close();
                        Swal.fire('Error', 'Gagal memuat daftar calon.', 'error');
                        doLogout();
                    }
                });
            }

            function renderCandidates(data) {
                let html = '';
                if(data.length === 0) {
                    html = '<div class="alert alert-warning w-100 fs-4">Belum ada kandidat yang terdaftar.</div>';
                } else {
                    data.forEach(function(c) {
                        html += `
                        <div class="candidate-card">
                            <div class="candidate-number">${c.no_urut}</div>
                            <img src="${c.foto}" class="candidate-img" alt="${c.nama}" onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(c.nama)}&size=320&background=random'">
                            <div class="candidate-info">
                                <div class="candidate-name">${c.nama}</div>
                                <div class="candidate-slogan">"${c.slogan}"</div>
                                <button class="btn btn-primary btn-lg w-100 rounded-pill fw-bold btn-vote" data-id="${c.id}" data-name="${c.nama}" data-no="${c.no_urut}">
                                    <i class="bi bi-check-circle-fill me-2"></i> P I L I H
                                </button>
                            </div>
                        </div>
                        `;
                    });
                }
                $('#candidatesList').html(html);
            }

            // -- VOTE LOGIC --
            $(document).on('click', '.btn-vote', function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const no = $(this).data('no');

                Swal.fire({
                    title: 'Konfirmasi Pilihan',
                    html: `Apakah Anda yakin ingin memberikan suara untuk:<br><br><b class="fs-3 text-primary">Kandidat No. ${no}</b><br><b class="fs-4">${name}</b>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#ef4444',
                    confirmButtonText: '<i class="bi bi-check-lg"></i> Ya, Saya Yakin!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitVote(id);
                    }
                });
            });

            function submitVote(candidateId) {
                Swal.fire({
                    title: 'Memproses Suara...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading() }
                });

                $.ajax({
                    url: BASE_URL + 'bilik/api_vote',
                    type: 'POST',
                    data: { candidate_id: candidateId },
                    dataType: 'json',
                    success: function(res) {
                        if(res.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: res.message,
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true
                            }).then(() => {
                                doLogout();
                            });
                        } else {
                            Swal.fire('Gagal!', res.message, 'error').then(() => {
                                doLogout(); // Paksa logout kalau ada percobaan curang (sudah milih)
                            });
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Terjadi kesalahan saat memproses suara.', 'error');
                    }
                });
            }

            // -- LOGOUT LOGIC --
            function doLogout() {
                $.ajax({
                    url: BASE_URL + 'bilik/api_logout',
                    type: 'GET',
                    success: function() {
                        // Reset form & UI
                        $('#formLogin')[0].reset();
                        $('#sectionVoting').removeClass('active');
                        $('#sectionLogin').addClass('active');
                    }
                });
            }
        });
    </script>
</body>
</html>
