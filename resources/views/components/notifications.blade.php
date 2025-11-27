<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))
    <script>
        Swal.fire({
            title: "Berhasil!",
            text: "{{ session('success') }}",
            icon: "success",
            timer: 2000,
            showConfirmButton: false
        });
    </script>
@endif

@if (session('error') || session('gagal'))
    <script>
        Swal.fire({
            title: "Gagal!",
            text: "{{ session('error') ?? session('gagal') }}",
            icon: "error",
        });
    </script>
@endif
