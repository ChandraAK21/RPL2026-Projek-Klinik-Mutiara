<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const msg = urlParams.get('msg');
        const type = urlParams.get('type');

        // 1. Popup untuk Notifikasi Sukses/Gagal lewat URL
        if (msg) {
            Swal.fire({
                title: type === 'error' ? 'Oops!' : 'Berhasil!',
                text: msg,
                icon: type === 'error' ? 'error' : 'success',
                confirmButtonColor: '#0d9488'
            });
            // Bersihkan URL agar popup tidak muncul lagi saat refresh
            window.history.replaceState({}, document.title, window.location.pathname);
        }

        // 2. Mengubah semua link hapus otomatis menjadi Popup Konfirmasi
        const deleteButtons = document.querySelectorAll('a[href*="hapus"], a[href*="batal"]');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.getAttribute('href');

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Tindakan ini tidak dapat dibatalkan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Lanjutkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = url;
                    }
                });
            });
        });
    });
</script>