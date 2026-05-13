<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PustakaKu Admin - Detail Informasi Buku</title>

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
                        <a href="/beranda" class="nav-link text-dark rounded-3 py-3 border-0 text-start">
                            <i class="fa-solid fa-house me-3" style="color: #6f42c1;"></i> Beranda
                        </a>
                        <a href="/data_buku"
                            class="nav-link active rounded-3 py-3 border-0 text-start shadow-sm text-white"
                            style="background-color: #6f42c1;">
                            <i class="fa-solid fa-book me-3"></i> Data Buku
                        </a>
                    </div>
                </div>

                <!-- User Profile & Logout -->
                <div class="p-4 border-top mt-auto bg-light">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6f42c1&color=fff"
                                class="rounded-circle shadow-sm" width="35">
                            <div class="overflow-hidden text-truncate">
                                <p class="mb-0 fw-bold small text-truncate">{{ Auth::user()->name }}</p>
                                <p class="mb-0 text-muted" style="font-size: 0.7rem;">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        <button type="button"
                            class="btn btn-link text-danger p-0 border-0 shadow-none link-underline-opacity-0"
                            data-bs-toggle="modal" data-bs-target="#logoutModal">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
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

            <!-- Main Content Area -->
            <div class="flex-grow-1 d-flex flex-column overflow-hidden">
                <!-- Navbar Atas -->
                <nav class="navbar navbar-light bg-white border-bottom sticky-top py-3 px-3 px-lg-4 shadow-sm">
                    <div class="container-fluid p-0">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-light border d-lg-none me-3 shadow-none" type="button"
                                data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                                <i class="fa-solid fa-bars" style="color: #6f42c1;"></i>
                            </button>
                            <h5 class="mb-0 fw-bold text-dark d-none d-md-block">Detail Informasi Buku</h5>
                        </div>

                        <div class="ms-auto d-flex align-items-center gap-2 gap-md-3">
                            <div class="text-end d-none d-md-block">
                                <p class="mb-0 fw-bold small text-dark">{{ Auth::user()->name }}</p>
                            </div>
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6f42c1&color=fff"
                                class="rounded-circle border border-3 border-white shadow-sm" width="35"
                                height="35">
                        </div>
                    </div>
                </nav>

                <!-- Konten Utama -->
                <main class="p-3 p-lg-4 flex-grow-1">
                    <div class="container-fluid p-0 mx-auto" style="max-width: 950px;">

                        <!-- Header Buttons -->
                        <div
                            class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                            <a href="/data_buku"
                                class="btn btn-white bg-white border text-secondary shadow-sm px-3 py-2 rounded-3 fw-medium"
                                style="font-size: 0.9rem;">
                                <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Daftar
                            </a>
                        </div>

                        <!-- Card Detail Data -->
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                            <div class="card-body p-4 p-lg-5">

                                <!-- Badge Kategori -->
                                <div class="mb-3">
                                    <span class="badge rounded-pill px-3 py-2 text-primary"
                                        style="background-color: #e6f0ff; font-weight: 600; font-size: 0.8rem;">
                                        Fiksi
                                    </span>
                                </div>

                                <!-- Judul & Penulis -->
                                <h1 class="fw-bold mb-2 text-dark" style="font-size: 2.8rem; letter-spacing: -1px;">
                                    {{ $buku->judul_buku }}</h1>
                                <p class="text-muted fs-5 mb-5">Oleh: <span
                                        class="text-dark fw-medium">{{ $buku->penulis }}</span></p>

                                <!-- Grid Detail Informasi (Dibuat lebih rapat dengan col-auto) -->
                                <div class="d-flex flex-wrap gap-4 gap-md-5 mb-5">
                                    <!-- Item 1: Kode Koleksi -->
                                    <div>
                                        <p class="text-secondary text-uppercase fw-bold mb-1"
                                            style="font-size: 0.7rem; letter-spacing: 1px;">Kode Koleksi</p>
                                        <p class="fs-5 fw-bold text-primary mb-0">{{ $buku->kode_buku }}</p>
                                    </div>

                                    <!-- Item 2: Tahun Terbit -->
                                    <div>
                                        <p class="text-secondary text-uppercase fw-bold mb-1"
                                            style="font-size: 0.7rem; letter-spacing: 1px;">Tahun Terbit</p>
                                        <p class="fs-5 fw-bold text-dark mb-0">{{ $buku->tahun }}</p>
                                    </div>

                                    <div>
                                        <p class="text-secondary text-uppercase fw-bold mb-1"
                                            style="font-size: 0.7rem; letter-spacing: 1px;">Penerbit</p>
                                        <p class="fs-5 fw-bold text-dark mb-0">{{ $buku->penerbit }}</p>
                                    </div>

                                    <div>
                                        <p class="text-secondary text-uppercase fw-bold mb-1"
                                            style="font-size: 0.7rem; letter-spacing: 1px;">Jumlah Halaman</p>
                                        <p class="fs-5 fw-bold text-dark mb-0">{{ $buku->jumlah_halaman }}</p>
                                    </div>
                                </div>

                                <!-- Sinopsis Section -->
                                <div class="pt-2">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fa-solid fa-align-left fs-5 text-primary me-3"></i>
                                        <h5 class="fw-bold text-dark mb-0">Sinopsis / Ringkasan</h5>
                                    </div>
                                    <p class="text-secondary" style="line-height: 1.8; font-size: 0.95rem;">
                                        {{ $buku->sinopsis }}
                                    </p>
                                </div>

                                <!-- Footer Timestamps -->
                                <div
                                    class="d-flex flex-wrap gap-4 align-items-center bg-light rounded-3 px-4 py-3 mt-5 border border-light-subtle">
                                    <div class="text-secondary d-flex align-items-center" style="font-size: 0.85rem;">
                                        <i class="fa-regular fa-calendar-plus me-2 text-muted"></i>
                                        Ditambahkan:
                                        {{ \Carbon\Carbon::parse($buku->created_at)->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="text-secondary d-flex align-items-center" style="font-size: 0.85rem;">
                                        <i class="fa-regular fa-clock me-2 text-muted"></i>
                                        Update:
                                        {{ \Carbon\Carbon::parse($buku->updated_at)->translatedFormat('d M Y') }}
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </main>

                <!-- Footer -->
                <footer class="mt-auto py-3 bg-white border-top text-center text-muted px-3">
                    <p class="mb-0 text-uppercase fw-bold opacity-50" style="font-size: 0.6rem; letter-spacing: 1px;">
                        © 2026 PustakaKu | Dibuat oleh: Natania Nazwa Gisella Nasyahrani</p>
                </footer>
            </div>
        </div>
    </div>

    <!-- MODAL KONFIRMASI LOGOUT -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg p-3 rounded-4">
                <div class="modal-body text-center">
                    <div class="mb-4">
                        <i class="fa-solid fa-circle-question fa-4x text-warning opacity-75"></i>
                    </div>
                    <h5 class="fw-bold text-dark" id="logoutModalLabel">Konfirmasi Keluar</h5>
                    <p class="text-muted small">Apakah Anda yakin ingin mengakhiri sesi ini dan keluar dari aplikasi
                        <strong>PustakaKu</strong>?
                    </p>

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

    <!-- Bootstrap 5.3.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
