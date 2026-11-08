<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: 'Izin Masuk berhasil disimpan!',
    confirmButtonText: 'Cetak Surat Izin Masuk',
    allowOutsideClick: false
}).then((result) => {
    if (result.isConfirmed) {
        window.location.href = "<?= site_url('surat/cetak_surat_izin_masuk/' . $nim) ?>";
    }
});
</script>
