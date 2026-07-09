<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @stack('scripts')
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                @yield('content')
            </main>
        </div>

        <!-- SweetAlert2 Global Notifications & Confirmations -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Toast Config
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });
                
                // Expose to window
                window.SwalToast = Toast;

                @if(session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: {!! json_encode(session('success')) !!},
                        confirmButtonColor: '#2563EB'
                    });
                @endif

                @if(session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: {!! json_encode(session('error')) !!},
                        confirmButtonColor: '#DC2626'
                    });
                @endif

                @if(session('status'))
                    Swal.fire({
                        icon: 'info',
                        title: 'Informasi',
                        text: {!! json_encode(session('status')) !!},
                        confirmButtonColor: '#2563EB'
                    });
                @endif

                @if(session('aging_saved'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Konfigurasi Diperbarui!',
                        text: {!! json_encode(session('aging_saved')) !!},
                        confirmButtonColor: '#2563EB'
                    });
                @endif

                @if(session('download_backup'))
                    setTimeout(() => {
                        const downloadLink = document.createElement('a');
                        downloadLink.href = "{{ route('project-backup.download', ['filename' => session('download_backup')]) }}";
                        document.body.appendChild(downloadLink);
                        downloadLink.click();
                        document.body.removeChild(downloadLink);
                    }, 500);
                @endif

                @if($errors->any())
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan Validasi',
                        text: 'Silakan periksa kembali isian form Anda.',
                        confirmButtonColor: '#DC2626'
                    });
                @endif

                // Global Form Confirm Interceptor
                document.addEventListener('submit', function(e) {
                    const form = e.target;
                    if (form.hasAttribute('data-confirm')) {
                        e.preventDefault();
                        const message = form.getAttribute('data-confirm') || 'Apakah Anda yakin?';
                        const doubleConfirm = form.getAttribute('data-double-confirm');
                        
                        Swal.fire({
                            title: 'Konfirmasi',
                            text: message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#DC2626',
                            cancelButtonColor: '#6B7280',
                            confirmButtonText: 'Ya, Lanjutkan!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                if (doubleConfirm) {
                                    Swal.fire({
                                        title: 'Konfirmasi Terakhir',
                                        text: doubleConfirm,
                                        icon: 'warning',
                                        showCancelButton: true,
                                        confirmButtonColor: '#DC2626',
                                        cancelButtonColor: '#6B7280',
                                        confirmButtonText: 'Ya, Hapus Semua!',
                                        cancelButtonText: 'Batal'
                                    }).then((secondResult) => {
                                        if (secondResult.isConfirmed) {
                                            form.removeAttribute('data-confirm');
                                            form.submit();
                                        }
                                    });
                                } else {
                                    form.removeAttribute('data-confirm');
                                    form.submit();
                                }
                            }
                        });
                    }
                });
            });
        </script>
    </body>
</html>
