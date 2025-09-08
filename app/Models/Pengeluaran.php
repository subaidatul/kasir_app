<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    use HasFactory;

    protected $table = 'pengeluaran';
    
    // Pastikan 'keperluan' ada di sini
    protected $fillable = [
        'unit_usaha_id', 'tanggal', 'keperluan', 'jumlah_item', 'harga_satuan', 'total'
    ];

    public function unitUsaha()
    {
        return $this->belongsTo(UnitUsaha::class, 'unit_usaha_id');
    }
}