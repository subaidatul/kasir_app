<?php

namespace App\Http\Controllers;

use App\Models\Stok;
use App\Models\UnitUsaha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    /**
     * Menampilkan daftar semua stok.
     */
    public function index()
    {
        // Mengambil semua data stok dengan relasi unit usaha, diurutkan dari yang terbaru
        $stoks = Stok::with('unitUsaha')->latest()->get();
        return view('stok.index', compact('stoks'));
    }

    /**
     * Menampilkan form untuk membuat stok baru.
     */
    public function create()
    {
        // Mengambil semua unit usaha untuk dropdown di form
        $unitUsahas = UnitUsaha::all();
        return view('stok.create', compact('unitUsahas'));
    }

    /**
     * Menyimpan data stok baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi data dari form
        $validatedData = $request->validate([
            'unit_usaha_id' => 'required|exists:unit_usaha,id',
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok_masuk' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        try {
            // Memulai transaksi database untuk memastikan data konsisten
            DB::beginTransaction();

            // Hitung sisa (stok keluar awal adalah 0) dan total
            $sisa = $validatedData['stok_masuk'];
            $total = $sisa * $validatedData['harga'];

            // Buat record stok baru di database
            Stok::create(array_merge($validatedData, [
                'stok_keluar' => 0,
                'sisa' => $sisa,
                'total' => $total,
            ]));

            // Komit transaksi
            DB::commit();

            return redirect()->route('stok.index')->with('success', 'Data stok berhasil ditambahkan!');
        } catch (\Exception $e) {
            // Rollback jika terjadi kesalahan
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menambahkan data stok. Error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan form untuk mengedit stok.
     */
    public function edit(Stok $stok) // Menggunakan model Stok
    {
        // Mengambil semua unit usaha untuk dropdown
        $unitUsahas = UnitUsaha::all();
        // Mengirim data stok yang akan diedit ke view
        return view('stok.edit', compact('stok', 'unitUsahas'));
    }

    /**
     * Mengupdate data stok.
     */
    public function update(Request $request, Stok $stok) // Menggunakan model Stok
    {
        // Validasi data dari form
        $validatedData = $request->validate([
            'unit_usaha_id' => 'required|exists:unit_usaha,id',
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok_masuk' => 'required|integer|min:0',
            'stok_keluar' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        try {
            // Memulai transaksi
            DB::beginTransaction();

            // Hitung ulang sisa dan total berdasarkan data baru
            $sisa = $validatedData['stok_masuk'] - $validatedData['stok_keluar'];
            $total = $sisa * $validatedData['harga'];

            // Update record stok yang sudah ada
            $stok->update(array_merge($validatedData, [
                'sisa' => $sisa,
                'total' => $total,
            ]));

            // Komit transaksi
            DB::commit();

            return redirect()->route('stok.index')->with('success', 'Data stok berhasil diperbarui!');
        } catch (\Exception $e) {
            // Rollback jika terjadi kesalahan
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui data stok. Error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menghapus data stok.
     */
    public function destroy(Stok $stok) // Menggunakan model Stok
    {
        // Hapus record stok
        $stok->delete();
        return redirect()->route('stok.index')->with('success', 'Data stok berhasil dihapus!');
    }
}
