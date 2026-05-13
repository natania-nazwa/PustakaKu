<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PustakaKu Admin - Beranda</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-light" style="font-family: 'Inter', sans-serif;">

    <!-- DASHBOARD BERANDA -->
    <div id="dashboard-container">
        <div class="d-flex flex-column flex-lg-row min-vh-100">

            <!-- Sidebar Desktop -->
            <aside class="bg-white border-end sticky-top shadow-sm d-none d-lg-flex flex-column"
                style="width: 280px; height: 100vh;">
                <div class="p-4 border-bottom d-flex align-items-center gap-3">
                    <i class="fa-solid fa-book-bookmark fs-4" style="color: #6f42c1;"></i>
                    <span class="fw-bold tracking-wider text-uppercase" style="color: #6f42c1;">PUSTAKAKU</span>
                </div>

                <div class="p-3 flex-grow-1 overflow-auto">
                    <div class="nav nav-pills flex-column gap-2">
                        <a href="/beranda"
                            class="nav-link active rounded-3 py-3 border-0 text-start shadow-sm text-white"
                            style="background-color: #6f42c1;">
                            <i class="fa-solid fa-house me-3"></i> Beranda
                        </a>
                        <a href="/data_buku" class="nav-link text-dark rounded-3 py-3 border-0 text-start">
                            <i class="fa-solid fa-book me-3" style="color: #6f42c1;"></i> Data Buku
                        </a>
                    </div>
                </div>

                <!-- User Profile & Logout -->
                <div class="p-4 border-top mt-auto bg-light">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            @auth
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6f42c1&color=fff"
                                    class="rounded-circle shadow-sm" width="35">
                                <div class="overflow-hidden text-truncate">
                                    <p class="mb-0 fw-bold small text-truncate">{{ Auth::user()->name }}</p>
                                    <p class="mb-0 text-muted" style="font-size: 0.7rem;">Administrator</p>
                                </div>
                            @else
                                <img src="https://ui-avatars.com/api/?name=Guest&background=6f42c1&color=fff"
                                    class="rounded-circle shadow-sm" width="35">
                                <div class="overflow-hidden text-truncate">
                                    <p class="mb-0 fw-bold small text-truncate">Tamu</p>
                                </div>
                            @endauth
                        </div>
                        @auth
                            <button type="button"
                                class="btn btn-link text-danger p-0 border-0 shadow-none link-underline-opacity-0"
                                data-bs-toggle="modal" data-bs-target="#logoutModal">
                                <i class="fa-solid fa-right-from-bracket"></i>
                            </button>
                        @endauth
                    </div>
                </div>
            </aside>

            <!-- Sidebar Mobile (Offcanvas) -->
            <div class="offcanvas offcanvas-start border-0 shadow" tabindex="-1" id="mobileSidebar"
                style="width: 280px;">
                <div class="offcanvas-header border-bottom py-4">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fa-solid fa-book-bookmark fs-4" style="color: #6f42c1;"></i>
                        <span class="fw-bold tracking-wider text-uppercase" style="color: #6f42c1;">PUSTAKAKU</span>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body p-3">
                    <div class="nav nav-pills flex-column gap-2">
                        <a href="{{ Route::has('beranda') ? route('beranda') : '/beranda' }}"
                            class="nav-link active rounded-3 py-3 border-0 text-start shadow-sm text-white"
                            style="background-color: #6f42c1;">
                            <i class="fa-solid fa-house me-3"></i> Beranda
                        </a>
                        <a href="/data_buku" class="nav-link text-dark rounded-3 py-3 border-0 text-start"><i
                                class="fa-solid fa-book me-3" style="color: #6f42c1;"></i> Data Buku</a>
                    </div>
                    @auth
                        <hr>
                        <button type="button" class="btn btn-danger w-100 py-2 rounded-3 mt-3 shadow-sm"
                            data-bs-toggle="modal" data-bs-target="#logoutModal">
                            <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                        </button>
                    @endauth
                </div>
            </div>

            <!-- Bagian Tengah/Kanan -->
            <div class="flex-grow-1 d-flex flex-column overflow-hidden">
                <!-- Navbar Atas -->
                <nav class="navbar navbar-light bg-white border-bottom sticky-top py-3 px-3 px-lg-4 shadow-sm">
                    <div class="container-fluid p-0">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-light border d-lg-none me-3 shadow-none" type="button"
                                data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                                <i class="fa-solid fa-bars" style="color: #6f42c1;"></i>
                            </button>
                            <h5 class="mb-0 fw-bold text-dark d-none d-sm-block">Ringkasan Beranda</h5>
                            <h6 class="mb-0 fw-bold text-dark d-sm-none">Beranda</h6>
                        </div>

                        <div class="ms-auto d-flex align-items-center gap-2 gap-md-3">
                            @auth
                                <div class="text-end d-none d-md-block">
                                    <p class="mb-0 fw-bold small text-dark">{{ Auth::user()->name }}</p>
                                </div>
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6f42c1&color=fff"
                                    class="rounded-circle border border-3 border-white shadow-sm" width="35"
                                    height="35">
                            @endauth
                        </div>
                    </div>
                </nav>

                <!-- Konten Utama -->
                <main class="p-3 p-lg-4 flex-grow-1">
                    <div class="row g-3 g-lg-4 mb-4">
                        <div class="col-12 col-md-4">
                            <div class="card border-0 rounded-4 shadow-sm p-3 p-lg-4 bg-white h-100 text-start">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted small mb-1 fw-medium">Total Buku</p>
                                        <h2 class="fw-bold mb-0 text-dark">{{ number_format($totalBuku) }}</h2>
                                        <small class="text-success fw-bold mt-2 d-block">
                                            <i class="fa-solid fa-arrow-up me-1"></i> +{{ $bukuBaru }} bulan ini
                                        </small>
                                    </div>
                                    <div class="p-3 rounded-4"
                                        style="background-color: rgba(111, 66, 193, 0.1); color: #6f42c1;">
                                        <i class="fa-solid fa-book fs-3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="card border-0 rounded-4 shadow-sm p-3 p-lg-4 bg-white h-100 text-start">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted small mb-1 fw-medium">Total Kategori</p>
                                        <h2 class="fw-bold mb-0 text-dark">{{ $totalKategori }}</h2>
                                        <small class="text-muted mt-2 d-block">Terdaftar</small>
                                    </div>
                                    <div class="bg-success bg-opacity-10 p-3 rounded-4 text-success">
                                        <i class="fa-solid fa-handshake fs-3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="card border-0 rounded-4 shadow-sm p-3 p-lg-4 bg-white h-100 text-start">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <p class="text-muted small mb-1 fw-medium">Total Penulis</p>
                                        <h2 class="fw-bold mb-0 text-dark">{{ $totalPenulis }}</h2>
                                        <small class="text-muted mt-2 d-block">Terdaftar</small>
                                    </div>
                                    <div class="bg-warning bg-opacity-10 p-3 rounded-4 text-warning">
                                        <i class="fa-solid fa-users fs-3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-12 col-xl-8">
                            <div class="card border-0 rounded-4 shadow-sm h-100 text-start">
                                <div class="card-header bg-white border-0 py-4 px-4">
                                    <h6 class="mb-0 fw-bold text-dark"><i class="fa-solid fa-clock-rotate-left me-2"
                                            style="color: #6f42c1;"></i> Aktivitas Terakhir</h6>
                                </div>
                                <div class="card-body p-0 border-top overflow-auto" style="max-height: 300px;">
                                    <div class="list-group list-group-flush">
                                        @forelse ($aktivitas as $item)
                                            <div
                                                class="list-group-item py-3 px-4 border-light bg-transparent d-flex align-items-center gap-3">
                                                <div
                                                    class="bg-info bg-opacity-10 p-2 rounded text-info d-none d-sm-block">
                                                    @if (str_contains($item->judul, 'Tambah') || str_contains($item->judul, 'Penambahan'))
                                                        <i class="fa-solid fa-plus fs-6"></i>
                                                    @elseif(str_contains($item->judul, 'Ubah') || str_contains($item->judul, 'Perubahan'))
                                                        <i class="fa-solid fa-pen fs-6"></i>
                                                    @else
                                                        <i class="fa-solid fa-trash fs-6"></i>
                                                    @endif
                                                </div>
                                                <div class="flex-grow-1 text-truncate">
                                                    <p class="mb-0 fw-bold small">{{ $item->judul }}</p>
                                                    <p class="text-muted mb-0 small">{{ $item->deskripsi }}</p>
                                                </div>
                                                <small class="text-muted text-nowrap">
                                                    {{ \Carbon\Carbon::parse($item->created_at)->diffForHumans() }}
                                                </small>
                                            </div>
                                        @empty
                                            <div class="list-group-item py-4 px-4 text-center text-muted small">
                                                <i class="fa-solid fa-inbox me-2 opacity-50"></i> Belum ada aktivitas.
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                                <div class="card-footer bg-light bg-opacity-50 border-0 text-center py-3">
                                    <a href="/aktivitas" class="btn btn-sm fw-bold border-0 bg-transparent"
                                        style="color: #6f42c1;">Semua Riwayat <i
                                            class="fa-solid fa-arrow-right ms-1"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-xl-4">
                            <div class="card border-0 rounded-4 shadow-sm text-white h-100 overflow-hidden text-start shadow"
                                style="background-color: #6f42c1;">
                                <div class="card-body p-4 position-relative" style="z-index: 2;">
                                    <h5 class="fw-bold mb-3 text-white">Layanan Cepat</h5>
                                    <p class="small mb-4 text-white-50">Kelola data perpustakaan lebih cepat melalui
                                        menu shortcut ini.</p>
                                    <div class="d-grid gap-2">
                                        <a href="/tambah"
                                            class="btn btn-light btn-sm fw-bold py-2 rounded-3 shadow-none text-start px-3"
                                            style="color: #6f42c1;">
                                            <i class="fa-solid fa-plus-circle me-2"></i> Input Buku Baru
                                        </a>
                                        <a href="/cetak_laporan"
                                            class="btn btn-white bg-white bg-opacity-10 border-white border-opacity-25 text-white btn-sm fw-bold py-2 rounded-3 shadow-none text-start px-3">
                                            <i class="fa-solid fa-print me-2"></i> Cetak Laporan
                                        </a>
                                    </div>
                                </div>
                                <i class="fa-solid fa-shield-halved position-absolute bottom-0 end-0 m-n3 text-white opacity-25"
                                    style="font-size: 8rem; transform: rotate(-15deg); pointer-events: none;"></i>
                            </div>
                        </div>
                    </div>
                </main>

                <footer class="mt-auto py-3 bg-white border-top text-center text-muted px-3">
                    <p class="mb-0 text-uppercase fw-bold opacity-50" style="font-size: 0.6rem; letter-spacing: 1px;">
                        © 2026 PustakaKu | Dibuat oleh: Natania Nazwa Gisella Nasyahrani</p>
                </footer>
            </div>
        </div>
    </div>

    <!--  KONFIRMASI LOGOUT -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg p-3 rounded-4">
                <div class="modal-body text-center">
                    <div class="mb-4">
                        <i class="fa-solid fa-circle-question fa-4x text-warning opacity-75"></i>
                    </div>
                    <h5 class="fw-bold text-dark" id="logoutModalLabel">Konfirmasi Keluar</h5>
                    <p class="text-muted small">Apakah Anda yakin ingin mengakhiri sesi ini dan keluar dari aplikasi
                        <strong>PustakaKu</strong>?</p>

                    <div class="d-flex gap-2 mt-4 justify-content-center">
                        <button type="button" class="btn btn-light border fw-semibold px-4 rounded-3 text-secondary"
                            data-bs-dismiss="modal">Batal</button>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="btn btn-danger fw-semibold px-4 rounded-3 shadow-sm border-0">
                                Ya, Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
