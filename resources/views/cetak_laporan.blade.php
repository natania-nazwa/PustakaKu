<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Data Buku - PustakaKu</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-light" style="font-family: 'Inter', sans-serif;">

    <div class="container bg-white p-4 p-md-5 my-4 rounded-3 shadow-sm border" style="max-width: 900px;">

        <div class="text-center mb-4">
            <p class="mb-1 text-muted text-uppercase fw-semibold" style="letter-spacing: 1.5px; font-size: 0.9rem;">
                Perpustakaan</p>
            <h2 class="fw-bold mb-1" style="color: #6f42c1;">PUSTAKAKU</h2>
            <h5 class="fw-bold mb-3 text-dark">LAPORAN DATA KOLEKSI BUKU</h5>
            <p class="text-muted small mb-3">
                Dicetak: {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }} | Pukul:
                {{ \Carbon\Carbon::now()->format('H:i') }} WIB
            </p>
            <hr class="border-2 opacity-100 mb-0" style="color: #6f42c1;">
        </div>

        {{-- Section Card Summary yang Diperbagus --}}
        <div class="row g-3 mb-4 text-center">
            <div class="col-4">
                <div class="card border-0 rounded-4 shadow-sm"
                    style="background: linear-gradient(45deg, #6f42c1, #855ad1);">
                    <div class="card-body py-3 px-2 text-white">
                        <div class="d-flex justify-content-center mb-1 opacity-75">
                            <i class="fa-solid fa-book fs-5"></i>
                        </div>
                        <p class="mb-0 fw-medium opacity-75" style="font-size: 0.75rem; letter-spacing: 0.5px;">TOTAL
                            BUKU</p>
                        <h3 class="fw-bold mb-0">{{ $buku->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card border-0 rounded-4 shadow-sm bg-white border border-start border-4"
                    style="border-left-color: #6f42c1 !important;">
                    <div class="card-body py-3 px-2">
                        <div class="d-flex justify-content-center mb-1" style="color: #6f42c1;">
                            <i class="fa-solid fa-layer-group fs-5"></i>
                        </div>
                        <p class="text-muted mb-0 fw-medium" style="font-size: 0.75rem; letter-spacing: 0.5px;">TOTAL
                            KATEGORI</p>
                        <h3 class="fw-bold mb-0 text-dark">{{ $buku->unique('kategori')->count() }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-4">
                <div class="card border-0 rounded-4 shadow-sm"
                    style="background: linear-gradient(45deg, #6f42c1, #855ad1);">
                    <div class="card-body py-3 px-2 text-white">
                        <div class="d-flex justify-content-center mb-1 opacity-75">
                            <i class="fa-solid fa-pen-nib fs-5"></i>
                        </div>
                        <p class="mb-0 fw-medium opacity-75" style="font-size: 0.75rem; letter-spacing: 0.5px;">TOTAL
                            PENULIS</p>
                        <h3 class="fw-bold mb-0">{{ $buku->unique('penulis')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Filter (hilang saat print) --}}
        <div class="d-print-none mb-4">
            <form action="/cetak_laporan" method="GET" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold text-muted">Filter Berdasarkan</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i
                                class="fa-solid fa-filter text-muted small"></i></span>
                        <select name="filter" class="form-select border-start-0" onchange="this.form.submit()">
                            <option value="">Semua Data</option>
                            <option value="minggu" {{ request('filter') == 'minggu' ? 'selected' : '' }}>Minggu Ini
                            </option>
                            <option value="bulan" {{ request('filter') == 'bulan' ? 'selected' : '' }}>Bulan Ini
                            </option>
                            <option value="tahun" {{ request('filter') == 'tahun' ? 'selected' : '' }}>Tahun Ini
                            </option>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle mb-0 shadow-sm rounded-3 overflow-hidden">
                <thead style="background-color: #f8f7fd;">
                    <tr class="text-dark">
                        <th class="text-center py-3" style="width: 50px; color: #6f42c1;">No</th>
                        <th class="py-3">Kode</th>
                        <th class="py-3">Judul Buku</th>
                        <th class="py-3">Penulis</th>
                        <th class="py-3">Kategori</th>
                        <th class="text-center py-3">Tahun</th>
                        <th class="py-3">Penerbit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($buku as $item)
                        <tr>
                            <td class="text-center fw-medium text-muted">{{ $loop->iteration }}</td>
                            <td class="fw-semibold text-dark">{{ $item->kode_buku }}</td>
                            <td>{{ $item->judul_buku }}</td>
                            <td class="text-muted">{{ $item->penulis }}</td>
                            <td><span class="badge rounded-pill px-3 py-2"
                                    style="background-color: #f3e8ff; color: #6f42c1; font-weight: 500;">{{ $item->kategori }}</span>
                            </td>
                            <td class="text-center">{{ $item->tahun }}</td>
                            <td class="text-muted small">{{ $item->penerbit }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fa-solid fa-box-open d-block mb-2 fs-2 opacity-25"></i>
                                Tidak ada data buku yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-5">
            <p class="text-muted mb-0" style="font-size: 0.85rem;">PustakaKu © 2026 | <strong>Natania Nazwa Gisella
                    Nasyahrani</strong></p>
            <div class="d-none d-print-block">
                <p class="small text-muted mb-0">Halaman 1 / 1</p>
            </div>
        </div>

        <div class="d-print-none mt-4 d-flex gap-2">
            <button onclick="window.print()" class="btn text-white px-4 py-2 rounded-3 fw-medium shadow-sm"
                style="background-color: #6f42c1; border: none;">
                <i class="fa-solid fa-print me-2"></i> Cetak / Save PDF
            </button>
            <a href="/beranda" class="btn btn-white border px-4 py-2 rounded-3 fw-medium text-dark shadow-sm">
                <i class="fa-solid fa-arrow-left me-2 text-muted"></i> Kembali
            </a>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
