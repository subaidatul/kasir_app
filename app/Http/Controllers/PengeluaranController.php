<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use App\Models\UnitUsaha;
use Illuminate\Http\Request;

class PengeluaranController extends Controller
{
    public function index()
    {
        $pengeluaran = Pengeluaran::with('unitUsaha')->latest()->get();
        return view('pengeluaran.index', compact('pengeluaran'));
    }

    public function create()
    {
        $unitUsahas = UnitUsaha::all();
        return view('pengeluaran.create', compact('unitUsahas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keperluan' => 'required|string|max:255',
            'jumlah_item' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'unit_usaha_id' => 'required|exists:unit_usaha,id',
        ]);

        Pengeluaran::create($request->all());

        return redirect()->route('pengeluaran.index')
                         ->with('success', 'Data pengeluaran berhasil ditambahkan.');
    }

    public function show(Pengeluaran $pengeluaran)
    {
        return view('pengeluaran.show', compact('pengeluaran'));
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        $unitUsahas = UnitUsaha::all();
        return view('pengeluaran.edit', compact('pengeluaran', 'unitUsahas'));
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'keperluan' => 'required|string|max:255',
            'jumlah_item' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'unit_usaha_id' => 'required|exists:unit_usaha,id',
        ]);

        $pengeluaran->update($request->all());

        return redirect()->route('pengeluaran.index')
                         ->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        $pengeluaran->delete();

        return redirect()->route('pengeluaran.index')
                         ->with('success', 'Data pengeluaran berhasil dihapus.');
    }
}