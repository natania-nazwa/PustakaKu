<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PustakaKu Admin - Aktivitas</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-light" style="font-family: 'Inter', sans-serif;">

    <!-- DASHBOARD CONTAINER -->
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
                        <a href="{{ Route::has('beranda') ? route('beranda') : '/beranda' }}"
                            class="nav-link active rounded-3 py-3 border-0 text-start shadow-sm text-white"
                            style="background-color: #6f42c1;">
                            <i class="fa-solid fa-house me-3"></i> Beranda
                        </a>
                        <!-- Active pindah ke Data Buku -->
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
                        <a href="/data_buku" class="nav-link text-dark rounded-3 py-3 border-0 text-start">
                            <i class="fa-solid fa-book me-3" style="color: #6f42c1;"></i> Data Buku
                        </a>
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

                <!-- KONTEN UTAMA: RIWAYAT AKTIVITAS -->
                <main class="p-3 p-lg-4 flex-grow-1">

                    <!-- Header Konten & Tombol Kembali -->
                    <div
                        class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                        <div>
                            <h4 class="fw-bold mb-1 text-dark">Log Aktivitas Sistem</h4>
                            <p class="text-muted small mb-0">Pantau semua perubahan dan aktivitas yang dilakukan oleh
                                pengguna.</p>
                        </div>
                        <div>
                            <a href="/beranda"
                                class="btn btn-white border bg-white shadow-sm rounded-3 px-3 fw-medium">
                                <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </div>

                    <!-- Filter Area -->
                    <div class="card border-0 rounded-4 shadow-sm bg-white mb-4">
                        <div class="card-body p-3 p-lg-4">
                            <form action="/aktivitas" method="GET" class="row g-3">
                                <div class="col-12 col-md-4">
                                    <label class="form-label small fw-semibold text-muted">Cari Aktivitas</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i
                                                class="fa-solid fa-magnifying-glass text-muted"></i></span>
                                        <input type="text" name="search"
                                            class="form-control bg-light border-start-0 ps-0 shadow-none"
                                            placeholder="Judul buku, nama user..." value="{{ request('search') }}">
                                    </div>
                                </div>
                                <div class="col-12 col-md-3">
                                    <label class="form-label small fw-semibold text-muted">Jenis Aktivitas</label>
                                    <select class="form-select bg-light shadow-none" name="jenis">
                                        <option value="">Semua Jenis</option>
                                        <option value="Penambahan"
                                            {{ request('jenis') == 'Penambahan' ? 'selected' : '' }}>Penambahan Buku
                                        </option>
                                        <option value="Perubahan"
                                            {{ request('jenis') == 'Perubahan' ? 'selected' : '' }}>Perubahan Data
                                        </option>
                                        <option value="Penghapusan"
                                            {{ request('jenis') == 'Penghapusan' ? 'selected' : '' }}>Penghapusan Data
                                        </option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-3">
                                    <label class="form-label small fw-semibold text-muted">Tanggal</label>
                                    <input type="date" class="form-control bg-light shadow-none" name="tanggal"
                                        value="{{ request('tanggal') }}">
                                </div>
                                <div class="col-12 col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn w-100 text-white rounded-3 shadow-sm fw-medium"
                                        style="background-color: #6f42c1;">
                                        Terapkan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tabel Riwayat -->
                    <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 text-start">
                                <thead class="table-light text-muted" style="font-size: 0.85rem;">
                                    <tr>
                                        <th scope="col" class="py-3 px-4 fw-semibold border-bottom-0">WAKTU</th>
                                        <th scope="col" class="py-3 fw-semibold border-bottom-0">PENGGUNA</th>
                                        <th scope="col" class="py-3 fw-semibold border-bottom-0">JENIS AKTIVITAS
                                        </th>
                                        <th scope="col" class="py-3 pe-4 fw-semibold border-bottom-0">KETERANGAN
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="border-top-0">
                                    @forelse ($aktivitas as $item)
                                        <tr>
                                            <td class="px-4 py-3 border-light">
                                                <p class="mb-0 fw-medium text-dark" style="font-size: 0.9rem;">
                                                    {{ \Carbon\Carbon::parse($item->created_at)->isToday() ? 'Hari ini' : (\Carbon\Carbon::parse($item->created_at)->isYesterday() ? 'Kemarin' : '') }},
                                                    {{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}
                                                </p>
                                                <span class="text-muted small">
                                                    {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}
                                                </span>
                                            </td>
                                            <td class="py-3 border-light">
                                                <div class="d-flex align-items-center gap-2">
                                                    @auth
                                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=e9ecef&color=495057"
                                                            class="rounded-circle" width="30">
                                                        <span class="fw-medium text-dark"
                                                            style="font-size: 0.9rem;">{{ Auth::user()->name }}</span>
                                                    @endauth
                                                </div>
                                            </td>
                                            <td class="py-3 border-light">
                                                @if (str_contains($item->judul, 'Penambahan') || str_contains($item->judul, 'Tambah'))
                                                    <span
                                                        class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-2 rounded-pill fw-medium">
                                                        <i class="fa-solid fa-plus me-1"></i> Penambahan Buku
                                                    </span>
                                                @elseif(str_contains($item->judul, 'Perubahan') || str_contains($item->judul, 'Ubah'))
                                                    <span
                                                        class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2 rounded-pill fw-medium">
                                                        <i class="fa-solid fa-pen me-1"></i> Perubahan Data
                                                    </span>
                                                @else
                                                    <span
                                                        class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2 rounded-pill fw-medium">
                                                        <i class="fa-solid fa-trash me-1"></i> Penghapusan Data
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3 pe-4 border-light">
                                                <p class="mb-0 text-muted" style="font-size: 0.9rem;">
                                                    {{ $item->deskripsi }}</p>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="fa-solid fa-inbox fa-2x mb-3 opacity-25 d-block"></i>
                                                <span class="small">Belum ada aktivitas yang tercatat.</span>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div
                            class="card-footer bg-white border-top p-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                            <p class="mb-0 text-muted small">
                                Menampilkan {{ $aktivitas->firstItem() ?? 0 }} hingga
                                {{ $aktivitas->lastItem() ?? 0 }}
                                dari {{ $aktivitas->total() }} riwayat
                            </p>
                            <nav aria-label="Page navigation">
                                <ul class="pagination pagination-sm mb-0">
                                    {{-- Tombol Sebelumnya --}}
                                    <li class="page-item {{ $aktivitas->onFirstPage() ? 'disabled' : '' }}">
                                        <a class="page-link shadow-none"
                                            href="{{ $aktivitas->previousPageUrl() ?? '#' }}">Sebelumnya</a>
                                    </li>

                                    {{-- Nomor Halaman --}}
                                    @for ($i = 1; $i <= $aktivitas->lastPage(); $i++)
                                        <li class="page-item {{ $aktivitas->currentPage() == $i ? 'active' : '' }}">
                                            <a class="page-link shadow-none {{ $aktivitas->currentPage() == $i ? '' : 'text-dark' }}"
                                                href="{{ $aktivitas->url($i) }}"
                                                style="{{ $aktivitas->currentPage() == $i ? 'background-color: #6f42c1; border-color: #6f42c1;' : '' }}">
                                                {{ $i }}
                                            </a>
                                        </li>
                                    @endfor

                                    {{-- Tombol Selanjutnya --}}
                                    <li class="page-item {{ !$aktivitas->hasMorePages() ? 'disabled' : '' }}">
                                        <a class="page-link text-dark shadow-none"
                                            href="{{ $aktivitas->nextPageUrl() ?? '#' }}">Selanjutnya</a>
                                    </li>
                                </ul>
                            </nav>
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

    <!-- KONFIRMASI LOGOUT -->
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
