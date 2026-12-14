{{-- resources/views/partials/konfirmasi-hapus.blade.php --}}
{{-- Pakai: tambahkan data-confirm-delete="Nama data" pada <form> hapus --}}
@once
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('submit', function (e) {
        const form = e.target.closest('form[data-confirm-delete]');
        if (!form) return;
        e.preventDefault();

        const nama = form.dataset.confirmDelete;
        const pesan = nama ? '"' + nama + '" akan dihapus permanen.' : 'Data akan dihapus permanen.';

        // Cadangan jika CDN gagal dimuat: tetap minta konfirmasi
        if (typeof Swal === 'undefined') {
            if (confirm(pesan)) form.submit();
            return;
        }

        Swal.fire({
            title: 'Hapus data ini?',
            text: pesan,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#e11d48',
            reverseButtons: true,
            focusCancel: true,
        }).then((hasil) => {
            if (hasil.isConfirmed) form.submit();
        });
    });
</script>
@endonce