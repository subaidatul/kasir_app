<?php

namespace App\Http\Controllers;

use App\Models\Pendapatan;
use App\Models\UnitUsaha;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PendapatanController extends Controller
{
    /**
     * Menampilkan daftar semua pendapatan.
     */
    public function index()
    {
        $pendapatans = Pendapatan::with('unitUsaha')->latest()->get();
        return view('pendapatan.index', compact('pendapatans'));
    }

    /**
     * Menampilkan form untuk membuat pendapatan baru.
     */
    public function create()
    {
        $unitUsahas = UnitUsaha::all();
        return view('pendapatan.create', compact('unitUsahas'));
    }

    /**
     * Menyimpan data pendapatan baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi data umum yang selalu ada
        $rules = [
            'unit_usaha_id' => 'required|exists:unit_usaha,id',
            'tanggal' => 'required|date',
            'jenis_pendapatan' => 'required|string',
            'deskripsi' => 'required|string|max:255',
        ];
        
        // Validasi kondisional berdasarkan jenis pendapatan
        if ($request->jenis_pendapatan === 'Caffe / Wifi / Parkir') {
            $rules['item'] = 'required|string';
            $rules['jumlah_item'] = 'required|integer|min:1';
            $rules['harga_satuan'] = 'required|numeric|min:0';
        } elseif ($request->jenis_pendapatan === 'Seluncuran') {
            $rules['tiket_terjual'] = 'required|integer|min:1';
            $rules['harga_tiket'] = 'required|numeric|min:0';
        } elseif ($request->jenis_pendapatan === 'ATV') {
            $rules['jumlah_sewa'] = 'required|integer|min:1';
            $rules['durasi_sewa'] = 'required|string';
            $rules['tarif_sewa'] = 'required|numeric|min:0';
        } elseif ($request->jenis_pendapatan === 'Sewa Tempat') { // Logika baru
            $rules['nama_penyewa'] = 'required|string';
            $rules['harga_awal'] = 'required|numeric|min:0';
            $rules['diskon'] = 'required|numeric|min:0|max:100';
            $rules['harga_akhir'] = 'nullable|numeric|min:0';
        }

        $validatedData = $request->validate($rules);
        
        try {
            // Logika untuk menghitung total dan menyiapkan data
            if ($validatedData['jenis_pendapatan'] === 'Caffe / Wifi / Parkir') {
                $total = $validatedData['jumlah_item'] * $validatedData['harga_satuan'];
            } elseif ($validatedData['jenis_pendapatan'] === 'Seluncuran') {
                $total = $validatedData['tiket_terjual'] * $validatedData['harga_tiket'];
            } elseif ($validatedData['jenis_pendapatan'] === 'ATV') {
                $total = $validatedData['jumlah_sewa'] * $validatedData['tarif_sewa'];
            } elseif ($validatedData['jenis_pendapatan'] === 'Sewa Tempat') { // Logika baru
                $hargaAkhir = $validatedData['harga_awal'] - ($validatedData['harga_awal'] * ($validatedData['diskon'] / 100));
                $validatedData['harga_akhir'] = $hargaAkhir;
                $total = $hargaAkhir;
            } else {
                $total = 0;
            }

            $pendapatanData = array_merge($validatedData, [
                'jumlah' => $total,
            ]);

            Pendapatan::create($pendapatanData);

            return redirect()->route('pendapatan.index')->with('success', 'Data pendapatan berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan data. Error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan satu data pendapatan.
     */
    public function show(Pendapatan $pendapatan)
    {
        // ...
    }

    /**
     * Menampilkan form untuk mengedit pendapatan.
     */
    public function edit(Pendapatan $pendapatan)
    {
        $unitUsahas = UnitUsaha::all();
        return view('pendapatan.edit', compact('pendapatan', 'unitUsahas'));
    }

    /**
     * Mengupdate data pendapatan.
     */
    public function update(Request $request, Pendapatan $pendapatan)
    {
        // Validasi data umum
        $rules = [
            'unit_usaha_id' => 'required|exists:unit_usaha,id',
            'tanggal' => 'required|date',
            'jenis_pendapatan' => 'required|string',
            'deskripsi' => 'required|string|max:255',
        ];

        // Validasi kondisional berdasarkan jenis pendapatan
        if ($request->jenis_pendapatan === 'Caffe / Wifi / Parkir') {
            $rules['item'] = 'required|string';
            $rules['jumlah_item'] = 'required|integer|min:1';
            $rules['harga_satuan'] = 'required|numeric|min:0';
        } elseif ($request->jenis_pendapatan === 'Seluncuran') {
            $rules['tiket_terjual'] = 'required|integer|min:1';
            $rules['harga_tiket'] = 'required|numeric|min:0';
        } elseif ($request->jenis_pendapatan === 'ATV') {
            $rules['jumlah_sewa'] = 'required|integer|min:1';
            $rules['durasi_sewa'] = 'required|string';
            $rules['tarif_sewa'] = 'required|numeric|min:0';
        } elseif ($request->jenis_pendapatan === 'Sewa Tempat') { // Logika baru
            $rules['nama_penyewa'] = 'required|string';
            $rules['harga_awal'] = 'required|numeric|min:0';
            $rules['diskon'] = 'required|numeric|min:0|max:100';
            $rules['harga_akhir'] = 'nullable|numeric|min:0';
        }
        
        $validatedData = $request->validate($rules);
        
        try {
            // Logika untuk menghitung total dan menyiapkan data
            if ($validatedData['jenis_pendapatan'] === 'Caffe / Wifi / Parkir') {
                $total = $validatedData['jumlah_item'] * $validatedData['harga_satuan'];
            } elseif ($validatedData['jenis_pendapatan'] === 'Seluncuran') {
                $total = $validatedData['tiket_terjual'] * $validatedData['harga_tiket'];
            } elseif ($validatedData['jenis_pendapatan'] === 'ATV') {
                $total = $validatedData['jumlah_sewa'] * $validatedData['tarif_sewa'];
            } elseif ($validatedData['jenis_pendapatan'] === 'Sewa Tempat') { // Logika baru
                $hargaAkhir = $validatedData['harga_awal'] - ($validatedData['harga_awal'] * ($validatedData['diskon'] / 100));
                $validatedData['harga_akhir'] = $hargaAkhir;
                $total = $hargaAkhir;
            } else {
                $total = $pendapatan->jumlah; // Ambil nilai lama jika jenis tidak cocok
            }

            $pendapatanData = array_merge($validatedData, [
                'jumlah' => $total,
            ]);

            $pendapatan->update($pendapatanData);

            return redirect()->route('pendapatan.index')->with('success', 'Data pendapatan berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui data. Error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menghapus data pendapatan.
     */
    public function destroy(Pendapatan $pendapatan)
    {
        $pendapatan->delete();
        return redirect()->route('pendapatan.index')->with('success', 'Data pendapatan berhasil dihapus!');
    }
}