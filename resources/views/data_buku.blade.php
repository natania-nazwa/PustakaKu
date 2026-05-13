<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PustakaKu Admin - Data Buku</title>

    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- DataTables CSS (TAMBAHKAN INI) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- Style DataTables -->
    <style>
        div.dataTables_wrapper div.dataTables_filter label,
        div.dataTables_wrapper div.dataTables_length label {
            font-size: 0.85rem;
            color: #6c757d;
        }

        div.dataTables_wrapper div.dataTables_filter input {
            border: 1px solid #dee2e6 !important;
            border-radius: 8px !important;
            padding: 5px 12px !important;
            background-color: #f8f9fa !important;
            outline: none !important;
            margin-left: 6px;
        }

        div.dataTables_wrapper div.dataTables_filter,
        div.dataTables_wrapper div.dataTables_length {
            padding: 1rem 1.5rem;
        }

        div.dataTables_wrapper div.dataTables_info {
            font-size: 0.85rem;
            color: #6c757d;
            padding: 1rem 1.5rem;
        }

        div.dataTables_wrapper div.dataTables_paginate {
            padding: 0.75rem 1.5rem;
        }

        .page-item.active .page-link {
            background-color: #6f42c1 !important;
            border-color: #6f42c1 !important;
            color: white !important;
        }

        .page-link {
            color: #6f42c1 !important;
            border-radius: 6px !important;
        }

        .page-link:hover {
            background-color: rgba(111, 66, 193, 0.1) !important;
        }

        table.dataTable thead th {
            border-bottom: 1px solid #dee2e6 !important;
        }

        div.dataTables_wrapper {
            padding-bottom: 0.5rem;
        }

        .pill-btn {
            border-radius: 50px;
            padding: 7px 18px;
            font-size: 13px;
            font-weight: 500;
            border: 1.5px solid #dee2e6;
            background: #fff;
            color: #6c757d;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: all .15s;
        }

        .pill-btn:hover {
            border-color: #6f42c1;
            color: #6f42c1;
        }

        .pill-btn.active {
            background: #6f42c1;
            border-color: #6f42c1;
            color: #fff;
        }
    </style>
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
                            <h5 class="mb-0 fw-bold text-dark d-none d-sm-block">Data Buku</h5>
                            <h6 class="mb-0 fw-bold text-dark d-sm-none">Buku</h6>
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
                    <!-- Judul Halaman & Action -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="mb-0 fw-bold text-dark h3">Manajemen Buku</h2>
                            <p class="text-muted small mb-0">Kelola daftar koleksi buku perpustakaan Anda.</p>
                        </div>
                        <a href="/tambah"
                            class="btn btn-primary d-flex align-items-center gap-2 px-3 px-md-4 py-2 rounded-3 shadow-sm border-0"
                            style="background-color: #6f42c1;">
                            <i class="fa-solid fa-circle-plus"></i>
                            <span class="fw-bold d-none d-sm-inline">Tambah Buku</span>
                        </a>
                    </div>

                    {{-- Tombol Filter Kategori --}}
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="/data_buku" class="pill-btn {{ is_null($kategoriDipilih) ? 'active' : '' }}">
                            <i class="fa-solid fa-table-cells-large me-1"></i> Semua Buku
                        </a>
                        @foreach ($kategori as $kat)
                            <a href="/data_buku?kategori={{ urlencode($kat) }}"
                                class="pill-btn {{ $kategoriDipilih == $kat ? 'active' : '' }}">
                                <i class="fa-solid fa-tag me-1"></i> {{ $kat }}
                            </a>
                        @endforeach
                    </div>

                    <!-- Card Tabel -->
                    <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
                        <div
                            class="card-header bg-white border-0 py-4 px-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-list-ul" style="color: #6f42c1;"></i>
                                <h6 class="mb-0 fw-bold text-dark">Daftar Koleksi Buku</h6>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table id="tableBuku" class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0 px-4 py-3 small fw-bold text-uppercase text-secondary"
                                            style="width: 60px;">No</th>
                                        <th class="border-0 py-3 small fw-bold text-uppercase text-secondary">Kode</th>
                                        <th class="border-0 py-3 small fw-bold text-uppercase text-secondary">Judul
                                            Buku</th>
                                        <th class="border-0 py-3 small fw-bold text-uppercase text-secondary">Penulis
                                        </th>
                                        <th class="border-0 py-3 small fw-bold text-uppercase text-secondary">Kategori
                                        </th>
                                        <th class="border-0 py-3 small fw-bold text-uppercase text-secondary">Tahun
                                            Terbit</th>
                                        <th class="border-0 py-3 small fw-bold text-uppercase text-secondary">Detail
                                        </th>
                                        <th class="border-0 py-3 small fw-bold text-uppercase text-secondary text-center"
                                            style="width: 150px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($buku ?? [] as $item)
                                        <tr>
                                            <td class="px-4 fw-medium">{{ $loop->iteration }}</td>
                                            <td class="fw-bold text-dark">{{ $item->kode_buku }}</td>
                                            <td class="fw-bold text-dark">{{ $item->judul_buku }}</td>
                                            <td class="text-secondary">{{ $item->penulis }}</td>
                                            <td><span
                                                    class="badge rounded-pill bg-info bg-opacity-10 text-info px-3">{{ $item->kategori }}</span>
                                            </td>
                                            <td class="text-secondary">{{ $item->tahun }}</td>
                                            <td class="text-center">
                                                <a href="/detail_buku/{{ $item->id }}"
                                                    class="btn btn-light btn-sm border text-primary shadow-sm px-3 ">
                                                    <i class="fa-solid fa-eye"></i> Lihat
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="/ubah_buku/{{ $item->id }}"
                                                        class="btn btn-light btn-sm border text-warning shadow-sm px-3">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>
                                                    <form action="/delete-buku/{{ $item->id }}" method="POST"
                                                        onsubmit="return confirm('Hapus buku {{ $item->judul_buku }}?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="btn btn-light btn-sm border text-danger shadow-sm px-3">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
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

    <!-- MODAL KONFIRMASI LOGOUT (DIUBAH SESUAI CODINGAN BERANDA) -->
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

    <!-- jQuery (TAMBAHKAN INI) -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- DataTables JS (TAMBAHKAN INI) -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#tableBuku').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Tidak ada data tersedia",
                    infoFiltered: "(difilter dari _MAX_ total data)",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Selanjutnya",
                        previous: "Sebelumnya"
                    }
                },
                columnDefs: [{
                    orderable: false,
                    targets: [6, 7]
                }]
            });
        });
    </script>
</body>

</html>
