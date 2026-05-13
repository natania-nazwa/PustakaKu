<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PustakakuController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    //Menampilkan halaman beranda beserta statistik ringkasan perpustakaan.
    public function index()
    {
        $buku = DB::table('tb_buku')->get();

        // Card 1 - Total Buku
        $totalBuku = DB::table('tb_buku')->count();
        $bukuBaru = DB::table('tb_buku')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Card 2 - Total Kategori
        $totalKategori = DB::table('tb_buku')->distinct()->count('kategori');

        // Card 3 - Total Pengarang
        $totalPenulis = DB::table('tb_buku')->distinct()->count('penulis');

        $aktivitas = DB::table('tb_aktivitas')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('beranda', compact(
            'buku',
            'totalBuku',
            'bukuBaru',
            'totalKategori',
            'totalPenulis',
            'aktivitas'
        ));
    }

    // Menampilkan daftar buku dengan opsional filter berdasarkan kategori.
    public function databuku(Request $request)
    {
        $kategoriDipilih = $request->kategori;

        $query = DB::table('tb_buku');

        if ($kategoriDipilih) {
            $query->where('kategori', $kategoriDipilih);
        }

        $buku = $query->get();

        $kategori = DB::table('tb_kategori')->pluck('nama_kategori');

        return view('data_buku', compact('buku', 'kategori', 'kategoriDipilih'));
    }

    //Menampilkan detail lengkap satu buku berdasarkan ID.
    public function detailbuku($id)
    {
        $buku = DB::table('tb_buku')->where('id', $id)->first();
        return view('detail_buku', compact('buku'));
    }

    //Menampilkan riwayat aktivitas dengan pencarian, filter jenis, dan filter tanggal.
    public function aktivitasbuku(Request $request)
    {
        $query = DB::table('tb_aktivitas')->orderBy('created_at', 'desc');

        if ($request->search) {
            $query->where('deskripsi', 'like', '%' . $request->search . '%');
        }
        if ($request->jenis) {
            $query->where('judul', 'like', '%' . $request->jenis . '%');
        }
        if ($request->tanggal) {
            $query->whereDate('created_at', $request->tanggal);
        }

        $aktivitas = $query->latest()->paginate(10)->withQueryString();
        
        return view('aktivitas', compact('aktivitas'));
    }

    //Menampilkan halaman cetak laporan buku berdasarkan filter waktu (minggu ini, bulan ini, tahun ini)
    public function cetaklaporan(Request $request)
    {
        $query = DB::table('tb_buku');

        if ($request->filter == 'minggu') {
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($request->filter == 'bulan') {
            $query->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year);
        } elseif ($request->filter == 'tahun') {
            $query->whereYear('created_at', now()->year);
        }

        $buku = $query->get();
        $filter = $request->filter;

        return view('cetak_laporan', compact('buku', 'filter'));
    }

    /**
     * Show the form for creating a new resource.
     */

    //Menampilkan form untuk menambahkan buku baru
    public function create()
    {
        //
        return view('tambah');
    }

    /**
     * Store a newly created resource in storage.
     */

    //Menyimpan data buku baru ke dalam databse
    public function store(Request $request)
    {
        //
        DB::table('tb_buku')->insert([
            'kode_buku'     => $request->kode_buku,
            'judul_buku'  => $request->judul_buku,
            'penulis'   => $request->penulis,
            'kategori'  => $request->kategori,
            'tahun'         => $request->tahun,
            'penerbit'         => $request->penerbit,
            'jumlah_halaman'         => $request->jumlah_halaman,
            'sinopsis'     => $request->sinopsis,
        ]);

        DB::table('tb_aktivitas')->insert([
            'judul'     => 'Penambahan Buku Baru',
            'deskripsi' => 'Menambahkan buku "' . $request->judul_buku . '" kategori "' . $request->kategori . '".',
        ]);

        return redirect('/data_buku');
    }

    /**
     * Display the specified resource.
     */

    //Menampilkan detail buku berdasarkan ID melalui resource route.
    public function show(string $id)
    {
        $buku = DB::table('tb_buku')->where('id', $id)->first();

        // tampilkan ke form edit
        return view('detail_buku', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */

    //Menampilkan form untuk mengubah data buku berdasarkan ID.
    public function edit(string $id)
    {
        // ambil data berdasarkan id
        $buku = DB::table('tb_buku')->where('id', $id)->first();

        // tampilkan ke form edit
        return view('ubah_buku', compact('buku'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, string $id)
    {
        // Memperbarui data buku
        DB::table('tb_buku') // nama table
            ->where('id', $id) // kolom database
            ->update([
                'kode_buku'     => $request->kode_buku,
                'judul_buku'  => $request->judul_buku,
                'penulis'   => $request->penulis,
                'kategori'  => $request->kategori,
                'tahun'         => $request->tahun,
                'penerbit'         => $request->penerbit,
                'jumlah_halaman'         => $request->jumlah_halaman,
                'sinopsis'     => $request->sinopsis,
            ]);

        DB::table('tb_aktivitas')->insert([
            'judul'     => 'Perubahan Data Buku',
            'deskripsi' => 'Mengubah data buku "' . $request->judul_buku . '".',
        ]);

        // redirect
        return redirect('/data_buku');
    }

    /**
     * Remove the specified resource from storage.
     */
    
    //Menghapus data buku dari database berdasarkan ID.
    public function destroy(string $id)
    {
        $buku = DB::table('tb_buku')->where('id', $id)->first();

        DB::table('tb_buku')->where('id', $id)->delete();

        // ↓ Tambahkan ini
        DB::table('tb_aktivitas')->insert([
            'judul'     => 'Penghapusan Buku',
            'deskripsi' => 'Menghapus buku "' . $buku->judul_buku . '".',
        ]);
        return redirect('/data_buku');
    }
}
