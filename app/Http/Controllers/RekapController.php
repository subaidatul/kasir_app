<?php

namespace App\Http\Controllers;

use App\Models\Pendapatan;
use App\Models\Pengeluaran;
use App\Models\UnitUsaha;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $unitUsahas = UnitUsaha::all();
        $selectedUnitUsahaId = $request->input('unit_usaha_id');
        $filterType = $request->input('filter', 'tanggal');
        $filterValue = $request->input('value');
        
        $pendapatanQuery = Pendapatan::query();
        $pengeluaranQuery = Pengeluaran::query();

        if ($selectedUnitUsahaId) {
            $pendapatanQuery->where('unit_usaha_id', $selectedUnitUsahaId);
            $pengeluaranQuery->where('unit_usaha_id', $selectedUnitUsahaId);
        }

        if ($filterValue) {
            if ($filterType == 'tanggal') {
                $pendapatanQuery->whereDate('tanggal', $filterValue);
                $pengeluaranQuery->whereDate('tanggal', $filterValue);
            } elseif ($filterType == 'bulan') {
                $pendapatanQuery->whereYear('tanggal', substr($filterValue, 0, 4))
                                ->whereMonth('tanggal', substr($filterValue, 5, 2));
                $pengeluaranQuery->whereYear('tanggal', substr($filterValue, 0, 4))
                                 ->whereMonth('tanggal', substr($filterValue, 5, 2));
            } elseif ($filterType == 'tahun') {
                $pendapatanQuery->whereYear('tanggal', $filterValue);
                $pengeluaranQuery->whereYear('tanggal', $filterValue);
            }
        }
        
        $totalPendapatan = $pendapatanQuery->sum('jumlah');
        $totalPengeluaran = $pengeluaranQuery->sum('total');
        $labaKotor = $totalPendapatan;
        $labaBersih = $labaKotor - $totalPengeluaran;

        return view('rekap.index', compact(
            'unitUsahas',
            'selectedUnitUsahaId',
            'filterType',
            'filterValue',
            'totalPendapatan',
            'totalPengeluaran',
            'labaKotor',
            'labaBersih'
        ));
    }
}