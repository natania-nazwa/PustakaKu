<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PustakaKu Admin - Ubah Buku</title>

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
                        <!-- Active pindah ke Data Buku -->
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
                            class="nav-link text-dark rounded-3 py-3 border-0 text-start">
                            <i class="fa-solid fa-house me-3" style="color: #6f42c1;"></i> Beranda
                        </a>
                        <a href="/data_buku"
                            class="nav-link active rounded-3 py-3 border-0 text-start shadow-sm text-white"
                            style="background-color: #6f42c1;">
                            <i class="fa-solid fa-book me-3"></i> Data Buku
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

                <!-- Konten Utama -->
                <main class="p-3 p-lg-4 flex-grow-1">
                    <!-- Lebar container dikurangi dari 900px ke 750px untuk tampilan lebih compact -->
                    <div class="container-fluid p-0 mx-auto" style="max-width: 750px;">
                        <!-- Header -->
                        <div class="d-flex justify-content-between align-items-end mb-3">
                            <div>
                                <h3 class="fw-bold text-dark mb-1">Ubah Buku {{ $buku->judul_buku }}</h3>
                                <p class="text-muted small mb-0">Sesuaikan informasi buku yang ada.</p>
                            </div>
                            <a href="/data_buku"
                                class="btn btn-light border-0 shadow-sm px-3 rounded-pill text-secondary small py-1">
                                <i class="fa-solid fa-chevron-left me-2"></i>Kembali
                            </a>
                        </div>

                        <!-- Card Form -->
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="card-body p-4 p-lg-4">
                                <form action="/ubah_buku/{{ $buku->id }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="row g-3">
                                        <!-- Kode Buku -->
                                        <div class="col-12">
                                            <label
                                                class="form-label fw-bold text-secondary small text-uppercase mb-1">Kode
                                                Buku</label>
                                            <input name="kode_buku" type="text"
                                                class="form-control border-0 bg-light py-2 shadow-none small"
                                                value="{{ $buku->kode_buku }}" required>
                                        </div>

                                        <!-- Judul Buku -->
                                        <div class="col-12">
                                            <label
                                                class="form-label fw-bold text-secondary small text-uppercase mb-1">Judul
                                                Buku</label>
                                            <input name="judul_buku" type="text"
                                                class="form-control border-0 bg-light py-2 shadow-none small"
                                                value="{{ $buku->judul_buku }}" required>
                                        </div>

                                        <!-- Nama Penulis -->
                                        <div class="col-12">
                                            <label
                                                class="form-label fw-bold text-secondary small text-uppercase mb-1">Nama
                                                Penulis</label>
                                            <input name="penulis" type="text"
                                                class="form-control border-0 bg-light py-2 shadow-none small"
                                                value="{{ $buku->penulis }}" required>
                                        </div>

                                        <!-- Penerbit -->
                                        <div class="col-12">
                                            <label
                                                class="form-label fw-bold text-secondary small text-uppercase mb-1">Penerbit</label>
                                            <input name="penerbit" type="text"
                                                class="form-control border-0 bg-light py-2 shadow-none small"
                                                value="{{ $buku->penerbit }}" required>
                                        </div>

                                        <!-- Kategori + Tahun Terbit -->
                                        <div class="col-md-7">
                                            <label
                                                class="form-label fw-bold text-secondary small text-uppercase mb-1 d-flex justify-content-between">
                                                Kategori
                                                <button type="button" class="btn p-0 border-0 text-primary fw-bold"
                                                    style="font-size: 0.65rem;" data-bs-toggle="modal"
                                                    data-bs-target="#modalKategori">
                                                    + Kategori Baru
                                                </button>
                                            </label>
                                            <select name="kategori"
                                                class="form-select border-0 bg-light py-2 shadow-none small" required>
                                                <option value="" disabled>Pilih Kategori</option>
                                                <option value="Fiksi"
                                                    {{ $buku->kategori == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                                                <option value="Non-Fiksi"
                                                    {{ $buku->kategori == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi
                                                </option>
                                                <option value="Pendidikan"
                                                    {{ $buku->kategori == 'Pendidikan' ? 'selected' : '' }}>Pendidikan
                                                </option>
                                                <option value="Horor"
                                                    {{ $buku->kategori == 'Horor' ? 'selected' : '' }}>Horor</option>
                                                <option value="Sains & Teknologi"
                                                    {{ $buku->kategori == 'Sains & Teknologi' ? 'selected' : '' }}>
                                                    Sains & Teknologi</option>
                                                <option value="Sastra & Budaya"
                                                    {{ $buku->kategori == 'Sastra & Budaya' ? 'selected' : '' }}>Sastra
                                                    & Budaya</option>
                                                <option value="Sejarah"
                                                    {{ $buku->kategori == 'Sejarah' ? 'selected' : '' }}>Sejarah
                                                </option>
                                                <option value="Lainnya"
                                                    {{ $buku->kategori == 'Lainnya' ? 'selected' : '' }}>Lainnya
                                                </option>
                                            </select>
                                        </div>

                                        <div class="col-md-5">
                                            <label
                                                class="form-label fw-bold text-secondary small text-uppercase mb-1">Tahun
                                                Terbit</label>
                                            <input name="tahun" type="number"
                                                class="form-control border-0 bg-light py-2 shadow-none small"
                                                value="{{ $buku->tahun }}" required>
                                        </div>

                                        <!-- Jumlah Halaman -->
                                        <div class="col-12">
                                            <label
                                                class="form-label fw-bold text-secondary small text-uppercase mb-1">Jumlah
                                                Halaman</label>
                                            <input name="jumlah_halaman" type="number"
                                                class="form-control border-0 bg-light py-2 shadow-none small"
                                                value="{{ $buku->jumlah_halaman }}" required>
                                        </div>

                                        <!-- Sinopsis -->
                                        <div class="col-12">
                                            <label
                                                class="form-label fw-bold text-secondary small text-uppercase mb-1">Sinopsis</label>
                                            <textarea name="sinopsis" class="form-control border-0 bg-light shadow-none small" rows="4" required>{{ $buku->sinopsis }}</textarea>
                                        </div>

                                        <!-- Tombol -->
                                        <div class="col-12 mt-4 border-top pt-3 text-end">
                                            <button type="reset"
                                                class="btn btn-link text-decoration-none text-muted fw-bold me-3 small">Reset</button>
                                            <button type="submit"
                                                class="btn px-4 py-2 rounded-3 border-0 shadow-sm fw-bold small text-white"
                                                style="background-color: #6f42c1;">
                                                <i class="fa-solid fa-check-circle me-2"></i>Simpan
                                            </button>
                                        </div>
                                    </div>
                                </form>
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
