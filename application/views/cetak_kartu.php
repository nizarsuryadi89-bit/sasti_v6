<!DOCTYPE html>
<html>
<!-- Bagian halaman HTML yang akan konvert -->

<head>
	<meta charset='UTF-8'>
	<!-- <link rel="shortcut icon" href="<?= base_url('asset/kartu/logo/') . $sekolah['logo']; ?>"> -->
	<title>Cetak Kartu Pelajar</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
</head>
<style>
	@media print {
		* {
			-webkit-print-color-adjust: exact;
		}

		.no-print {
			display: none !important;
		}
	}

	.btn {
		display: inline-block;
		padding: 8px 16px;
		background-color: #6c757d;
		color: white;
		text-decoration: none;
		border-radius: 4px;
		border: none;
		cursor: pointer;
		font-size: 14px;
	}

	.btn:hover {
		background-color: #5a6268;
		color: white;
		text-decoration: none;
	}

	.bi {
		display: inline-block;
		width: 1em;
		height: 1em;
		vertical-align: -0.125em;
	}

	.me-2 {
		margin-right: 0.5rem;
	}
</style>

<body onload='setTimeout(function(){ window.print(); }, 1000)'
	style="font-family: arial;font-size: 12px;position:absolute;">
	<!-- Tombol Kembali (hanya tampil di layar, tidak di print) -->
	<div class="no-print" style="position: fixed; top: 20px; left: 20px; z-index: 1000;">
		<a href="javascript:history.back()" class="btn btn-secondary" id="backButton">
			<i class="bi bi-arrow-left me-2"></i>Kembali ke Halaman Sebelumnya
		</a>
	</div>

	<?php if (empty($siswa)): ?>
		<div style="text-align: center; padding: 50px; font-family: arial;">
			<h3>Tidak ada data siswa untuk dicetak</h3>
			<p>Silakan kembali ke halaman kartu siswa dan pilih filter yang sesuai.</p>
		</div>
	<?php else: ?>
		<!-- Informasi jumlah kartu -->
		<div class="no-print"
			style="text-align: center; padding: 20px; font-family: arial; background-color: #f8f9fa; margin-bottom: 20px; border-radius: 5px;">
			<h4>Jumlah Kartu yang Akan Dicetak: <?= count($siswa) ?> kartu</h4>
			<?php
			$filter_info = array();
			if ($this->input->get('rombel')) {
				// Ambil nama rombel dari database
				$CI =& get_instance();
				$CI->load->model('Guru_model');
				$rombel_data = $CI->Guru_model->rombel_aktif()->result();
				$rombel_nama = '';
				foreach ($rombel_data as $r) {
					if ($r->rombel_id == $this->input->get('rombel')) {
						$rombel_nama = $r->rombel_nama;
						break;
					}
				}
				$filter_info[] = 'Rombel: ' . $rombel_nama;
			}
			if ($this->input->get('search')) {
				$filter_info[] = 'Pencarian: "' . $this->input->get('search') . '"';
			}
			if (!empty($filter_info)) {
				echo '<p><strong>Filter Aktif:</strong> ' . implode(', ', $filter_info) . '</p>';
			}
			?>
			<p>Halaman ini akan otomatis membuka dialog cetak.</p>
		</div>
		<?php foreach ($siswa as $s):
			if ($s->jenis_kelamin == 'p') {
				$jk = "Perempuan";
			} else {
				$jk = "Laki - Laki";
			}
			?>
			<div
				style="position: relative; width: 750px; height: 243px; margin: 50px; background-image: url('<?= base_url('assets/kpel2.png') ?>');">
				<img style="position: absolute;padding-left: 12px;padding-top: 5px;" class="img-responsive img" alt="logo image"
					src="<?= base_url('assets/logo_jabar.png') ?>" width="50px">
				<img style="position: absolute;padding-left: 312px;padding-top: 5px;" class="img-responsive img"
					alt="dinas image" src="<?= base_url('assets/logo_patas.png') ?>" width="50px">
				<!-- <img style="position: absolute;margin-left: 400px;margin-top: 145px;" src="<?= base_url('assets/images/' . $s->qr_code); ?>" width="65px" height="65px"> -->
				<p
					style="position: absolute; font-family: arial; font-size: 9px; color: #0000000; margin-top: 15px; padding-left: 90px;text-transform: uppercase; text-align: center;">
					<?= $sekolah['lembaga']; ?><br><?= $sekolah['domisili']; ?> <br><b
						style="font-size: 11px"><?= $sekolah['sekolah']; ?> 		<?= $sekolah['lokasi']; ?></b></p>
				<p style="padding-left: 123px;padding-top: 70px; font-family: arial;"><b>KARTU PELAJAR</b></p>
				<?php if (!empty($s->foto) && file_exists('./assets/foto_siswa/' . $s->foto)): ?>
					<img style="border: 1px solid #ffffff;position: absolute;margin-left: 20px;margin-top: -20px;width:70px;height:85px;object-fit:cover;"
						alt="<?= htmlspecialchars($s->nama) ?>" src="<?= base_url('assets/foto_siswa/' . $s->foto) ?>">
				<?php else:
					$words = explode(" ", trim($s->nama));
					$initials = strtoupper(substr($words[0], 0, 1));
					if (count($words) > 1) {
						$initials .= strtoupper(substr($words[1], 0, 1));
					}
					?>
					<div
						style="border: 1px solid #ffffff;position: absolute;margin-left: 20px;margin-top: -20px;width:70px;height:85px;background-color:#e2e8f0;color:#475569;display:flex;align-items:center;justify-content:center;font-size:24px;font-weight:bold;font-family:arial;line-height:85px;text-align:center;">
						<?= $initials ?>
					</div>
				<?php endif; ?>
				<table style="margin-top: -10px;padding-left: 100px; position: relative;font-family: arial;font-size: 11px;">
					<tr>
						<td>Nama</td>
						<td>:</td>
						<td><?= $s->nama; ?></td>
					</tr>
					<tr>
						<td>NIS</td>
						<td>:</td>
						<td><?= $s->nim; ?></td>
					</tr>
					</tr>
					<tr>
						<td>TTL</td>
						<td>:</td>
						<td>
							<?php
							$tgl = strtotime($s->tgl_lahir);
							$bulan_indo = array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
							$tgl_indo = date('j', $tgl) . ' ' . $bulan_indo[(int) date('m', $tgl)] . ' ' . date('Y', $tgl);
							?>
							<?= $s->tempat_lahir; ?>, <?= $tgl_indo; ?>
						</td>
					</tr>
					<!-- <tr>
					<td>Tanggal Lahir</td>
					<td>:</td>
					<td><?= $s->tgl_lahir; ?></td>
				</tr> -->
					<tr>
						<td>Jenis Kelamin</td>
						<td>:</td>
						<td><?= $jk; ?></td>
					</tr>
					<tr>
						<td style="vertical-align: top;">Alamat</td>
						<td style="vertical-align: top;">:</td>
						<td style="vertical-align: top; width: 220px; line-height: 1.2; word-wrap: break-word;">
							<div
								style="max-height: 26px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; text-overflow: ellipsis;">
								<?= $s->alamat_lengkap; ?>
							</div>
						</td>
					</tr>
					<!-- <tr>
					<td>Berlaku</td>
					<td>:</td>
					<td>Selama Menjadi Siswa/i</td>
				</tr> -->
				</table>
				<p style="padding-left: 10px;font-size: 10px; margin-top: 20px; font-family: arial;position: absolute;">Alamat:
					<?= $sekolah['alamat']; ?> - Kode Pos <?= $sekolah['kode_pos']; ?><br> Email: <?= $sekolah['email']; ?>|
					Telp: <?= $sekolah['telepon']; ?><br>Website: <?= $sekolah['website']; ?></p>
				<br><br>
				<div style="position: absolute; left: 390px; top: 15px; width: 340px; font-family: arial;">
					<div style="text-align: center; font-weight: bold; font-size: 11px; margin-bottom: 4px;">Ketentuan
						Penggunaan Kartu</div>
					<ol
						style="padding-left: 15px; margin: 0; color: #000; font-size: 9px; line-height: 1.2; text-align: justify; padding-right: 5px;">
						<?= $sekolah['visi_misi']; ?>
					</ol>
				</div>
				<div style="position: absolute; left: 390px; bottom: 10px; width: 340px; display: flex; align-items: center; justify-content: center;">
					<!-- QR Code -->
					<div style="flex: 0 0 auto; margin-right: 15px;">
						<img style="border: 2px solid #ffffff; border-radius: 6px; background-color: #ffffff; padding: 2px; box-shadow: 0 2px 4px rgba(0,0,0,0.15);"
							src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=<?= $s->nim ?>&margin=0"
							width="60px" height="60px">
					</div>

					<!-- Tanda Tangan -->
					<div style="flex: 1; position: relative; text-align: center;">
						<p style="margin: 0; font-size: 10px; font-family: arial; line-height: 1.2;">
							<?= $sekolah['kota']; ?>,
							<?php
							$tanggal = "17";
							$bulan = array(1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
							$bulan = $bulan[date("7")];
							echo $tanggal . " " . $bulan . " 2026";
							?>
							<br>
							Kepala Sekolah, <br>
							<?= $sekolah['sekolah']; ?> Tasikmalaya
						</p>
						<div style="position: relative; height: 25px; margin: 0;">
						<img style="position: absolute; left: 10px; top: -25px; width: 65px; z-index: 1;" src="<?= base_url('assets/' . $sekolah['stempel']) ?>">
						<img style="position: absolute; left: 45px; top: -25px; width: 75px; z-index: 2;" src="<?= base_url('assets/' . $sekolah['tanda_tangan']) ?>">
					</div>
						<p
							style="margin: 0; font-size: 10px; font-family: arial; line-height: 1.2; position: relative; z-index: 3;">
							<b><u><?= htmlspecialchars($sekolah['kepsek']); ?></u></b><br>
							NIP. <?= htmlspecialchars($sekolah['nip']); ?>
						</p>
					</div>
				</div>
			</div>

		<?php endforeach ?>
	<?php endif; ?>

	<script>
		// Deteksi ketika print dialog ditutup
		window.addEventListener('afterprint', function () {
			// Tampilkan pesan sukses
			setTimeout(function () {
				alert('Cetak kartu selesai!');
			}, 500);
		});

		// Deteksi jika user membatalkan print
		let printTimeout = setTimeout(function () {
			// Jika setelah 5 detik belum ada print, berarti user membatalkan
			console.log('Print mungkin dibatalkan oleh user');
		}, 5000);

		window.addEventListener('beforeprint', function () {
			clearTimeout(printTimeout);
		});

		// Tambahkan event listener untuk tombol kembali
		document.addEventListener('DOMContentLoaded', function () {
			const backButton = document.getElementById('backButton');
			if (backButton) {
				backButton.addEventListener('click', function (e) {
					// Jika masih dalam proses print, konfirmasi
					if (window.matchMedia && window.matchMedia('print').matches) {
						e.preventDefault();
						if (confirm('Apakah Anda yakin ingin kembali? Proses cetak akan dibatalkan.')) {
							window.location.href = this.href;
						}
					}
				});
			}
		});
	</script>
</body>

</html>