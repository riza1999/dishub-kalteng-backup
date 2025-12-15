@if (session('success'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({
                toast: true,
                icon: 'success',
                title: @json(session('success')),
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#dcfce7',
                color: '#065f46',
            })
        });
    </script>
@endif

@if (session('update'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({
                toast: true,
                icon: 'warning',
                title: @json(session('update')),
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: '#fef9c3',
                color: '#854d0e',
            })
        });
    </script>
@endif

@if (session('error'))
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Swal.fire({
                toast: true,
                icon: 'error',
                title: @json(session('error')),
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            })
        });
    </script>
@endif

{{-- untuk Validasi Delete dan Toast delete --}}

<script>
    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".btn-delete").forEach(btn => {
            btn.addEventListener("click", function() {
                const id = this.dataset.id;
                Swal.fire({
                    title: "Apakah Anda Yakin?",
                    text: "Data user akan dihapus permanen!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Ya, hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        console.log("🔥 Dispatch delete ke Livewire dengan ID:", id);
                        Livewire.find(this.closest('[wire\\:id]').getAttribute('wire:id'))
                            .call('delete', id);
                    }
                });
            });
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        Livewire.on("toast", (data) => {
            console.log("Event diterima:", data);

            // Ambil object pertama kalau dikirim sebagai array
            const payload = Array.isArray(data) ? data[0] : data;

            // Default style
            let bg = '#dcfce7'; // hijau muda
            let color = '#065f46'; // teks hijau gelap

            // Kalau event delete → merah muda
            if (payload.message && payload.message.toLowerCase().includes('hapus')) {
                bg = '#fee2e2';    // merah muda
                color = '#991b1b'; // teks merah gelap
            }

            Swal.fire({
                toast: true,
                icon: payload.type,     // "success" / "error"
                title: payload.message, // Pesan
                position: "top-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                background: bg,
                color: color,
            });
        });
    });
</script>

{{-- END valiasi delete --}}

