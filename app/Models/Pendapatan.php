<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendapatan extends Model
{
    use HasFactory;

    protected $table = 'pendapatan';

    protected $fillable = [
        'unit_usaha_id',
        'tanggal',
        'jenis_pendapatan',
        'deskripsi',
        'jumlah',
        'item',
        'jumlah_item',
        'harga_satuan',
        'tiket_terjual',
        'harga_tiket',
        'jumlah_sewa',
        'durasi_sewa',
        'tarif_sewa',
        'nama_penyewa',  // Kolom baru
        'harga_awal',    // Kolom baru
        'diskon',        // Kolom baru
        'harga_akhir',   // Kolom baru
    ];

    public function unitUsaha()
    {
        return $this->belongsTo(UnitUsaha::class, 'unit_usaha_id');
    }
}