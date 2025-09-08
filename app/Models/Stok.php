<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Nama kelas harus sesuai dengan nama file
class Stok extends Model
{
    use HasFactory;
    
    // Nama tabel yang sesuai
    protected $table = 'stok';

    // Kolom-kolom yang bisa diisi secara massal
    protected $fillable = [
        'unit_usaha_id',
        'nama_barang',
        'satuan',
        'stok_masuk',
        'stok_keluar',
        'sisa',
        'harga',
        'total',
        'pengeluaran_id',
        'pendapatan_id',
    ];

    /**
     * Definisi relasi dengan UnitUsaha.
     */
    public function unitUsaha()
    {
        return $this->belongsTo(UnitUsaha::class, 'unit_usaha_id');
    }

    /**
     * Definisi relasi dengan Pengeluaran.
     */
    public function pengeluaran()
    {
        return $this->belongsTo(Pengeluaran::class, 'pengeluaran_id');
    }

    /**
     * Definisi relasi dengan Pendapatan.
     */
    public function pendapatan()
    {
        return $this->belongsTo(Pendapatan::class, 'pendapatan_id');
    }
}
